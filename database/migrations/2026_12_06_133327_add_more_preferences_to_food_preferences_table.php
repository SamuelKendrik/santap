
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('food_preferences', function (Blueprint $table) {
            $table->json('preferred_cuisines')->nullable();
            $table->json('dietary_restrictions')->nullable();
            $table->string('spice_level')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('food_preferences', function (Blueprint $table) {
            $table->dropColumn([
                'preferred_cuisines',
                'dietary_restrictions',
                'spice_level',
            ]);
        });
    }
};