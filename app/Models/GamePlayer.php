<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GamePlayer extends Model
{
    protected $fillable = [
        'game_id',
        'player_id',
        'jersey_number',
        'is_starter',
        'on_court',
        'fg2m',
        'fg2a',
        'fg3m',
        'fg3a',
        'ftm',
        'fta',
        'rebounds_off',
        'rebounds_def',
        'fouls',
    ];

    protected $casts = [
        'is_starter' => 'boolean',
        'on_court' => 'boolean',
        'jersey_number' => 'integer',
        'fg2m' => 'integer',
        'fg2a' => 'integer',
        'fg3m' => 'integer',
        'fg3a' => 'integer',
        'ftm' => 'integer',
        'fta' => 'integer',
        'rebounds_off' => 'integer',
        'rebounds_def' => 'integer',
        'fouls' => 'integer',
    ];

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(GameEvent::class);
    }

    public function getPointsAttribute(): int
    {
        return ($this->fg2m * 2) + ($this->fg3m * 3) + $this->ftm;
    }

    public function getTotalReboundsAttribute(): int
    {
        return $this->rebounds_off + $this->rebounds_def;
    }

    public function isFouledOut(): bool
    {
        return $this->fouls >= 5;
    }

    public function getShortNameAttribute(): string
    {
        return $this->player?->short_name ?? '';
    }

    // Stat update methods
    public function addShot(int $type, bool $made, ?int $zone = null): void
    {
        if ($type === 2) {
            $this->fg2a++;
            if ($made) $this->fg2m++;
        } elseif ($type === 3) {
            $this->fg3a++;
            if ($made) $this->fg3m++;
        } elseif ($type === 1) {
            $this->fta++;
            if ($made) $this->ftm++;
        }
        $this->save();
    }

    public function addRebound(string $type): void
    {
        if ($type === 'off') {
            $this->rebounds_off++;
        } else {
            $this->rebounds_def++;
        }
        $this->save();
    }

    public function addFoul(): void
    {
        $this->fouls++;
        $this->save();
    }
}
