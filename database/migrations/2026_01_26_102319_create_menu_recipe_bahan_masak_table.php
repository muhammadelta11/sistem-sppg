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
        Schema::create('menu_recipe_bahan_masak', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_recipe_id')->constrained('menu_recipes')->onDelete('cascade');
            $table->foreignId('master_bahan_global_id')->constrained('master_bahan_global')->onDelete('cascade');
            $table->decimal('quantity_per_portion', 10, 4)->default(0); // jumlah bahan masak per porsi
            $table->text('notes')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
            
            $table->unique(['menu_recipe_id', 'master_bahan_global_id'], 'menu_recipe_bahan_masak_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_recipe_bahan_masak');
    }
};
