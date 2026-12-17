<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meal_plan_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('meal_plan_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('menu_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Snapshot menu agar riwayat tetap tersimpan.
            $table->string('menu_name');
            $table->text('menu_description')->nullable();

            $table->string('category');
            $table->unsignedTinyInteger('day_number');

            $table->date('scheduled_date');

            $table->decimal('base_price', 12, 2);

            $table->timestamps();

            $table->unique(
                ['meal_plan_id', 'day_number', 'category'],
                'unique_meal_plan_day_category'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meal_plan_items');
    }
};