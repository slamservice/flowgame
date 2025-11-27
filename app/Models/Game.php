<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    protected $fillable = [
        'team_id',
        'opponent_id',
        'opponent_name',
        'referee_id',
        'referee_name',
        'is_home',
        'game_date',
        'start_time',
        'end_time',
        'jersey_color',
        'attack_direction',
        'score_us',
        'score_them',
        'current_quarter',
        'quarter_active',
        'status',
        'referee_rating',
    ];

    protected $casts = [
        'game_date' => 'date',
        'is_home' => 'boolean',
        'quarter_active' => 'boolean',
        'score_us' => 'integer',
        'score_them' => 'integer',
        'current_quarter' => 'integer',
        'referee_rating' => 'integer',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function opponent(): BelongsTo
    {
        return $this->belongsTo(Opponent::class);
    }

    public function referee(): BelongsTo
    {
        return $this->belongsTo(Referee::class);
    }

    public function gamePlayers(): HasMany
    {
        return $this->hasMany(GamePlayer::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(GameEvent::class);
    }

    public function getOpponentDisplayNameAttribute(): string
    {
        return $this->opponent_name ?? $this->opponent?->name ?? 'N/A';
    }

    public function getRefereeDisplayNameAttribute(): ?string
    {
        return $this->referee_name ?? $this->referee?->name;
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->game_date?->format('d/m/Y') ?? '';
    }

    public function getAttackDirectionForQuarter(int $quarter): string
    {
        if ($quarter <= 2) {
            return $this->attack_direction;
        }
        return $this->attack_direction === 'front' ? 'away' : 'front';
    }

    public function getPlayersOnCourt(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->gamePlayers()->where('on_court', true)->with('player')->get();
    }

    public function getPlayersOnBench(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->gamePlayers()->where('on_court', false)->with('player')->get();
    }

    public function scopePrepared($query)
    {
        return $query->where('status', 'prepared');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeFinished($query)
    {
        return $query->where('status', 'finished');
    }
}
