@extends('layouts.app')

@section('title', 'Food Preferences - Santap')

@section('content')

<div class="dashboard-page">

    <section class="dashboard-welcome">
        <div>
            <span class="dashboard-eyebrow">PERSONAL FOOD PROFILE</span>
            <h1>Food Preferences 🥗</h1>
            <p>Tell us about your food preferences and let Santap create a meal plan that suits your needs.</p>
        </div>
    </section>

    @if(session('success'))
        <div class="preference-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="preference-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="preference-error">
            <strong>Please check the information you entered:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($isLocked)
        <div class="preference-error">
            <strong>🔒 Preferences Are Locked</strong>
            <p>Your preferences cannot be changed while your subscription is active.</p>
            <p>Plan: {{ $activeSubscription->plan_name }}</p>
            <p>
                Valid Until:
                {{ $activeSubscription->end_date
                    ? \Carbon\Carbon::parse($activeSubscription->end_date)->format('d M Y')
                    : 'Not specified' }}
            </p>
        </div>
    @endif

    @php
        $favoriteFoods = old('favorite_foods', $preference?->favorite_foods ?? []);
        $dislikedFoods = old('disliked_foods', $preference?->disliked_foods ?? []);
        $selectedAllergies = old('allergies', $allergies->pluck('allergen')->all());
        $preferredCuisines = old('preferred_cuisines', $preference?->preferred_cuisines ?? []);
        $dietaryRestrictions = old('dietary_restrictions', $preference?->dietary_restrictions ?? []);
        $spiceLevel = old('spice_level', $preference?->spice_level);
        $foodGoal = old('food_goal', $preference?->food_goal);
    @endphp

    <form
        action="{{ route('food-preferences.update') }}"
        method="POST"
        class="preference-form"
    >
        @csrf
        @method('PUT')

        <fieldset class="preference-fieldset" {{ $isLocked ? 'disabled' : '' }}>

            {{-- FAVORITE FOODS --}}
            <section class="dashboard-section">
                <div class="dashboard-section-heading">
                    <div>
                        <span class="dashboard-eyebrow">YOUR FAVORITES</span>
                        <h2>Favorite Foods</h2>
                        <p>Select the ingredients and foods you enjoy.</p>
                    </div>
                </div>

                <div class="preference-options">
                    @foreach([
                        'Chicken', 'Beef', 'Fish', 'Egg', 'Shrimp',
                        'Salmon', 'Tuna', 'Rice', 'Noodles', 'Corn',
                        'Broccoli', 'Carrot', 'Spinach', 'Potato',
                        'Sweet Potato', 'Tomato', 'Avocado', 'Mushroom',
                        'Tofu', 'Tempeh', 'Cheese', 'Yogurt'
                    ] as $food)

                        <label class="preference-option">
                            <input type="checkbox" name="favorite_foods[]" value="{{ $food }}"
                                {{ in_array($food, $favoriteFoods) ? 'checked' : '' }}>
                            <span>{{ $food }}</span>
                        </label>

                    @endforeach
                </div>
            </section>

            {{-- DISLIKED FOODS --}}
            <section class="dashboard-section">
                <div class="dashboard-section-heading">
                    <div>
                        <span class="dashboard-eyebrow">FOOD RESTRICTIONS</span>
                        <h2>Disliked Foods</h2>
                        <p>Select ingredients or flavors you prefer to avoid.</p>
                    </div>
                </div>

                <div class="preference-options">
                    @foreach([
                        'Spicy Food', 'Bitter Food', 'Seafood',
                        'Mushroom', 'Onion', 'Garlic', 'Cilantro',
                        'Eggplant', 'Liver', 'Bitter Melon',
                        'Coconut', 'Ginger', 'Bell Pepper'
                    ] as $food)

                        <label class="preference-option">
                            <input type="checkbox" name="disliked_foods[]" value="{{ $food }}"
                                {{ in_array($food, $dislikedFoods) ? 'checked' : '' }}>
                            <span>{{ $food }}</span>
                        </label>

                    @endforeach
                </div>
            </section>

            {{-- ALLERGIES --}}
            <section class="dashboard-section">
                <div class="dashboard-section-heading">
                    <div>
                        <span class="dashboard-eyebrow">ALLERGY INFORMATION</span>
                        <h2>Food Allergies</h2>
                        <p>Select all allergens that must be avoided.</p>
                    </div>
                </div>

                <div class="preference-options">
                    @foreach([
                        'Shrimp', 'Shellfish', 'Crab', 'Lobster',
                        'Fish', 'Egg', 'Milk', 'Peanut',
                        'Tree Nuts', 'Soy', 'Wheat', 'Sesame'
                    ] as $allergen)

                        <label class="preference-option">
                            <input type="checkbox" name="allergies[]" value="{{ $allergen }}"
                                {{ in_array($allergen, $selectedAllergies) ? 'checked' : '' }}>
                            <span>{{ $allergen }}</span>
                        </label>

                    @endforeach
                </div>

                <p class="preference-warning">
                    ⚠️ Allergies are mandatory restrictions when selecting meals.
                    Please also be aware of potential cross-contamination risks.
                </p>
            </section>

            {{-- CUISINE --}}
            <section class="dashboard-section">
                <div class="dashboard-section-heading">
                    <div>
                        <span class="dashboard-eyebrow">CUISINE PREFERENCES</span>
                        <h2>Favorite Cuisines</h2>
                        <p>Select the types of cuisine you enjoy the most.</p>
                    </div>
                </div>

                <div class="preference-options">
                    @foreach([
                        'Indonesian', 'Japanese', 'Korean', 'Chinese',
                        'Western', 'Mediterranean', 'Thai', 'Indian',
                        'Italian', 'Mexican', 'Vietnamese'
                    ] as $cuisine)

                        <label class="preference-option">
                            <input type="checkbox" name="preferred_cuisines[]" value="{{ $cuisine }}"
                                {{ in_array($cuisine, $preferredCuisines) ? 'checked' : '' }}>
                            <span>{{ $cuisine }}</span>
                        </label>

                    @endforeach
                </div>
            </section>

            {{-- DIETARY RESTRICTIONS --}}
            <section class="dashboard-section">
                <div class="dashboard-section-heading">
                    <div>
                        <span class="dashboard-eyebrow">DIETARY NEEDS</span>
                        <h2>Dietary Requirements</h2>
                        <p>Select the dietary patterns or nutritional requirements you want to follow.</p>
                    </div>
                </div>

                <div class="preference-options">
                    @foreach([
                        'Vegetarian', 'Vegan', 'High Protein',
                        'Low Carb', 'Low Sugar', 'Low Sodium',
                        'Dairy Free', 'Gluten Free'
                    ] as $diet)

                        <label class="preference-option">
                            <input type="checkbox" name="dietary_restrictions[]" value="{{ $diet }}"
                                {{ in_array($diet, $dietaryRestrictions) ? 'checked' : '' }}>
                            <span>{{ $diet }}</span>
                        </label>

                    @endforeach
                </div>
            </section>

            {{-- SPICE LEVEL --}}
            <section class="dashboard-section">
                <div class="dashboard-section-heading">
                    <div>
                        <span class="dashboard-eyebrow">SPICE PREFERENCE</span>
                        <h2>Spice Level</h2>
                        <p>How spicy do you like your food?</p>
                    </div>
                </div>

                <div class="preference-options">
                    @foreach([
                        'none' => 'Not Spicy',
                        'mild' => 'Mildly Spicy',
                        'medium' => 'Medium Spicy',
                        'hot' => 'Very Spicy'
                    ] as $value => $label)

                        <label class="preference-option">
                            <input type="radio" name="spice_level" value="{{ $value }}"
                                {{ $spiceLevel === $value ? 'checked' : '' }}>
                            <span>{{ $label }}</span>
                        </label>

                    @endforeach
                </div>
            </section>

            {{-- FOOD GOAL --}}
            <section class="dashboard-section">
                <div class="dashboard-section-heading">
                    <div>
                        <span class="dashboard-eyebrow">YOUR FOOD GOALS</span>
                        <h2>Food Goals</h2>
                        <p>What do you want to achieve through your daily eating habits?</p>
                    </div>
                </div>

                <div class="preference-options">
                    @foreach([
                        'healthy' => 'Healthy Eating',
                        'balanced' => 'Balanced Nutrition',
                        'high_protein' => 'Increase Protein Intake',
                        'weight_management' => 'Weight Management',
                        'practical' => 'Practical Daily Meals'
                    ] as $value => $label)

                        <label class="preference-option">
                            <input type="radio" name="food_goal" value="{{ $value }}"
                                {{ $foodGoal === $value ? 'checked' : '' }}>
                            <span>{{ $label }}</span>
                        </label>

                    @endforeach
                </div>
            </section>

        </fieldset>

        @if(!$isLocked)
            <button type="submit" class="dashboard-btn preference-submit">
                Save Preferences
                <span>→</span>
            </button>
        @else
            <p class="preference-warning">
                You will be able to edit your preferences again after your subscription is cancelled.
            </p>
        @endif

    </form>

</div>

@endsection