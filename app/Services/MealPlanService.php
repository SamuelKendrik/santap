<?php

namespace App\Services;

use App\Models\User;
use App\Models\MealPlan;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MealPlanService
{
    public function create(User $user, string $plan): MealPlan
    {
        return DB::transaction(function () use ($user, $plan) {

            $generator = app(MealPlanGeneratorService::class);

            $generatedMenus = $generator->generate($user, $plan);

            if ($generatedMenus->count() !== 90) {
                throw new RuntimeException(
                    'The meal plan must contain exactly 90 meals.'
                );
            }

            $mealPlan = MealPlan::create([
                'user_id' => $user->id,
                'plan_name' => $plan,
                'status' => 'pending_approval',
                'total_price' => $generatedMenus->sum(
                    fn ($item) => (float) $item['menu']->base_price
                ),
            ]);

            $startDate = now()->startOfDay();

            foreach ($generatedMenus as $item) {
                $menu = $item['menu'];

                $scheduledDate = $startDate->copy()
                    ->addDays($item['day_number'] - 1);

                $mealPlan->items()->create([
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'menu_description' => $menu->description,
                    'category' => $item['meal_type'],
                    'day_number' => $item['day_number'],
                    'scheduled_date' => $scheduledDate,
                    'base_price' => $menu->base_price,
                ]);
            }

            return $mealPlan->load('items');
        });
    }
}