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
        // Drop unique constraint jika masih ada
        try {
            DB::statement("ALTER TABLE menu_recipe_bahan_masak DROP INDEX menu_recipe_bahan_masak_unique");
        } catch (\Exception $e) {
            // Ignore if already dropped or doesn't exist
        }
        
        // Cek dan drop semua unique constraint yang mungkin ada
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
                // Ignore if already dropped
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak perlu restore unique constraint karena sekarang menggunakan manual input
        // Unique constraint tidak diperlukan lagi
    }
};
