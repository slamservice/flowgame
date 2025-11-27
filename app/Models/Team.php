<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    protected $fillable = [
        'name',
        'club',
        'jersey_colors',
    ];

    protected $casts = [
        'jersey_colors' => 'array',
    ];

    public function players(): BelongsToMany
    {
        return $this->belongsToMany(Player::class, 'team_players');
    }

    public function games(): HasMany
    {
        return $this->hasMany(Game::class);
    }

    public function getPlayersCountAttribute(): int
    {
        return $this->players()->count();
    }
}
