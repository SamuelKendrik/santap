<?php

namespace App\Services;

use App\Models\User;
use App\Models\Menu;
use Illuminate\Support\Collection;

class MenuRecommendationService
{
    private const SPICE_LEVELS = [
        'none' => 0,
        'mild' => 1,
        'medium' => 2,
        'hot' => 3,
    ];

    private const ALLERGEN_GROUPS = [
        'shrimp' => ['shrimp', 'shellfish'],
        'shellfish' => ['shellfish', 'shrimp', 'crab', 'lobster'],
        'crab' => ['crab', 'shellfish'],
        'lobster' => ['lobster', 'shellfish'],
        'fish' => ['fish'],
        'egg' => ['egg'],
        'milk' => ['milk', 'dairy'],
        'peanut' => ['peanut'],
        'tree nuts' => ['tree_nuts', 'tree nuts'],
        'soy' => ['soy'],
        'wheat' => ['wheat', 'gluten'],
        'sesame' => ['sesame'],
    ];

    public function recommend(User $user): Collection
    {
        $preference = $user->foodPreference;

        $toList = function ($value) {
            if (is_string($value)) {
                $value = json_decode($value, true) ?? [];
            }

            return collect(is_array($value) ? $value : [])
                ->map(fn ($item) => $this->normalize($item))
                ->filter()
                ->values();
        };

        $allergies = $user->allergies
            ->pluck('allergen')
            ->map(fn ($item) => $this->normalize($item))
            ->filter()
            ->values();

        $favoriteFoods = $toList($preference?->favorite_foods);
        $dislikedFoods = $toList($preference?->disliked_foods);
        $preferredCuisines = $toList($preference?->preferred_cuisines);
        $dietaryRestrictions = $toList($preference?->dietary_restrictions);

        $spiceLevel = $this->normalize($preference?->spice_level);
        $foodGoal = $this->normalize($preference?->food_goal);

        $menus = Menu::with('ingredients')
            ->where('is_available', true)
            ->get();

        return $menus
            ->filter(function ($menu) use (
                $allergies,
                $dietaryRestrictions,
                $dislikedFoods,
                $spiceLevel
            ) {
                return $this->passesAllergyCheck($menu, $allergies)
                    && $this->passesDietaryCheck($menu, $dietaryRestrictions)
                    && $this->passesDislikedFoodCheck($menu, $dislikedFoods)
                    && $this->passesSpiceCheck($menu, $spiceLevel);
            })
            ->map(function ($menu) use (
                $favoriteFoods,
                $preferredCuisines,
                $foodGoal,
                $spiceLevel
            ) {
                $ingredientNames = $menu->ingredients
                    ->pluck('name')
                    ->map(fn ($name) => $this->normalize($name));

                $favoriteMatches = $ingredientNames
                    ->intersect($favoriteFoods)
                    ->count();

                $score = $favoriteMatches * 10;

                $cuisine = $this->normalize($menu->cuisine);

                if ($cuisine && $preferredCuisines->contains($cuisine)) {
                    $score += 15;
                }

                $menuSpice = $this->normalize($menu->spice_level);

                if ($spiceLevel && $menuSpice === $spiceLevel) {
                    $score += 10;
                }

                $menuTags = collect($menu->dietary_tags ?? [])
                    ->map(fn ($tag) => $this->normalize($tag));

                if ($foodGoal && $menuTags->contains($foodGoal)) {
                    $score += 15;
                }

                $menu->recommendation_score = $score;

                return $menu;
            })
            ->sortByDesc('recommendation_score')
            ->values();
    }

    private function normalize(?string $value): string
    {
        return preg_replace(
            '/[\s-]+/',
            '_',
            strtolower(trim($value ?? ''))
        );
    }

    private function passesAllergyCheck(Menu $menu, Collection $allergies): bool
    {
        foreach ($menu->ingredients as $ingredient) {
            $name = $this->normalize($ingredient->name);
            $group = $this->normalize($ingredient->allergen_group);

            foreach ($allergies as $allergy) {
                $relatedGroups = self::ALLERGEN_GROUPS[$allergy] ?? [$allergy];

                if ($name === $allergy || in_array($group, $relatedGroups, true)) {
                    return false;
                }
            }
        }

        return true;
    }

    private function passesDietaryCheck(
        Menu $menu,
        Collection $restrictions
    ): bool {
        $ingredients = $menu->ingredients;

        $ingredientNames = $ingredients
            ->pluck('name')
            ->map(fn ($name) => $this->normalize($name));

        $ingredientGroups = $ingredients
            ->pluck('allergen_group')
            ->map(fn ($group) => $this->normalize($group));

        $tags = collect($menu->dietary_tags ?? [])
            ->map(fn ($tag) => $this->normalize($tag));

        foreach ($restrictions as $restriction) {
            if ($restriction === 'vegan') {
                if (
                    !$tags->contains('vegan') ||
                    $ingredientGroups->contains('animal_product')
                ) {
                    return false;
                }
            }

            if ($restriction === 'vegetarian') {
                if (
                    !$tags->contains('vegetarian') ||
                    $ingredientGroups->contains('meat') ||
                    $ingredientGroups->contains('fish') ||
                    $ingredientGroups->contains('shellfish')
                ) {
                    return false;
                }
            }

            if ($restriction === 'dairy_free') {
                if (
                    !$tags->contains('dairy_free') ||
                    $ingredientGroups->contains('milk') ||
                    $ingredientGroups->contains('dairy')
                ) {
                    return false;
                }
            }

            if ($restriction === 'gluten_free') {
                if (
                    !$tags->contains('gluten_free') ||
                    $ingredientGroups->contains('wheat') ||
                    $ingredientGroups->contains('gluten')
                ) {
                    return false;
                }
            }

            if (in_array($restriction, [
                'high_protein',
                'low_carb',
                'low_sugar',
                'low_sodium',
            ], true)) {
                if (!$tags->contains($restriction)) {
                    return false;
                }
            }
        }

        return true;
    }

    private function passesDislikedFoodCheck(
        Menu $menu,
        Collection $dislikedFoods
    ): bool {
        $ingredientNames = $menu->ingredients
            ->pluck('name')
            ->map(fn ($name) => $this->normalize($name));

        $ingredientGroups = $menu->ingredients
            ->pluck('allergen_group')
            ->map(fn ($group) => $this->normalize($group));

        foreach ($dislikedFoods as $disliked) {
            if ($disliked === 'seafood') {
                if (
                    $ingredientGroups->contains('fish') ||
                    $ingredientGroups->contains('shellfish')
                ) {
                    return false;
                }
            } elseif ($disliked === 'spicy_food') {
                if ($this->normalize($menu->spice_level) !== 'none') {
                    return false;
                }
            } elseif ($disliked === 'bitter_food') {
                if (collect($menu->dietary_tags ?? [])
                    ->map(fn ($tag) => $this->normalize($tag))
                    ->contains('bitter')) {
                    return false;
                }
            } elseif ($ingredientNames->contains($disliked)) {
                return false;
            }
        }

        return true;
    }

    private function passesSpiceCheck(Menu $menu, string $spiceLevel): bool
    {
        if (!$spiceLevel) {
            return true;
        }

        $menuSpice = $this->normalize($menu->spice_level);

        if (
            !isset(self::SPICE_LEVELS[$spiceLevel]) ||
            !isset(self::SPICE_LEVELS[$menuSpice])
        ) {
            return false;
        }

        return self::SPICE_LEVELS[$menuSpice]
            <= self::SPICE_LEVELS[$spiceLevel];
    }
}