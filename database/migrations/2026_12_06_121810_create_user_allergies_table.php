<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_allergies', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('allergen');
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(['user_id', 'allergen']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_allergies');
    }
};