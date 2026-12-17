<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Menu;
use App\Models\Ingredient;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'name' => 'Chicken Teriyaki Rice Bowl',
                'description' => 'Teriyaki chicken served with rice and vegetables.',
                'category' => 'Lunch',
                'base_price' => 30000,
                'cuisine' => 'Japanese',
                'spice_level' => 'none',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Chicken', 'Rice', 'Carrot', 'Broccoli'],
            ],
            [
                'name' => 'Grilled Chicken Breast',
                'description' => 'Grilled chicken breast served with potatoes and carrots.',
                'category' => 'Dinner',
                'base_price' => 32000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Chicken', 'Potato', 'Carrot', 'Spinach'],
            ],
            [
                'name' => 'Beef Black Pepper Rice',
                'description' => 'Black pepper beef served with rice.',
                'category' => 'Lunch',
                'base_price' => 38000,
                'cuisine' => 'Chinese',
                'spice_level' => 'medium',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Beef', 'Rice', 'Bell Pepper', 'Onion'],
            ],
            [
                'name' => 'Salmon Teriyaki Bowl',
                'description' => 'Grilled salmon with teriyaki sauce served with rice.',
                'category' => 'Dinner',
                'base_price' => 55000,
                'cuisine' => 'Japanese',
                'spice_level' => 'none',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Salmon', 'Rice', 'Broccoli', 'Carrot'],
            ],
            [
                'name' => 'Vegetable Tofu Bowl',
                'description' => 'Tofu served with rice and fresh vegetables.',
                'category' => 'Lunch',
                'base_price' => 28000,
                'cuisine' => 'Indonesian',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian', 'Vegan'],
                'ingredients' => ['Tofu', 'Rice', 'Broccoli', 'Carrot'],
            ],
            [
                'name' => 'Chicken Fried Rice',
                'description' => 'Chicken fried rice with eggs and vegetables.',
                'category' => 'Lunch',
                'base_price' => 27000,
                'cuisine' => 'Indonesian',
                'spice_level' => 'mild',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Chicken', 'Rice', 'Egg', 'Carrot'],
            ],
            [
                'name' => 'Beef Yakiniku Bowl',
                'description' => 'Yakiniku beef served with rice and onions.',
                'category' => 'Dinner',
                'base_price' => 40000,
                'cuisine' => 'Japanese',
                'spice_level' => 'none',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Beef', 'Rice', 'Onion', 'Bell Pepper'],
            ],
            [
                'name' => 'Tuna Rice Bowl',
                'description' => 'Tuna served with rice and vegetables.',
                'category' => 'Lunch',
                'base_price' => 42000,
                'cuisine' => 'Japanese',
                'spice_level' => 'mild',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Tuna', 'Rice', 'Carrot', 'Spinach'],
            ],
            [
                'name' => 'Chicken Vegetable Soup',
                'description' => 'Warm chicken soup with potatoes and carrots.',
                'category' => 'Dinner',
                'base_price' => 26000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Chicken', 'Potato', 'Carrot', 'Spinach'],
            ],
            [
                'name' => 'Tempeh Rice Bowl',
                'description' => 'Fried tempeh served with rice and vegetables.',
                'category' => 'Lunch',
                'base_price' => 22000,
                'cuisine' => 'Indonesian',
                'spice_level' => 'mild',
                'dietary_tags' => ['Vegetarian', 'Vegan'],
                'ingredients' => ['Tempeh', 'Rice', 'Spinach', 'Carrot'],
            ],
            [
                'name' => 'Chicken Pesto Pasta',
                'description' => 'Pasta with chicken and pesto sauce.',
                'category' => 'Dinner',
                'base_price' => 35000,
                'cuisine' => 'Italian',
                'spice_level' => 'none',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Chicken', 'Noodles', 'Cheese', 'Tomato'],
            ],
            [
                'name' => 'Beef Spaghetti',
                'description' => 'Spaghetti with beef and tomato sauce.',
                'category' => 'Dinner',
                'base_price' => 38000,
                'cuisine' => 'Italian',
                'spice_level' => 'none',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Beef', 'Noodles', 'Tomato', 'Onion'],
            ],
            [
                'name' => 'Vegetable Fried Noodles',
                'description' => 'Stir-fried noodles with tofu and vegetables.',
                'category' => 'Lunch',
                'base_price' => 24000,
                'cuisine' => 'Indonesian',
                'spice_level' => 'mild',
                'dietary_tags' => ['Vegetarian'],
                'ingredients' => ['Noodles', 'Tofu', 'Carrot', 'Broccoli'],
            ],
            [
                'name' => 'Chicken Katsu Bowl',
                'description' => 'Chicken katsu served with rice and vegetables.',
                'category' => 'Lunch',
                'base_price' => 33000,
                'cuisine' => 'Japanese',
                'spice_level' => 'none',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Chicken', 'Rice', 'Egg', 'Carrot'],
            ],
            [
                'name' => 'Beef Rendang Rice',
                'description' => 'Beef rendang served with rice and vegetables.',
                'category' => 'Lunch',
                'base_price' => 35000,
                'cuisine' => 'Indonesian',
                'spice_level' => 'hot',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Beef', 'Rice', 'Potato'],
            ],
            [
                'name' => 'Grilled Fish with Rice',
                'description' => 'Grilled fish served with rice and spinach.',
                'category' => 'Dinner',
                'base_price' => 35000,
                'cuisine' => 'Indonesian',
                'spice_level' => 'mild',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Fish', 'Rice', 'Spinach', 'Tomato'],
            ],
            [
                'name' => 'Shrimp Garlic Rice',
                'description' => 'Stir-fried shrimp with garlic served with rice.',
                'category' => 'Lunch',
                'base_price' => 40000,
                'cuisine' => 'Chinese',
                'spice_level' => 'none',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Shrimp', 'Rice', 'Garlic'],
            ],
            [
                'name' => 'Vegetable Salad Bowl',
                'description' => 'Fresh vegetable salad with avocado.',
                'category' => 'Lunch',
                'base_price' => 25000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian', 'Vegan', 'Low Carb'],
                'ingredients' => ['Broccoli', 'Carrot', 'Tomato', 'Avocado'],
            ],
            [
                'name' => 'Tofu Vegetable Soup',
                'description' => 'Tofu soup with spinach and carrots.',
                'category' => 'Dinner',
                'base_price' => 23000,
                'cuisine' => 'Chinese',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian', 'Vegan'],
                'ingredients' => ['Tofu', 'Spinach', 'Carrot', 'Tomato'],
            ],
            [
                'name' => 'Chicken Burrito Bowl',
                'description' => 'Chicken served with rice, tomatoes, and avocado.',
                'category' => 'Lunch',
                'base_price' => 38000,
                'cuisine' => 'Mexican',
                'spice_level' => 'medium',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Chicken', 'Rice', 'Tomato', 'Avocado'],
            ],
            [
                'name' => 'Beef Taco Rice Bowl',
                'description' => 'Seasoned beef served with rice and tomatoes.',
                'category' => 'Dinner',
                'base_price' => 39000,
                'cuisine' => 'Mexican',
                'spice_level' => 'medium',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Beef', 'Rice', 'Tomato', 'Bell Pepper'],
            ],
            [
                'name' => 'Chicken Satay Rice',
                'description' => 'Chicken satay served with rice and vegetables.',
                'category' => 'Lunch',
                'base_price' => 30000,
                'cuisine' => 'Indonesian',
                'spice_level' => 'mild',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Chicken', 'Rice', 'Cucumber', 'Carrot'],
            ],
            [
                'name' => 'Egg and Avocado Toast',
                'description' => 'Toasted bread topped with eggs and avocado.',
                'category' => 'Breakfast',
                'base_price' => 25000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian', 'High Protein'],
                'ingredients' => ['Egg', 'Avocado', 'Wheat Bread'],
            ],
            [
                'name' => 'Vegetable Omelette',
                'description' => 'Omelette with spinach and tomatoes.',
                'category' => 'Breakfast',
                'base_price' => 20000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian', 'High Protein', 'Low Carb'],
                'ingredients' => ['Egg', 'Spinach', 'Tomato'],
            ],
            [
                'name' => 'Banana Yogurt Bowl',
                'description' => 'Yogurt with bananas and fresh fruit.',
                'category' => 'Breakfast',
                'base_price' => 22000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian'],
                'ingredients' => ['Yogurt', 'Banana'],
            ],
            [
                'name' => 'Chicken Porridge',
                'description' => 'Rice porridge with chicken and eggs.',
                'category' => 'Breakfast',
                'base_price' => 22000,
                'cuisine' => 'Indonesian',
                'spice_level' => 'none',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Chicken', 'Rice', 'Egg'],
            ],
            [
                'name' => 'Sweet Potato Egg Bowl',
                'description' => 'Steamed sweet potatoes served with eggs and spinach.',
                'category' => 'Breakfast',
                'base_price' => 23000,
                'cuisine' => 'Indonesian',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian', 'High Protein'],
                'ingredients' => ['Sweet Potato', 'Egg', 'Spinach'],
            ],
            [
                'name' => 'Mushroom Tofu Rice',
                'description' => 'Tofu and mushrooms served with warm rice.',
                'category' => 'Dinner',
                'base_price' => 28000,
                'cuisine' => 'Chinese',
                'spice_level' => 'mild',
                'dietary_tags' => ['Vegetarian', 'Vegan'],
                'ingredients' => ['Tofu', 'Mushroom', 'Rice', 'Carrot'],
            ],
            [
                'name' => 'Chicken Curry Rice',
                'description' => 'Chicken curry served with rice and potatoes.',
                'category' => 'Dinner',
                'base_price' => 33000,
                'cuisine' => 'Indian',
                'spice_level' => 'hot',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Chicken', 'Rice', 'Potato', 'Tomato'],
            ],
            [
                'name' => 'Grilled Tempeh Salad',
                'description' => 'Grilled tempeh served with a fresh vegetable salad.',
                'category' => 'Lunch',
                'base_price' => 25000,
                'cuisine' => 'Mediterranean',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian', 'Vegan', 'Low Carb'],
                'ingredients' => ['Tempeh', 'Broccoli', 'Tomato', 'Avocado'],
            ],
        ];

        $allergenGroups = [
            'Shrimp' => 'Shellfish',
            'Salmon' => 'Fish',
            'Fish' => 'Fish',
            'Tuna' => 'Fish',
            'Egg' => 'Egg',
            'Milk' => 'Dairy',
            'Cheese' => 'Dairy',
            'Yogurt' => 'Dairy',
            'Tofu' => 'Soy',
            'Tempeh' => 'Soy',
            'Wheat Bread' => 'Wheat',
            'Noodles' => 'Wheat',
        ];

        DB::transaction(function () use ($menus, $allergenGroups) {
            foreach ($menus as $item) {
                $menu = Menu::updateOrCreate(
                    ['name' => $item['name']],
                    [
                        'description' => $item['description'],
                        'category' => $item['category'],
                        'base_price' => $item['base_price'],
                        'cuisine' => $item['cuisine'],
                        'spice_level' => $item['spice_level'],
                        'dietary_tags' => $item['dietary_tags'],
                        'is_available' => true,
                    ]
                );

                $ingredientIds = [];

                foreach ($item['ingredients'] as $ingredientName) {
                    $ingredient = Ingredient::updateOrCreate(
                        ['name' => $ingredientName],
                        [
                            'allergen_group' => $allergenGroups[$ingredientName] ?? null,
                        ]
                    );

                    $ingredientIds[] = $ingredient->id;
                }

                $menu->ingredients()->sync($ingredientIds);
            }
        });
    }
}