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
        Schema::create('pembelanjaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sppg_id')->constrained('sppgs')->onDelete('cascade');
            $table->foreignId('ajukan_bahan_id')->constrained('ajukan_bahan')->onDelete('cascade');
            $table->date('menu_date'); // Tanggal menu dari pengajuan
            $table->json('bahan_pokok_selected')->nullable(); // Bahan pokok yang dipilih
            $table->json('bahan_masak_selected')->nullable(); // Bahan masak yang dipilih
            $table->enum('status', ['draft', 'diproses', 'selesai', 'dibatalkan'])->default('draft');
            $table->text('catatan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null'); // Admin SPPG
            $table->foreignId('processed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('sppg_id');
            $table->index('ajukan_bahan_id');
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
        Schema::dropIfExists('pembelanjaan');
    }
};
