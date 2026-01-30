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
        Schema::create('menu_recipes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sppg_id')->constrained('sppgs')->onDelete('cascade');
            $table->enum('category', ['main', 'side', 'fruit', 'drink'])->comment('Kategori menu: main=menu utama, side=sayur/pelengkap, fruit=buah, drink=minuman');
            $table->string('recipe_name')->comment('Nama resep menu');
            $table->text('description')->nullable()->comment('Deskripsi resep');
            $table->text('cooking_instructions')->nullable()->comment('Cara memasak');
            $table->text('notes')->nullable()->comment('Catatan tambahan');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('sppg_id');
            $table->index('category');
            $table->index(['sppg_id', 'category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_recipes');
    }
};
