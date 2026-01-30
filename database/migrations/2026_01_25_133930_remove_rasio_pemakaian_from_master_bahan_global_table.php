<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('master_bahan_global', function (Blueprint $table) {
            $table->dropColumn('rasio_pemakaian');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_bahan_global', function (Blueprint $table) {
            $table->decimal('rasio_pemakaian', 10, 4)->nullable();
        });
    }
};
