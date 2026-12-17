<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('food_preferences', function (Blueprint $table) {
            $table->string('food_goal')->nullable()->after('spice_level');
        });
    }

    public function down(): void
    {
        Schema::table('food_preferences', function (Blueprint $table) {
            $table->dropColumn('food_goal');
        });
    }
};