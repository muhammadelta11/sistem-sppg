<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_item_raw_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_item_id')->constrained('menu_items')->onDelete('cascade');
            $table->foreignId('raw_material_id')->constrained('raw_materials')->onDelete('cascade');
            $table->decimal('quantity_per_portion', 10, 4); // jumlah bahan per porsi
            $table->timestamps();
            
            $table->unique(['menu_item_id', 'raw_material_id'], 'menu_item_rm_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_item_raw_materials');
    }
};
