<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Menu;
use App\Models\Ingredient;

class AdditionalMenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            // =========================
            // BREAKFAST (15 MENUS)
            // =========================
            [
                'name' => 'Overnight Oats Banana',
                'description' => 'Chilled oats with bananas and milk.',
                'category' => 'Breakfast',
                'base_price' => 22000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian'],
                'ingredients' => ['Oats', 'Banana', 'Milk'],
            ],
            [
                'name' => 'Strawberry Yogurt Oats',
                'description' => 'Oats with yogurt and strawberries.',
                'category' => 'Breakfast',
                'base_price' => 25000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian'],
                'ingredients' => ['Oats', 'Yogurt', 'Strawberry'],
            ],
            [
                'name' => 'Chicken Sausage Toast',
                'description' => 'Toasted bread with chicken sausage and eggs.',
                'category' => 'Breakfast',
                'base_price' => 28000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Wheat Bread', 'Chicken Sausage', 'Egg'],
            ],
            [
                'name' => 'Avocado Egg Sandwich',
                'description' => 'Avocado sandwich with eggs.',
                'category' => 'Breakfast',
                'base_price' => 27000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian', 'High Protein'],
                'ingredients' => ['Wheat Bread', 'Avocado', 'Egg'],
            ],
            [
                'name' => 'Blueberry Chia Pudding',
                'description' => 'Chia pudding with blueberries and milk.',
                'category' => 'Breakfast',
                'base_price' => 26000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian'],
                'ingredients' => ['Chia Seeds', 'Blueberry', 'Milk'],
            ],
            [
                'name' => 'Chicken Breakfast Wrap',
                'description' => 'Tortilla wrap filled with chicken, eggs, and vegetables.',
                'category' => 'Breakfast',
                'base_price' => 29000,
                'cuisine' => 'Mexican',
                'spice_level' => 'mild',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Chicken', 'Egg', 'Lettuce', 'Tomato'],
            ],
            [
                'name' => 'Sweet Corn Omelette',
                'description' => 'Omelette with sweet corn.',
                'category' => 'Breakfast',
                'base_price' => 21000,
                'cuisine' => 'Indonesian',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian', 'High Protein', 'Low Carb'],
                'ingredients' => ['Egg', 'Corn', 'Spinach'],
            ],
            [
                'name' => 'Apple Cinnamon Oatmeal',
                'description' => 'Oatmeal with apples and cinnamon.',
                'category' => 'Breakfast',
                'base_price' => 23000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian'],
                'ingredients' => ['Oats', 'Apple', 'Milk'],
            ],
            [
                'name' => 'Beef Breakfast Rice',
                'description' => 'Rice served with stir-fried beef and eggs.',
                'category' => 'Breakfast',
                'base_price' => 30000,
                'cuisine' => 'Indonesian',
                'spice_level' => 'mild',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Beef', 'Rice', 'Egg', 'Onion'],
            ],
            [
                'name' => 'Tofu Scramble Toast',
                'description' => 'Stir-fried tofu served with whole wheat bread.',
                'category' => 'Breakfast',
                'base_price' => 24000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian', 'Vegan'],
                'ingredients' => ['Tofu', 'Wheat Bread', 'Tomato'],
            ],
            [
                'name' => 'Tropical Fruit Yogurt Bowl',
                'description' => 'Yogurt with bananas and mangoes.',
                'category' => 'Breakfast',
                'base_price' => 25000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian'],
                'ingredients' => ['Yogurt', 'Banana', 'Mango'],
            ],
            [
                'name' => 'Quinoa Breakfast Bowl',
                'description' => 'Quinoa served with eggs and spinach.',
                'category' => 'Breakfast',
                'base_price' => 30000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian', 'High Protein'],
                'ingredients' => ['Quinoa', 'Egg', 'Spinach'],
            ],
            [
                'name' => 'Tempeh Breakfast Wrap',
                'description' => 'Tempeh and vegetables wrapped in a tortilla.',
                'category' => 'Breakfast',
                'base_price' => 24000,
                'cuisine' => 'Indonesian',
                'spice_level' => 'mild',
                'dietary_tags' => ['Vegetarian', 'Vegan'],
                'ingredients' => ['Tempeh', 'Lettuce', 'Tomato'],
            ],
            [
                'name' => 'Pumpkin Oat Porridge',
                'description' => 'Pumpkin porridge with oats and milk.',
                'category' => 'Breakfast',
                'base_price' => 23000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian'],
                'ingredients' => ['Pumpkin', 'Oats', 'Milk'],
            ],
            [
                'name' => 'Chicken Potato Hash',
                'description' => 'Pan-fried potatoes with chicken and eggs.',
                'category' => 'Breakfast',
                'base_price' => 28000,
                'cuisine' => 'Western',
                'spice_level' => 'mild',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Chicken', 'Potato', 'Egg', 'Onion'],
            ],

            // =========================
            // LUNCH (9 MENUS)
            // =========================
            [
                'name' => 'Chicken Quinoa Salad',
                'description' => 'Grilled chicken with quinoa and vegetables.',
                'category' => 'Lunch',
                'base_price' => 38000,
                'cuisine' => 'Mediterranean',
                'spice_level' => 'none',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Chicken', 'Quinoa', 'Lettuce', 'Tomato'],
            ],
            [
                'name' => 'Beef Corn Rice Bowl',
                'description' => 'Beef served with corn and rice.',
                'category' => 'Lunch',
                'base_price' => 35000,
                'cuisine' => 'Indonesian',
                'spice_level' => 'mild',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Beef', 'Rice', 'Corn', 'Carrot'],
            ],
            [
                'name' => 'Japanese Chicken Udon',
                'description' => 'Udon noodles with chicken and vegetables.',
                'category' => 'Lunch',
                'base_price' => 34000,
                'cuisine' => 'Japanese',
                'spice_level' => 'none',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Chicken', 'Udon Noodles', 'Spinach', 'Carrot'],
            ],
            [
                'name' => 'Tuna Avocado Salad',
                'description' => 'Tuna salad with avocado and lettuce.',
                'category' => 'Lunch',
                'base_price' => 42000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['High Protein', 'Low Carb'],
                'ingredients' => ['Tuna', 'Avocado', 'Lettuce', 'Cucumber'],
            ],
            [
                'name' => 'Vegetable Quinoa Bowl',
                'description' => 'Quinoa with vegetables and tofu.',
                'category' => 'Lunch',
                'base_price' => 32000,
                'cuisine' => 'Mediterranean',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian', 'Vegan'],
                'ingredients' => ['Quinoa', 'Tofu', 'Broccoli', 'Carrot'],
            ],
            [
                'name' => 'Chicken Sweet Corn Rice',
                'description' => 'Grilled chicken served with rice and corn.',
                'category' => 'Lunch',
                'base_price' => 31000,
                'cuisine' => 'Indonesian',
                'spice_level' => 'mild',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Chicken', 'Rice', 'Corn', 'Cucumber'],
            ],
            [
                'name' => 'Beef Lettuce Wrap',
                'description' => 'Stir-fried beef wrapped in fresh lettuce.',
                'category' => 'Lunch',
                'base_price' => 37000,
                'cuisine' => 'Chinese',
                'spice_level' => 'medium',
                'dietary_tags' => ['High Protein', 'Low Carb'],
                'ingredients' => ['Beef', 'Lettuce', 'Carrot', 'Onion'],
            ],
            [
                'name' => 'Edamame Tofu Rice',
                'description' => 'Tofu and edamame served with rice.',
                'category' => 'Lunch',
                'base_price' => 29000,
                'cuisine' => 'Japanese',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian', 'Vegan', 'High Protein'],
                'ingredients' => ['Edamame', 'Tofu', 'Rice', 'Carrot'],
            ],
            [
                'name' => 'Grilled Turkey Sandwich',
                'description' => 'Turkey sandwich with lettuce and tomatoes.',
                'category' => 'Lunch',
                'base_price' => 39000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Turkey', 'Wheat Bread', 'Lettuce', 'Tomato'],
            ],

            // =========================
            // DINNER (12 MENUS)
            // =========================
            [
                'name' => 'Baked Chicken Pumpkin',
                'description' => 'Baked chicken with pumpkin and broccoli.',
                'category' => 'Dinner',
                'base_price' => 35000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Chicken', 'Pumpkin', 'Broccoli', 'Carrot'],
            ],
            [
                'name' => 'Beef Quinoa Dinner Bowl',
                'description' => 'Beef served with quinoa and vegetables.',
                'category' => 'Dinner',
                'base_price' => 42000,
                'cuisine' => 'Mediterranean',
                'spice_level' => 'mild',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Beef', 'Quinoa', 'Spinach', 'Tomato'],
            ],
            [
                'name' => 'Salmon Cauliflower Bowl',
                'description' => 'Grilled salmon with cauliflower.',
                'category' => 'Dinner',
                'base_price' => 52000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['High Protein', 'Low Carb'],
                'ingredients' => ['Salmon', 'Cauliflower', 'Broccoli', 'Carrot'],
            ],
            [
                'name' => 'Chicken Edamame Stir Fry',
                'description' => 'Stir-fried chicken with edamame and vegetables.',
                'category' => 'Dinner',
                'base_price' => 37000,
                'cuisine' => 'Chinese',
                'spice_level' => 'medium',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Chicken', 'Edamame', 'Bell Pepper', 'Carrot'],
            ],
            [
                'name' => 'Tofu Cauliflower Curry',
                'description' => 'Tofu curry with cauliflower.',
                'category' => 'Dinner',
                'base_price' => 30000,
                'cuisine' => 'Indian',
                'spice_level' => 'hot',
                'dietary_tags' => ['Vegetarian', 'Vegan'],
                'ingredients' => ['Tofu', 'Cauliflower', 'Tomato', 'Spinach'],
            ],
            [
                'name' => 'Turkey Vegetable Rice',
                'description' => 'Turkey served with rice and vegetables.',
                'category' => 'Dinner',
                'base_price' => 40000,
                'cuisine' => 'Western',
                'spice_level' => 'none',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Turkey', 'Rice', 'Broccoli', 'Carrot'],
            ],
            [
                'name' => 'Chicken Pasta Primavera',
                'description' => 'Chicken pasta with vegetables.',
                'category' => 'Dinner',
                'base_price' => 36000,
                'cuisine' => 'Italian',
                'spice_level' => 'none',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Chicken', 'Pasta', 'Broccoli', 'Tomato'],
            ],
            [
                'name' => 'Beef Black Bean Bowl',
                'description' => 'Beef with black beans and rice.',
                'category' => 'Dinner',
                'base_price' => 39000,
                'cuisine' => 'Mexican',
                'spice_level' => 'medium',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Beef', 'Black Beans', 'Rice', 'Tomato'],
            ],
            [
                'name' => 'Vegetable Stuffed Pumpkin',
                'description' => 'Roasted pumpkin stuffed with quinoa and vegetables.',
                'category' => 'Dinner',
                'base_price' => 31000,
                'cuisine' => 'Mediterranean',
                'spice_level' => 'none',
                'dietary_tags' => ['Vegetarian', 'Vegan'],
                'ingredients' => ['Pumpkin', 'Quinoa', 'Spinach', 'Tomato'],
            ],
            [
                'name' => 'Chicken Cauliflower Rice',
                'description' => 'Grilled chicken served with cauliflower rice.',
                'category' => 'Dinner',
                'base_price' => 34000,
                'cuisine' => 'Western',
                'spice_level' => 'mild',
                'dietary_tags' => ['High Protein', 'Low Carb'],
                'ingredients' => ['Chicken', 'Cauliflower', 'Carrot', 'Spinach'],
            ],
            [
                'name' => 'Tuna Tomato Pasta',
                'description' => 'Tuna pasta with tomato sauce.',
                'category' => 'Dinner',
                'base_price' => 40000,
                'cuisine' => 'Italian',
                'spice_level' => 'none',
                'dietary_tags' => ['High Protein'],
                'ingredients' => ['Tuna', 'Pasta', 'Tomato', 'Onion'],
            ],
            [
                'name' => 'Tempeh Black Bean Bowl',
                'description' => 'Tempeh and black beans served with vegetables.',
                'category' => 'Dinner',
                'base_price' => 29000,
                'cuisine' => 'Mexican',
                'spice_level' => 'medium',
                'dietary_tags' => ['Vegetarian', 'Vegan', 'High Protein'],
                'ingredients' => ['Tempeh', 'Black Beans', 'Corn', 'Tomato'],
            ],
        ];

        $allergenGroups = [
            'Milk' => 'Dairy',
            'Yogurt' => 'Dairy',
            'Cheese' => 'Dairy',
            'Egg' => 'Egg',
            'Tofu' => 'Soy',
            'Tempeh' => 'Soy',
            'Edamame' => 'Soy',
            'Wheat Bread' => 'Wheat',
            'Udon Noodles' => 'Wheat',
            'Pasta' => 'Wheat',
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
                    $ingredient = Ingredient::firstOrCreate(
                        ['name' => $ingredientName]
                    );

                    if (isset($allergenGroups[$ingredientName])) {
                        $ingredient->update([
                            'allergen_group' => $allergenGroups[$ingredientName],
                        ]);
                    }

                    $ingredientIds[] = $ingredient->id;
                }

                $menu->ingredients()->sync($ingredientIds);
            }
        });
    }
}