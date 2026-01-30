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
        Schema::create('daily_menu_raw_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daily_menu_id')->constrained('daily_menus')->onDelete('cascade');
            $table->foreignId('raw_material_id')->constrained('raw_materials')->onDelete('cascade');
            $table->decimal('quantity_per_portion', 10, 2)->default(0)->comment('Jumlah bahan per porsi');
            $table->string('unit', 20)->comment('Satuan (gram, kg, liter, ons, butir, dll)');
            $table->decimal('total_quantity', 12, 2)->default(0)->comment('Total bahan (quantity_per_portion * jumlah_penerima) - calculated');
            $table->timestamps();

            // Indexes
            $table->index('daily_menu_id');
            $table->index('raw_material_id');
            $table->unique(['daily_menu_id', 'raw_material_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_menu_raw_materials');
    }
};
