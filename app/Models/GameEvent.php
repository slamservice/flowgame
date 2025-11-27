<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameEvent extends Model
{
    protected $fillable = [
        'game_id',
        'game_player_id',
        'quarter',
        'event_type',
        'shot_type',
        'zone',
        'points',
        'game_time',
        'clock_time',
        'extra_data',
    ];

    protected $casts = [
        'quarter' => 'integer',
        'shot_type' => 'integer',
        'zone' => 'integer',
        'points' => 'integer',
        'extra_data' => 'array',
    ];

    // Event types
    const TYPE_SHOT_MADE = 'shot_made';
    const TYPE_SHOT_MISS = 'shot_miss';
    const TYPE_REBOUND_OFF = 'rebound_off';
    const TYPE_REBOUND_DEF = 'rebound_def';
    const TYPE_FOUL = 'foul';
    const TYPE_SUB_IN = 'sub_in';
    const TYPE_SUB_OUT = 'sub_out';
    const TYPE_QUARTER_START = 'quarter_start';
    const TYPE_QUARTER_END = 'quarter_end';
    const TYPE_OPPONENT_SCORE = 'opponent_score';

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function gamePlayer(): BelongsTo
    {
        return $this->belongsTo(GamePlayer::class);
    }

    public function getDescriptionAttribute(): string
    {
        $player = $this->gamePlayer;
        $number = $player?->jersey_number ?? '';

        return match($this->event_type) {
            self::TYPE_SHOT_MADE => "#{$number} canestro da {$this->shot_type}",
            self::TYPE_SHOT_MISS => "#{$number} tiro da {$this->shot_type} sbagliato",
            self::TYPE_REBOUND_OFF => "#{$number} rimbalzo offensivo",
            self::TYPE_REBOUND_DEF => "#{$number} rimbalzo difensivo",
            self::TYPE_FOUL => "#{$number} fallo",
            self::TYPE_SUB_IN => "#{$number} entra",
            self::TYPE_SUB_OUT => "#{$number} esce",
            self::TYPE_QUARTER_START => "Inizio Q{$this->quarter}",
            self::TYPE_QUARTER_END => "Fine Q{$this->quarter}",
            self::TYPE_OPPONENT_SCORE => "Avversari +{$this->points}",
            default => $this->event_type,
        };
    }
}
