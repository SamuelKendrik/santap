<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodPreference extends Model
{
    protected $fillable = [
        'user_id',
        'favorite_foods',
        'disliked_foods',
        'monthly_budget',
        'meals_per_day',
        'preferred_cuisines',
        'dietary_restrictions',
        'spice_level',
        'food_goal',
    ];

    protected $casts = [
        'favorite_foods' => 'array',
        'disliked_foods' => 'array',
        'preferred_cuisines' => 'array',
        'dietary_restrictions' => 'array',
        'monthly_budget' => 'decimal:2',
        'meals_per_day' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}