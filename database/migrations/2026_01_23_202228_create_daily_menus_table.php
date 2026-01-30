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
        Schema::create('daily_menus', function (Blueprint $table) {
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
            $table->string('menu_name')->comment('Nama menu');
            $table->text('notes')->nullable()->comment('Catatan menu');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('sppg_id');
            $table->index('menu_date');
            $table->index('recipient_category');
            $table->index(['sppg_id', 'menu_date', 'recipient_category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_menus');
    }
};
