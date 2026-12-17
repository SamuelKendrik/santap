<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class FoodPreferenceController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();

        $preference = $user->foodPreference;
        $allergies = $user->allergies;

        $activeSubscription = $user->subscriptions()
            ->where('status', 'active')
            ->latest()
            ->first();

        $isLocked = $activeSubscription !== null;

        return view('food-preferences', compact(
            'user',
            'preference',
            'allergies',
            'isLocked',
            'activeSubscription'
        ));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $hasActiveSubscription = $user->subscriptions()
            ->where('status', 'active')
            ->exists();

        if ($hasActiveSubscription) {
            return redirect()
                ->route('food-preferences.edit')
                ->with(
                    'error',
                    'Your food preferences cannot be changed while your subscription is active. Please cancel your subscription first.'
                );
        }

        $favoriteOptions = [
            'Chicken', 'Beef', 'Fish', 'Egg', 'Shrimp',
            'Salmon', 'Tuna', 'Rice', 'Noodles', 'Corn',
            'Broccoli', 'Carrot', 'Spinach', 'Potato',
            'Sweet Potato', 'Tomato', 'Avocado', 'Mushroom',
            'Tofu', 'Tempeh', 'Cheese', 'Yogurt',
        ];

        $dislikedOptions = [
            'Spicy Food', 'Bitter Food', 'Seafood',
            'Mushroom', 'Onion', 'Garlic', 'Cilantro',
            'Eggplant', 'Liver', 'Bitter Melon',
            'Coconut', 'Ginger', 'Bell Pepper',
        ];

        $allergyOptions = [
            'Shrimp', 'Shellfish', 'Crab', 'Lobster',
            'Fish', 'Egg', 'Milk', 'Peanut',
            'Tree Nuts', 'Soy', 'Wheat', 'Sesame',
        ];

        $cuisineOptions = [
            'Indonesian', 'Japanese', 'Korean', 'Chinese',
            'Western', 'Mediterranean', 'Thai', 'Indian',
            'Italian', 'Mexican', 'Vietnamese',
        ];

        $dietaryOptions = [
            'Vegetarian', 'Vegan', 'High Protein',
            'Low Carb', 'Low Sugar', 'Low Sodium',
            'Dairy Free', 'Gluten Free',
        ];

        $validated = $request->validate([
            'favorite_foods' => ['nullable', 'array'],
            'favorite_foods.*' => [
                'string',
                'distinct:ignore_case',
                Rule::in($favoriteOptions),
            ],

            'disliked_foods' => ['nullable', 'array'],
            'disliked_foods.*' => [
                'string',
                'distinct:ignore_case',
                Rule::in($dislikedOptions),
            ],

            'allergies' => ['nullable', 'array'],
            'allergies.*' => [
                'string',
                'distinct:ignore_case',
                Rule::in($allergyOptions),
            ],

            'preferred_cuisines' => ['nullable', 'array'],
            'preferred_cuisines.*' => [
                'string',
                'distinct:ignore_case',
                Rule::in($cuisineOptions),
            ],

            'dietary_restrictions' => ['nullable', 'array'],
            'dietary_restrictions.*' => [
                'string',
                'distinct:ignore_case',
                Rule::in($dietaryOptions),
            ],

            'spice_level' => [
                'nullable',
                Rule::in(['none', 'mild', 'medium', 'hot']),
            ],

            'food_goal' => [
                'nullable',
                Rule::in([
                    'healthy',
                    'balanced',
                    'high_protein',
                    'weight_management',
                    'practical',
                ]),
            ],
        ]);

        $allergies = collect($validated['allergies'] ?? [])
            ->map(fn ($item) => trim($item))
            ->filter()
            ->unique(fn ($item) => strtolower($item))
            ->values();

        DB::transaction(function () use ($user, $validated, $allergies) {

            $user->foodPreference()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'favorite_foods' => $validated['favorite_foods'] ?? [],
                    'disliked_foods' => $validated['disliked_foods'] ?? [],
                    'preferred_cuisines' => $validated['preferred_cuisines'] ?? [],
                    'dietary_restrictions' => $validated['dietary_restrictions'] ?? [],
                    'spice_level' => $validated['spice_level'] ?? null,
                    'food_goal' => $validated['food_goal'] ?? null,
                    'meals_per_day' => 3,
                ]
            );

            $user->allergies()->delete();

            foreach ($allergies as $allergen) {
                $user->allergies()->create([
                    'allergen' => $allergen,
                ]);
            }

            // Existing generated plans are outdated after preference changes.
            $user->mealPlans()
                ->whereIn('status', ['draft', 'pending_approval'])
                ->update([
                    'status' => 'cancelled',
                ]);
        });

        return redirect()
            ->route('food-preferences.edit')
            ->with('success', 'Your food preferences have been successfully updated!');
    }
}