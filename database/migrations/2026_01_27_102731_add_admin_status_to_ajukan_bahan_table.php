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
        Schema::table('ajukan_bahan', function (Blueprint $table) {
            // Tambahkan kolom admin_status untuk status Admin SPPG
            $table->enum('admin_status', ['pengajuan', 'draft belanja', 'diproses', 'selesai', 'dibatalkan'])->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ajukan_bahan', function (Blueprint $table) {
            $table->dropColumn('admin_status');
        });
    }
};
