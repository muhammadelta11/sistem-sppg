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
        // Hapus foreign key dulu jika ada unique constraint yang digunakan
        $foreignKeys = DB::select("
            SELECT CONSTRAINT_NAME 
            FROM information_schema.KEY_COLUMN_USAGE 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = 'menu_recipe_bahan_masak' 
            AND REFERENCED_TABLE_NAME = 'menu_recipes'
        ");
        
        foreach ($foreignKeys as $fk) {
            try {
                DB::statement("ALTER TABLE menu_recipe_bahan_masak DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`");
            } catch (\Exception $e) {
                // Continue if error
            }
        }
        
        // Hapus unique constraint
        $uniqueIndexes = DB::select("
            SELECT INDEX_NAME 
            FROM information_schema.STATISTICS 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = 'menu_recipe_bahan_masak' 
            AND NON_UNIQUE = 0
            AND INDEX_NAME != 'PRIMARY'
        ");
        
        foreach ($uniqueIndexes as $index) {
            try {
                DB::statement("ALTER TABLE menu_recipe_bahan_masak DROP INDEX `{$index->INDEX_NAME}`");
            } catch (\Exception $e) {
                // Continue if error
            }
        }
        
        // Re-create foreign key tanpa unique constraint
        Schema::table('menu_recipe_bahan_masak', function (Blueprint $table) {
            if (!Schema::hasColumn('menu_recipe_bahan_masak', 'menu_recipe_id')) {
                return;
            }
            
            // Pastikan ada index untuk foreign key (non-unique)
            $indexes = DB::select("
                SELECT INDEX_NAME 
                FROM information_schema.STATISTICS 
                WHERE TABLE_SCHEMA = DATABASE() 
                AND TABLE_NAME = 'menu_recipe_bahan_masak' 
                AND COLUMN_NAME = 'menu_recipe_id'
                AND INDEX_NAME != 'PRIMARY'
            ");
            
            if (empty($indexes)) {
                $table->index('menu_recipe_id');
            }
        });
        
        // Re-create foreign key constraint
        try {
            DB::statement("
                ALTER TABLE menu_recipe_bahan_masak 
                ADD CONSTRAINT menu_recipe_bahan_masak_menu_recipe_id_foreign 
                FOREIGN KEY (menu_recipe_id) 
                REFERENCES menu_recipes(id) 
                ON DELETE CASCADE
            ");
        } catch (\Exception $e) {
            // Foreign key mungkin sudah ada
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
