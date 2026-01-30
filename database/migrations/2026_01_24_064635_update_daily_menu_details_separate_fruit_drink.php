<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update daily_menu_details table
        if (Schema::hasTable('daily_menu_details')) {
            Schema::table('daily_menu_details', function (Blueprint $table) {
                // Add new columns
                $table->string('fruit')->nullable()->after('side_dish')->comment('Buah (contoh: Pisang, Apel)');
                $table->string('drink')->nullable()->after('fruit')->comment('Minuman (contoh: Es Jeruk, Susu)');
            });

            // Migrate existing data from fruit_drink to fruit (if any)
            // Note: This is a simple migration, you might want to handle this more carefully
            DB::statement("UPDATE daily_menu_details SET fruit = fruit_drink WHERE fruit_drink IS NOT NULL");

            // Drop old column
            Schema::table('daily_menu_details', function (Blueprint $table) {
                $table->dropColumn('fruit_drink');
            });
        }

        // Update menu_food_items table - change enum to include fruit and drink separately
        if (Schema::hasTable('menu_food_items')) {
            // First, update existing fruit_drink to fruit (or handle manually)
            DB::statement("UPDATE menu_food_items SET menu_type = 'fruit' WHERE menu_type = 'fruit_drink'");

            // Then alter the enum
            DB::statement("ALTER TABLE menu_food_items MODIFY COLUMN menu_type ENUM('main', 'side', 'fruit', 'drink') NOT NULL COMMENT 'Jenis menu: main=menu utama, side=sayur/pelengkap, fruit=buah, drink=minuman'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert menu_food_items
        if (Schema::hasTable('menu_food_items')) {
            DB::statement("UPDATE menu_food_items SET menu_type = 'fruit_drink' WHERE menu_type IN ('fruit', 'drink')");
            DB::statement("ALTER TABLE menu_food_items MODIFY COLUMN menu_type ENUM('main', 'side', 'fruit_drink') NOT NULL COMMENT 'Jenis menu: main=menu utama, side=sayur/pelengkap, fruit_drink=buah/minuman'");
        }

        // Revert daily_menu_details
        if (Schema::hasTable('daily_menu_details')) {
            Schema::table('daily_menu_details', function (Blueprint $table) {
                $table->string('fruit_drink')->nullable()->after('side_dish')->comment('Buah/minuman (contoh: Pisang, Es Jeruk)');
            });

            // Migrate data back (combine fruit and drink)
            DB::statement("UPDATE daily_menu_details SET fruit_drink = CONCAT_WS(', ', fruit, drink) WHERE fruit IS NOT NULL OR drink IS NOT NULL");

            Schema::table('daily_menu_details', function (Blueprint $table) {
                $table->dropColumn(['fruit', 'drink']);
            });
        }
    }
};
