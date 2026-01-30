<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `ajukan_bahan` MODIFY COLUMN `admin_status` ENUM('pengajuan', 'draft belanja', 'diproses', 'po selesai', 'masuk dapur', 'selesai', 'dibatalkan') NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `ajukan_bahan` MODIFY COLUMN `admin_status` ENUM('pengajuan', 'draft belanja', 'diproses', 'po selesai', 'selesai', 'dibatalkan') NULL");
    }
};
