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
        Schema::table('recipe_ingredients', function (Blueprint $table) {
            $table->string('ingredient_name')->after('menu_recipe_id');
        });

        // Remove raw_material_id dependency
        Schema::table('recipe_ingredients', function (Blueprint $table) {
            $table->dropForeign(['raw_material_id']);
            $table->dropColumn('raw_material_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('recipe_ingredients', function (Blueprint $table) {
            $table->foreignId('raw_material_id')->constrained('raw_materials')->onDelete('cascade');
        });

        Schema::table('recipe_ingredients', function (Blueprint $table) {
            $table->dropColumn('ingredient_name');
        });
    }
};
