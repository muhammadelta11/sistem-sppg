<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bahan_masuk_dapur')) {
            return;
        }
        Schema::create('bahan_masuk_dapur', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sppg_id')->constrained('sppgs')->cascadeOnDelete();
            $table->foreignId('pembelanjaan_id')->nullable()->constrained('pembelanjaan')->nullOnDelete();
            $table->foreignId('ajukan_bahan_id')->nullable()->constrained('ajukan_bahan')->nullOnDelete();
            $table->date('menu_date');
            $table->string('admin_status', 32)->default('po selesai'); // dari admin: po selesai
            $table->string('dapur_status', 32)->default('bahan masuk'); // bahan masuk | dikonfirmasi
            $table->integer('total_porsi')->default(0);
            $table->json('recipients')->nullable(); // snapshot: penerima & menu
            $table->json('bahan_pokok_selected')->nullable();
            $table->json('bahan_masak_selected')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['sppg_id', 'menu_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bahan_masuk_dapur');
    }
};
