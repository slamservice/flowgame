<?php

namespace App\Livewire;

use App\Models\Game;
use App\Models\GamePlayer;
use App\Models\GameEvent;
use Livewire\Component;

class GamePlay extends Component
{
    public Game $game;
    public string $command = '';
    public string $feedback = '';
    public string $feedbackType = 'success';
    public bool $showHelp = false;
    public bool $showSettings = false;
    public bool $showEndGame = false;
    public int $refereeRating = 3;

    protected $history = [];

    public function mount(Game $game)
    {
        $this->game = $game;
        $this->game->load(['gamePlayers.player', 'team']);

        if ($this->game->status === 'prepared') {
            $this->game->status = 'in_progress';
            $this->game->save();
        }
    }

    public function executeCommand()
    {
        if (empty(trim($this->command))) {
            return;
        }

        $cmd = strtolower(trim($this->command));
        $parsed = $this->parseCommand($cmd);

        if (!$parsed) {
            $this->showFeedback('Comando non valido', 'error');
            return;
        }

        $this->applyCommand($parsed);
        $this->command = '';
    }

    protected function parseCommand(string $cmd): ?array
    {
        // Undo
        if ($cmd === 'u') {
            return ['action' => 'undo'];
        }

        // Quarter start/end: +q1.2130 or -q1
        if (preg_match('/^([\+\-])q(\d)(?:\.(\d{3,4}))?$/', $cmd, $m)) {
            $clockTime = $m[3] ?? null;
            if ($clockTime) {
                $clockTime = strlen($clockTime) <= 2
                    ? "00:{$clockTime}"
                    : substr($clockTime, 0, -2) . ':' . substr($clockTime, -2);
            } else {
                $clockTime = now()->format('H:i');
            }
            return [
                'action' => $m[1] === '+' ? 'startQ' : 'endQ',
                'quarter' => (int)$m[2],
                'clockTime' => $clockTime,
            ];
        }

        // Opponent score: v1, v2, v3
        if (preg_match('/^v([123])$/', $cmd, $m)) {
            return ['action' => 'opp', 'points' => (int)$m[1]];
        }

        // Set starting five: +7,12,15,14,16
        if (preg_match('/^\+(\d+(?:,\d+)*)$/', $cmd, $m) && !str_contains($cmd, '-')) {
            $numbers = array_map('intval', explode(',', $m[1]));
            return ['action' => 'setFive', 'numbers' => $numbers];
        }

        // Substitution: +5-12.345 or +5,7-12,10.500
        if (preg_match('/^\+([0-9,]+)\-([0-9,]+)(?:\.(\d{1,4}))?$/', $cmd, $m)) {
            $inNumbers = array_map('intval', explode(',', $m[1]));
            $outNumbers = array_map('intval', explode(',', $m[2]));
            $gameTime = null;
            if (!empty($m[3])) {
                $t = $m[3];
                $gameTime = strlen($t) <= 2 ? "0:{$t}" : substr($t, 0, -2) . ':' . substr($t, -2);
            }
            return [
                'action' => 'sub',
                'in' => $inNumbers,
                'out' => $outNumbers,
                'gameTime' => $gameTime,
            ];
        }

        // Stats: 12+2, 12-3, 12+2.7, 12o, 12d, 12f
        if (preg_match('/^(\d+)([\+\-]?)([123odf]?)(?:\.(\d{1,2}))?$/', $cmd, $m)) {
            $number = (int)$m[1];
            $sign = $m[2] ?? '';
            $type = $m[3] ?? '';
            $zone = isset($m[4]) ? (int)$m[4] : null;

            if ($type === 'o') return ['action' => 'ro', 'number' => $number];
            if ($type === 'd') return ['action' => 'rd', 'number' => $number];
            if ($type === 'f') return ['action' => 'pf', 'number' => $number];

            if ($sign && in_array($type, ['1', '2', '3'])) {
                return [
                    'action' => $sign === '+' ? 'made' : 'miss',
                    'number' => $number,
                    'shotType' => (int)$type,
                    'zone' => $zone,
                ];
            }
        }

        return null;
    }

    protected function applyCommand(array $parsed): void
    {
        switch ($parsed['action']) {
            case 'undo':
                $this->handleUndo();
                break;

            case 'startQ':
                $this->game->current_quarter = $parsed['quarter'];
                $this->game->quarter_active = true;
                $this->game->save();
                $this->createEvent(GameEvent::TYPE_QUARTER_START, null, [
                    'quarter' => $parsed['quarter'],
                    'clock_time' => $parsed['clockTime'],
                ]);
                $this->showFeedback("Q{$parsed['quarter']} iniziato", 'success');
                break;

            case 'endQ':
                $this->game->quarter_active = false;
                $this->game->save();
                $this->createEvent(GameEvent::TYPE_QUARTER_END, null, [
                    'quarter' => $parsed['quarter'],
                    'clock_time' => $parsed['clockTime'],
                ]);
                $this->showFeedback("Q{$parsed['quarter']} terminato", 'success');
                break;

            case 'opp':
                $this->game->score_them += $parsed['points'];
                $this->game->save();
                $this->createEvent(GameEvent::TYPE_OPPONENT_SCORE, null, [
                    'points' => $parsed['points'],
                ]);
                $this->showFeedback("Avversari +{$parsed['points']}", 'success');
                break;

            case 'setFive':
                $this->handleSetFive($parsed['numbers']);
                break;

            case 'sub':
                $this->handleSubstitution($parsed);
                break;

            case 'made':
            case 'miss':
                $this->handleShot($parsed);
                break;

            case 'ro':
            case 'rd':
                $this->handleRebound($parsed);
                break;

            case 'pf':
                $this->handleFoul($parsed);
                break;
        }

        $this->game->refresh();
        $this->game->load(['gamePlayers.player']);
    }

    protected function handleSetFive(array $numbers): void
    {
        if (count($numbers) !== 5) {
            $this->showFeedback("Servono 5 giocatori (" . count($numbers) . "/5)", 'error');
            return;
        }

        $players = $this->game->gamePlayers()->whereIn('jersey_number', $numbers)->get();

        if ($players->count() !== 5) {
            $this->showFeedback("Numeri non trovati", 'error');
            return;
        }

        // Reset all
        $this->game->gamePlayers()->update(['on_court' => false, 'is_starter' => false]);

        // Set new five
        foreach ($players as $player) {
            $player->on_court = true;
            $player->is_starter = true;
            $player->save();
        }

        $this->showFeedback("Quintetto impostato: " . implode(',', $numbers), 'success');
    }

    protected function handleSubstitution(array $parsed): void
    {
        $playersIn = $this->game->gamePlayers()->whereIn('jersey_number', $parsed['in'])->get();
        $playersOut = $this->game->gamePlayers()->whereIn('jersey_number', $parsed['out'])->get();

        if ($playersIn->count() !== count($parsed['in']) || $playersOut->count() !== count($parsed['out'])) {
            $this->showFeedback("Numeri non trovati", 'error');
            return;
        }

        if ($playersIn->count() !== $playersOut->count()) {
            $this->showFeedback("Numero entrate/uscite diverso", 'error');
            return;
        }

        foreach ($playersOut as $player) {
            $player->on_court = false;
            $player->save();
            $this->createEvent(GameEvent::TYPE_SUB_OUT, $player, [
                'game_time' => $parsed['gameTime'],
            ]);
        }

        foreach ($playersIn as $player) {
            $player->on_court = true;
            $player->save();
            $this->createEvent(GameEvent::TYPE_SUB_IN, $player, [
                'game_time' => $parsed['gameTime'],
            ]);
        }

        $inStr = implode(',', $parsed['in']);
        $outStr = implode(',', $parsed['out']);
        $timeStr = $parsed['gameTime'] ? " @{$parsed['gameTime']}" : '';
        $this->showFeedback("+{$inStr} -{$outStr}{$timeStr}", 'success');
    }

    protected function handleShot(array $parsed): void
    {
        $player = $this->game->gamePlayers()->where('jersey_number', $parsed['number'])->first();

        if (!$player) {
            $this->showFeedback("Giocatore #{$parsed['number']} non trovato", 'error');
            return;
        }

        $made = $parsed['action'] === 'made';
        $player->addShot($parsed['shotType'], $made, $parsed['zone'] ?? null);

        if ($made) {
            $this->game->score_us += $parsed['shotType'];
            $this->game->save();
        }

        $this->createEvent(
            $made ? GameEvent::TYPE_SHOT_MADE : GameEvent::TYPE_SHOT_MISS,
            $player,
            [
                'shot_type' => $parsed['shotType'],
                'zone' => $parsed['zone'],
                'points' => $made ? $parsed['shotType'] : 0,
            ]
        );

        $desc = $made
            ? "+{$parsed['shotType']}"
            : "err {$parsed['shotType']}pt";
        $this->showFeedback("#{$parsed['number']} {$player->player->surname}: {$desc}", 'success');
    }

    protected function handleRebound(array $parsed): void
    {
        $player = $this->game->gamePlayers()->where('jersey_number', $parsed['number'])->first();

        if (!$player) {
            $this->showFeedback("Giocatore #{$parsed['number']} non trovato", 'error');
            return;
        }

        $type = $parsed['action'] === 'ro' ? 'off' : 'def';
        $player->addRebound($type);

        $this->createEvent(
            $type === 'off' ? GameEvent::TYPE_REBOUND_OFF : GameEvent::TYPE_REBOUND_DEF,
            $player
        );

        $desc = $type === 'off' ? 'RO' : 'RD';
        $this->showFeedback("#{$parsed['number']} {$player->player->surname}: {$desc}", 'success');
    }

    protected function handleFoul(array $parsed): void
    {
        $player = $this->game->gamePlayers()->where('jersey_number', $parsed['number'])->first();

        if (!$player) {
            $this->showFeedback("Giocatore #{$parsed['number']} non trovato", 'error');
            return;
        }

        $player->addFoul();

        $this->createEvent(GameEvent::TYPE_FOUL, $player);

        $desc = $player->fouls >= 5
            ? "5 FALLO!"
            : "Fallo ({$player->fouls})";
        $type = $player->fouls >= 5 ? 'error' : 'success';
        $this->showFeedback("#{$parsed['number']} {$player->player->surname}: {$desc}", $type);
    }

    protected function handleUndo(): void
    {
        $lastEvent = $this->game->events()->latest()->first();

        if (!$lastEvent) {
            $this->showFeedback("Nulla da annullare", 'error');
            return;
        }

        // Reverse the event
        $player = $lastEvent->gamePlayer;

        switch ($lastEvent->event_type) {
            case GameEvent::TYPE_SHOT_MADE:
                if ($player) {
                    if ($lastEvent->shot_type === 2) {
                        $player->fg2m--;
                        $player->fg2a--;
                    } elseif ($lastEvent->shot_type === 3) {
                        $player->fg3m--;
                        $player->fg3a--;
                    } elseif ($lastEvent->shot_type === 1) {
                        $player->ftm--;
                        $player->fta--;
                    }
                    $player->save();
                }
                $this->game->score_us -= $lastEvent->shot_type;
                $this->game->save();
                break;

            case GameEvent::TYPE_SHOT_MISS:
                if ($player) {
                    if ($lastEvent->shot_type === 2) $player->fg2a--;
                    elseif ($lastEvent->shot_type === 3) $player->fg3a--;
                    elseif ($lastEvent->shot_type === 1) $player->fta--;
                    $player->save();
                }
                break;

            case GameEvent::TYPE_REBOUND_OFF:
                if ($player) {
                    $player->rebounds_off--;
                    $player->save();
                }
                break;

            case GameEvent::TYPE_REBOUND_DEF:
                if ($player) {
                    $player->rebounds_def--;
                    $player->save();
                }
                break;

            case GameEvent::TYPE_FOUL:
                if ($player) {
                    $player->fouls--;
                    $player->save();
                }
                break;

            case GameEvent::TYPE_OPPONENT_SCORE:
                $this->game->score_them -= $lastEvent->points;
                $this->game->save();
                break;

            case GameEvent::TYPE_SUB_IN:
                if ($player) {
                    $player->on_court = false;
                    $player->save();
                }
                break;

            case GameEvent::TYPE_SUB_OUT:
                if ($player) {
                    $player->on_court = true;
                    $player->save();
                }
                break;
        }

        $lastEvent->delete();
        $this->showFeedback("Annullato", 'warning');
    }

    protected function createEvent(string $type, ?GamePlayer $player, array $data = []): void
    {
        GameEvent::create([
            'game_id' => $this->game->id,
            'game_player_id' => $player?->id,
            'quarter' => $this->game->current_quarter,
            'event_type' => $type,
            'shot_type' => $data['shot_type'] ?? null,
            'zone' => $data['zone'] ?? null,
            'points' => $data['points'] ?? null,
            'game_time' => $data['game_time'] ?? null,
            'clock_time' => $data['clock_time'] ?? null,
            'extra_data' => $data['extra_data'] ?? null,
        ]);
    }

    protected function showFeedback(string $message, string $type = 'success'): void
    {
        $this->feedback = $message;
        $this->feedbackType = $type;
    }

    public function toggleHelp(): void
    {
        $this->showHelp = !$this->showHelp;
    }

    public function toggleSettings(): void
    {
        $this->showSettings = !$this->showSettings;
    }

    public function toggleEndGame(): void
    {
        $this->showEndGame = !$this->showEndGame;
    }

    public function endGame()
    {
        $this->game->status = 'finished';
        $this->game->end_time = now()->format('H:i');
        $this->game->referee_rating = $this->refereeRating;
        $this->game->save();

        if ($this->game->referee_id && $this->refereeRating) {
            $this->game->referee->addRating($this->refereeRating);
        }

        return redirect()->route('filament.admin.resources.games.index');
    }

    public function updateGameSettings($date, $startTime, $endTime): void
    {
        $this->game->game_date = $date;
        $this->game->start_time = $startTime;
        $this->game->end_time = $endTime;
        $this->game->save();
        $this->showSettings = false;
    }

    public function getPlayersOnCourtProperty()
    {
        return $this->game->gamePlayers()
            ->where('on_court', true)
            ->with('player')
            ->orderBy('jersey_number')
            ->get();
    }

    public function getPlayersOnBenchProperty()
    {
        return $this->game->gamePlayers()
            ->where('on_court', false)
            ->with('player')
            ->orderBy('jersey_number')
            ->get();
    }

    public function getAttackDirectionProperty(): string
    {
        return $this->game->getAttackDirectionForQuarter($this->game->current_quarter ?: 1);
    }

    public function render()
    {
        return view('livewire.game-play', [
            'playersOnCourt' => $this->playersOnCourt,
            'playersOnBench' => $this->playersOnBench,
            'attackDirection' => $this->attackDirection,
        ])->layout('layouts.game');
    }
}
