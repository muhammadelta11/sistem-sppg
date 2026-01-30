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
        Schema::create('daily_menu_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sppg_id')->constrained('sppgs')->onDelete('cascade');
            $table->date('menu_date')->comment('Tanggal menu');
            $table->enum('recipient_category', [
                'paud',
                'tk',
                'mi',
                'sd',
                'mts',
                'smp',
                'sma',
                'smk',
                'ma',
                'lansia',
                'ibu_hamil',
                'anak_jalanan'
            ])->comment('Kategori penerima manfaat');
            $table->string('main_menu')->comment('Menu utama (contoh: Nasi Goreng)');
            $table->string('side_dish')->nullable()->comment('Sayur/pelengkap (contoh: Sayur Asem)');
            $table->string('fruit_drink')->nullable()->comment('Buah/minuman (contoh: Pisang, Es Jeruk)');
            $table->text('notes')->nullable()->comment('Catatan tambahan');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('sppg_id');
            $table->index('menu_date');
            $table->index('recipient_category');
            $table->index(['sppg_id', 'menu_date', 'recipient_category']);
            
            // Unique: 1 menu detail per kategori per tanggal per SPPG
            $table->unique(['sppg_id', 'menu_date', 'recipient_category'], 'unique_menu_per_category_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_menu_details');
    }
};
