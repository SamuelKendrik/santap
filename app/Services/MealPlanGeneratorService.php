<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Collection;
use RuntimeException;

class MealPlanGeneratorService
{
    public function generate(User $user, string $plan): Collection
    {
        $categories = [
            'breakfast' => 'Breakfast',
            'lunch' => 'Lunch',
            'dinner' => 'Dinner',
        ];

        $tierIndexes = [
            'Murah' => 0,
            'Reguler' => 1,
            'Premium' => 2,
        ];

        if (!isset($tierIndexes[$plan])) {
            throw new RuntimeException('Invalid subscription plan selected.');
        }

        $recommendationService = app(MenuRecommendationService::class);

        // Apply existing allergies, dietary restrictions, and preferences.
        $recommendedMenus = $recommendationService->recommend($user);

        $result = collect();

        foreach ($categories as $mealType => $category) {

            // Get menus belonging to the current meal category.
            $availableMenus = $recommendedMenus
                ->filter(fn ($menu) =>
                    strtolower($menu->category ?? '') === strtolower($category)
                )
                ->sortBy(fn ($menu) => (float) $menu->base_price)
                ->values();

            if ($availableMenus->isEmpty()) {
                throw new RuntimeException(
                    "No {$category} menus match the customer's preferences."
                );
            }

            // Divide the available menus into three price tiers.
            $menuCount = $availableMenus->count();
            $tierIndex = $tierIndexes[$plan];

            $start = (int) floor($tierIndex * $menuCount / 3);
            $end = (int) floor(($tierIndex + 1) * $menuCount / 3);

            // If there are fewer than three menus, use the closest
            // available menu instead of returning an empty tier.
            if ($end <= $start) {
                $start = min($start, $menuCount - 1);
                $end = $start + 1;
            }

            $tierMenus = $availableMenus
                ->slice($start, $end - $start)
                ->sortByDesc('recommendation_score')
                ->values();

            if ($tierMenus->isEmpty()) {
                throw new RuntimeException(
                    "No menus are available for the selected {$plan} plan."
                );
            }

            $tierMenuCount = $tierMenus->count();

            // Generate 30 meals for this category.
            for ($day = 1; $day <= 30; $day++) {

                $menuIndex = ($day - 1) % $tierMenuCount;

                $menu = $tierMenus->get($menuIndex);

                $result->push([
                    'day_number' => $day,
                    'meal_type' => $mealType,
                    'menu' => $menu,
                    'plan' => $plan,
                ]);
            }
        }

        return $result;
    }
}