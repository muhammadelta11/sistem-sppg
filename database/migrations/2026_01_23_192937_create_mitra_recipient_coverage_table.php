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
        Schema::create('mitra_recipient_coverage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mitra_id')->constrained('mitras')->onDelete('cascade');
            $table->enum('recipient_type', [
                'paud',
                'tk',
                'sd',
                'smp',
                'sma',
                'smk',
                'pesantren',
                'lansia',
                'ibu_hamil',
                'anak_jalanan'
            ]);
            $table->integer('total_people')->default(0)->comment('Jumlah total orang');
            $table->integer('meals_per_day')->default(1)->comment('Jumlah makan per hari');
            $table->date('start_date')->comment('Periode mulai');
            $table->date('end_date')->nullable()->comment('Periode selesai (null = tidak terbatas)');
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('mitra_id');
            $table->index('recipient_type');
            $table->index('is_active');
            $table->index(['start_date', 'end_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mitra_recipient_coverage');
    }
};
