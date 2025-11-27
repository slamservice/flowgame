<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Referee extends Model
{
    protected $fillable = [
        'name',
        'ratings',
    ];

    protected $casts = [
        'ratings' => 'array',
    ];

    public function games(): HasMany
    {
        return $this->hasMany(Game::class);
    }

    public function getAverageRatingAttribute(): ?float
    {
        $ratings = $this->ratings ?? [];
        if (empty($ratings)) {
            return null;
        }
        return round(array_sum($ratings) / count($ratings), 1);
    }

    public function getRatingsCountAttribute(): int
    {
        return count($this->ratings ?? []);
    }

    public function addRating(int $rating): void
    {
        $ratings = $this->ratings ?? [];
        $ratings[] = $rating;
        $this->ratings = $ratings;
        $this->save();
    }
}
