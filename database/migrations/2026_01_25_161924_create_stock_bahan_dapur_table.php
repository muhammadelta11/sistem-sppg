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
        Schema::create('stock_bahan_dapur', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sppg_id')->constrained('sppgs')->onDelete('cascade');
            $table->foreignId('master_bahan_global_id')->constrained('master_bahan_global')->onDelete('cascade');
            $table->decimal('quantity', 10, 2)->default(0); // Jumlah stock saat ini
            $table->enum('status', ['ada', 'hampir_habis', 'habis'])->default('ada');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('sppg_id');
            $table->index('master_bahan_global_id');
            $table->index('status');
            $table->unique(['sppg_id', 'master_bahan_global_id'], 'unique_stock_per_bahan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_bahan_dapur');
    }
};
