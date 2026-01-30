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
            $table->decimal('batas_hampir_habis', 10, 2)->nullable()->after('satuan');
            $table->decimal('batas_habis', 10, 2)->nullable()->after('batas_hampir_habis');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_bahan_global', function (Blueprint $table) {
            $table->dropColumn(['batas_hampir_habis', 'batas_habis']);
        });
    }
};
