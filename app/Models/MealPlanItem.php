<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MealPlanItem extends Model
{
    protected $fillable = [
        'meal_plan_id',
        'menu_id',
        'menu_name',
        'menu_description',
        'category',
        'day_number',
        'scheduled_date',
        'base_price',
    ];

    protected function casts(): array
    {
        return [
            'day_number' => 'integer',
            'scheduled_date' => 'date',
            'base_price' => 'decimal:2',
        ];
    }

    public function mealPlan(): BelongsTo
    {
        return $this->belongsTo(MealPlan::class);
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }
}