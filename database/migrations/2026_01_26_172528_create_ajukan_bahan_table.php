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
        Schema::create('ajukan_bahan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sppg_id')->constrained('sppgs')->onDelete('cascade');
            $table->date('menu_date'); // Tanggal menu yang diajukan
            $table->integer('total_porsi')->default(0);
            $table->json('recipients')->nullable(); // Data penerima per kategori
            $table->json('bahan_pokok')->nullable(); // List bahan pokok
            $table->json('bahan_masak')->nullable(); // List bahan masak
            $table->text('catatan')->nullable();
            $table->enum('status', ['pending', 'diproses', 'diterima', 'ditolak'])->default('pending');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null'); // Ahli Gizi
            $table->foreignId('processed_by')->nullable()->constrained('users')->onDelete('set null'); // Admin SPPG
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('sppg_id');
            $table->index('menu_date');
            $table->index('status');
            $table->index('created_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ajukan_bahan');
    }
};
