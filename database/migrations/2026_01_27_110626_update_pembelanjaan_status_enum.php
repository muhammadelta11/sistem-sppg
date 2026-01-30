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
        // Step 1: Modify ENUM to include 'pending' and 'draft belanja', keep 'draft' temporarily
        DB::statement("ALTER TABLE `pembelanjaan` MODIFY COLUMN `status` ENUM('pending', 'draft', 'draft belanja', 'diproses', 'selesai', 'dibatalkan') DEFAULT 'pending'");
        
        // Step 2: Update data yang status nya 'draft' menjadi 'draft belanja'
        DB::table('pembelanjaan')
            ->where('status', 'draft')
            ->update(['status' => 'draft belanja']);
        
        // Step 3: Remove 'draft' from ENUM (only keep the new values)
        DB::statement("ALTER TABLE `pembelanjaan` MODIFY COLUMN `status` ENUM('pending', 'draft belanja', 'diproses', 'selesai', 'dibatalkan') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original ENUM
        DB::table('pembelanjaan')
            ->where('status', 'draft belanja')
            ->update(['status' => 'draft']);

        DB::statement("ALTER TABLE `pembelanjaan` MODIFY COLUMN `status` ENUM('draft', 'diproses', 'selesai', 'dibatalkan') DEFAULT 'draft'");
    }
};
