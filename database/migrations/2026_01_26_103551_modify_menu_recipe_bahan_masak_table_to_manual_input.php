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
        // Cek dan drop foreign key jika ada dengan raw SQL
        $foreignKeys = DB::select("
            SELECT CONSTRAINT_NAME 
            FROM information_schema.KEY_COLUMN_USAGE 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = 'menu_recipe_bahan_masak' 
            AND REFERENCED_TABLE_NAME = 'master_bahan_global'
        ");
        
        foreach ($foreignKeys as $fk) {
            try {
                DB::statement("ALTER TABLE menu_recipe_bahan_masak DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`");
            } catch (\Exception $e) {
                // Ignore if already dropped
            }
        }
        
        // Drop unique constraint dengan raw SQL
        try {
            DB::statement("ALTER TABLE menu_recipe_bahan_masak DROP INDEX menu_recipe_bahan_masak_unique");
        } catch (\Exception $e) {
            // Ignore if already dropped
        }
        
        Schema::table('menu_recipe_bahan_masak', function (Blueprint $table) {
            // Drop kolom master_bahan_global_id jika ada
            if (Schema::hasColumn('menu_recipe_bahan_masak', 'master_bahan_global_id')) {
                $table->dropColumn('master_bahan_global_id');
            }
            
            // Tambah kolom baru untuk manual input jika belum ada
            if (!Schema::hasColumn('menu_recipe_bahan_masak', 'ingredient_name')) {
                $table->string('ingredient_name')->after('menu_recipe_id');
            }
            if (!Schema::hasColumn('menu_recipe_bahan_masak', 'unit')) {
                $table->string('unit')->after('quantity_per_portion');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menu_recipe_bahan_masak', function (Blueprint $table) {
            // Kembalikan struktur lama
            $table->foreignId('master_bahan_global_id')->after('menu_recipe_id');
            $table->foreign('master_bahan_global_id')->references('id')->on('master_bahan_global')->onDelete('cascade');
            $table->unique(['menu_recipe_id', 'master_bahan_global_id'], 'menu_recipe_bahan_masak_unique');
            
            $table->dropColumn(['ingredient_name', 'unit']);
        });
    }
};
