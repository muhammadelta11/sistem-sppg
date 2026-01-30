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
        Schema::create('recipe_ingredients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_recipe_id')->constrained('menu_recipes')->onDelete('cascade');
            $table->foreignId('raw_material_id')->constrained('raw_materials')->onDelete('cascade');
            $table->decimal('quantity_per_portion', 10, 2)->default(0)->comment('Takaran per porsi');
            $table->string('unit', 20)->comment('Satuan (gram, kg, liter, buah, dll)');
            $table->text('notes')->nullable()->comment('Catatan bahan');
            $table->integer('order')->default(0)->comment('Urutan bahan');
            $table->timestamps();

            // Indexes
            $table->index('menu_recipe_id');
            $table->index('raw_material_id');
            $table->index(['menu_recipe_id', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipe_ingredients');
    }
};
