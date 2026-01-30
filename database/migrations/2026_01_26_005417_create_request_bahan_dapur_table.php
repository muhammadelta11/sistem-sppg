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
        Schema::create('request_bahan_dapur', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sppg_id')->constrained('sppgs')->onDelete('cascade');
            $table->enum('tipe_request', ['bahan_lama', 'bahan_baru']);
            $table->foreignId('stock_bahan_dapur_id')->nullable()->constrained('stock_bahan_dapur')->onDelete('cascade'); // Untuk bahan lama
            $table->foreignId('master_bahan_global_id')->nullable()->constrained('master_bahan_global')->onDelete('cascade'); // Untuk bahan baru
            $table->text('kegunaan')->nullable(); // Untuk bahan baru: kegunaannya buat apa
            $table->decimal('perkiraan_per_porsi', 10, 4)->nullable(); // Untuk bahan baru: perkiraan per porsi
            $table->string('satuan_per_porsi', 20)->nullable(); // Satuan untuk perkiraan per porsi
            $table->text('catatan')->nullable();
            $table->enum('status', ['pending', 'diproses', 'diterima', 'ditolak'])->default('pending');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('processed_by')->nullable()->constrained('users')->onDelete('set null'); // Admin yang proses
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('sppg_id');
            $table->index('tipe_request');
            $table->index('status');
            $table->index('created_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('request_bahan_dapur');
    }
};
