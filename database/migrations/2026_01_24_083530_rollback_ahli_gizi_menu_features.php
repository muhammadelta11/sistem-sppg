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
        // Drop tables created for Ahli Gizi menu features
        Schema::dropIfExists('menu_food_items');
        Schema::dropIfExists('daily_menu_details');
        Schema::dropIfExists('recipe_ingredients');
        Schema::dropIfExists('menu_recipes');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No down migration; these features were rolled back intentionally.
    }
};
