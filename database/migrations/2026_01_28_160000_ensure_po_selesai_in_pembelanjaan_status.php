<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ensure pembelanjaan.status ENUM includes 'po selesai' (for Proses Semua).
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE `pembelanjaan` MODIFY COLUMN `status` ENUM('pending', 'draft belanja', 'diproses', 'po selesai', 'selesai', 'dibatalkan') DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `pembelanjaan` MODIFY COLUMN `status` ENUM('pending', 'draft belanja', 'diproses', 'selesai', 'dibatalkan') DEFAULT 'pending'");
    }
};
