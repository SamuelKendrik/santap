<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('name_changed_at')->nullable();
            $table->timestamp('phone_changed_at')->nullable();
            $table->timestamp('address_changed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'name_changed_at',
                'phone_changed_at',
                'address_changed_at',
            ]);
        });
    }
};