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
        Schema::create('penggunaan_bahan_bahan_global', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penggunaan_bahan_id')->constrained('penggunaan_bahan')->onDelete('cascade');
            $table->foreignId('stock_bahan_dapur_id')->constrained('stock_bahan_dapur')->onDelete('cascade');
            $table->decimal('quantity', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penggunaan_bahan_bahan_global');
    }
};
