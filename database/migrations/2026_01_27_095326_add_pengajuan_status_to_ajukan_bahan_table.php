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
        // Modify ENUM to include 'pengajuan'
        DB::statement("ALTER TABLE `ajukan_bahan` MODIFY COLUMN `status` ENUM('pengajuan', 'pending', 'diproses', 'diterima', 'ditolak') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original ENUM (without 'pengajuan')
        DB::statement("ALTER TABLE `ajukan_bahan` MODIFY COLUMN `status` ENUM('pending', 'diproses', 'diterima', 'ditolak') DEFAULT 'pending'");
    }
};
