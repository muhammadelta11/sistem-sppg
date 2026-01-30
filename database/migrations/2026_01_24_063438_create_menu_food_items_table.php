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
        Schema::create('menu_food_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daily_menu_detail_id')->constrained('daily_menu_details')->onDelete('cascade');
            $table->foreignId('raw_material_id')->constrained('raw_materials')->onDelete('cascade');
            $table->enum('menu_type', ['main', 'side', 'fruit_drink'])->comment('Jenis menu: main=menu utama, side=sayur/pelengkap, fruit_drink=buah/minuman');
            $table->decimal('quantity_per_portion', 10, 2)->default(0)->comment('Takaran per porsi');
            $table->string('unit', 20)->comment('Satuan (gram, kg, liter, buah, dll)');
            $table->decimal('total_quantity', 12, 2)->default(0)->comment('Total bahan (quantity_per_portion × jumlah_penerima) - calculated');
            $table->timestamps();

            // Indexes
            $table->index('daily_menu_detail_id');
            $table->index('raw_material_id');
            $table->index('menu_type');
            $table->unique(['daily_menu_detail_id', 'raw_material_id', 'menu_type'], 'unique_menu_food_item');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_food_items');
    }
};
