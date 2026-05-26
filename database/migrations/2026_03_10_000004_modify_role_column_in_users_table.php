<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Modify 'role' column to are strings to accommodate 'merchant' seamlessly
            $table->string('role', 50)->default('customer')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Restoring enum type isn't globally safe across connection engines but we can do a fallback
            $table->string('role', 50)->default('customer')->change();
        });
    }
};
