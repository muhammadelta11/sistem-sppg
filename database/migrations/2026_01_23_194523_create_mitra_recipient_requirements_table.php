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
        Schema::create('mitra_recipient_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mitra_id')->constrained('mitras')->onDelete('cascade');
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
            ]);
            $table->integer('total_count')->default(0)->comment('Jumlah penerima manfaat');
            $table->timestamps();
            $table->softDeletes();

            // Unique constraint: 1 mitra hanya punya 1 data per kategori
            $table->unique(['mitra_id', 'recipient_category']);
            
            // Indexes
            $table->index('mitra_id');
            $table->index('recipient_category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mitra_recipient_requirements');
    }
};
