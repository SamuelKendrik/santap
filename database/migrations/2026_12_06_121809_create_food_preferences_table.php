<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('food_preferences', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            $table->json('favorite_foods')->nullable();
            $table->json('disliked_foods')->nullable();

            $table->decimal('monthly_budget', 12, 2)->nullable();

            $table->unsignedTinyInteger('meals_per_day')
                ->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('food_preferences');
    }
};