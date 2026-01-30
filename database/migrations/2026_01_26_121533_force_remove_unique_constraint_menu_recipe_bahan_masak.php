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
        // Cek semua constraint dan index yang ada
        $constraints = DB::select("
            SELECT CONSTRAINT_NAME, CONSTRAINT_TYPE
            FROM information_schema.TABLE_CONSTRAINTS
            WHERE TABLE_SCHEMA = DATABASE()
            AND TABLE_NAME = 'menu_recipe_bahan_masak'
            AND CONSTRAINT_NAME LIKE '%unique%'
        ");
        
        foreach ($constraints as $constraint) {
            try {
                if ($constraint->CONSTRAINT_TYPE === 'UNIQUE') {
                    DB::statement("ALTER TABLE menu_recipe_bahan_masak DROP INDEX `{$constraint->CONSTRAINT_NAME}`");
                }
            } catch (\Exception $e) {
                // Continue if error
            }
        }
        
        // Cek semua index yang unique
        $indexes = DB::select("
            SELECT INDEX_NAME 
            FROM information_schema.STATISTICS 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = 'menu_recipe_bahan_masak' 
            AND NON_UNIQUE = 0
            AND INDEX_NAME != 'PRIMARY'
        ");
        
        foreach ($indexes as $index) {
            try {
                DB::statement("ALTER TABLE menu_recipe_bahan_masak DROP INDEX `{$index->INDEX_NAME}`");
            } catch (\Exception $e) {
                // Continue if error
            }
        }
        
        // Force drop dengan nama yang mungkin berbeda
        $possibleNames = [
            'menu_recipe_bahan_masak_unique',
            'menu_recipe_bahan_masak_menu_recipe_id_master_bahan_global_id_unique',
            'menu_recipe_bahan_masak_menu_recipe_id_ingredient_name_unique'
        ];
        
        foreach ($possibleNames as $name) {
            try {
                DB::statement("ALTER TABLE menu_recipe_bahan_masak DROP INDEX `{$name}`");
            } catch (\Exception $e) {
                // Continue if error
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak perlu restore unique constraint
    }
};
