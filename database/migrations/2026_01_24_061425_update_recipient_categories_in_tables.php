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
        // Update mitra_recipient_requirements table
        if (Schema::hasTable('mitra_recipient_requirements')) {
            // Delete or update old data with invalid categories
            DB::table('mitra_recipient_requirements')
                ->where('recipient_category', 'pesantren')
                ->delete();
            
            // MySQL doesn't support direct enum modification, so we need to alter the column
            DB::statement("ALTER TABLE mitra_recipient_requirements MODIFY COLUMN recipient_category ENUM('paud', 'tk', 'mi', 'sd', 'mts', 'smp', 'sma', 'smk', 'ma', 'lansia', 'ibu_hamil', 'anak_jalanan') NOT NULL");
        }

        // Update daily_menus table
        if (Schema::hasTable('daily_menus')) {
            // Delete or update old data with invalid categories
            DB::table('daily_menus')
                ->where('recipient_category', 'pesantren')
                ->delete();
            
            DB::statement("ALTER TABLE daily_menus MODIFY COLUMN recipient_category ENUM('paud', 'tk', 'mi', 'sd', 'mts', 'smp', 'sma', 'smk', 'ma', 'lansia', 'ibu_hamil', 'anak_jalanan') NOT NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to old categories
        if (Schema::hasTable('mitra_recipient_requirements')) {
            DB::statement("ALTER TABLE mitra_recipient_requirements MODIFY COLUMN recipient_category ENUM('paud', 'sd', 'smp', 'sma', 'smk', 'ma', 'pesantren', 'lansia', 'ibu_hamil', 'anak_jalanan') NOT NULL");
        }

        if (Schema::hasTable('daily_menus')) {
            DB::statement("ALTER TABLE daily_menus MODIFY COLUMN recipient_category ENUM('paud', 'sd', 'smp', 'sma', 'smk', 'ma', 'pesantren', 'lansia', 'ibu_hamil', 'anak_jalanan') NOT NULL");
        }
    }
};
