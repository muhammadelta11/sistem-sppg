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
        if (Schema::hasTable('daily_menu_details')) {
            Schema::table('daily_menu_details', function (Blueprint $table) {
                $table->foreignId('main_recipe_id')->nullable()->after('recipient_category')
                    ->constrained('menu_recipes')->onDelete('set null');
                $table->foreignId('side_recipe_id')->nullable()->after('main_recipe_id')
                    ->constrained('menu_recipes')->onDelete('set null');
                $table->foreignId('fruit_recipe_id')->nullable()->after('side_recipe_id')
                    ->constrained('menu_recipes')->onDelete('set null');
                $table->foreignId('drink_recipe_id')->nullable()->after('fruit_recipe_id')
                    ->constrained('menu_recipes')->onDelete('set null');

                $table->index(['main_recipe_id', 'side_recipe_id', 'fruit_recipe_id', 'drink_recipe_id'], 'daily_menu_recipe_refs');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('daily_menu_details')) {
            Schema::table('daily_menu_details', function (Blueprint $table) {
                $table->dropIndex('daily_menu_recipe_refs');
                $table->dropConstrainedForeignId('main_recipe_id');
                $table->dropConstrainedForeignId('side_recipe_id');
                $table->dropConstrainedForeignId('fruit_recipe_id');
                $table->dropConstrainedForeignId('drink_recipe_id');
            });
        }
    }
};
