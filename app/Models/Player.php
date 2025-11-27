<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Player extends Model
{
    protected $fillable = [
        'surname',
        'name',
        'birth_date',
        'number',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'team_players');
    }

    public function gamePlayers(): HasMany
    {
        return $this->hasMany(GamePlayer::class);
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->surname} {$this->name}";
    }

    public function getShortNameAttribute(): string
    {
        $initial = $this->name ? mb_substr($this->name, 0, 1) . '.' : '';
        return "{$this->surname} {$initial}";
    }

    public function getBirthYearAttribute(): ?int
    {
        return $this->birth_date?->year;
    }
}
