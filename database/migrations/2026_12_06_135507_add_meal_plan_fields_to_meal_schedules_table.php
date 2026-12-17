<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('meal_schedules', function (Blueprint $table) {
            $table->foreignId('menu_id')
                ->nullable()
                ->after('user_id')
                ->constrained('menus')
                ->nullOnDelete();

            $table->foreignId('subscription_id')
                ->nullable()
                ->after('menu_id')
                ->constrained('subscriptions')
                ->nullOnDelete();

            $table->enum('meal_type', ['breakfast', 'lunch', 'dinner'])
                ->nullable()
                ->after('meal_name');

            $table->unsignedTinyInteger('day_number')
                ->nullable()
                ->after('meal_type');

            $table->unique(
                ['subscription_id', 'scheduled_date', 'meal_type'],
                'unique_subscription_daily_meal'
            );
        });
    }

    public function down(): void
    {
        Schema::table('meal_schedules', function (Blueprint $table) {
            $table->dropUnique('unique_subscription_daily_meal');

            $table->dropConstrainedForeignId('menu_id');
            $table->dropConstrainedForeignId('subscription_id');

            $table->dropColumn(['meal_type', 'day_number']);
        });
    }
};