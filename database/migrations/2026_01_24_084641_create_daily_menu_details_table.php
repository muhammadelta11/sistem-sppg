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
            $table->date('menu_date');
            $table->enum('recipient_category', [
                'paud', 'tk', 'mi', 'sd', 'mts', 'smp', 'sma', 'smk', 'ma',
                'lansia', 'ibu_hamil', 'anak_jalanan'
            ]);
            $table->foreignId('main_recipe_id')->constrained('menu_recipes')->onDelete('restrict');
            $table->foreignId('side_recipe_id')->nullable()->constrained('menu_recipes')->onDelete('set null');
            $table->foreignId('fruit_recipe_id')->nullable()->constrained('menu_recipes')->onDelete('set null');
            $table->foreignId('drink_recipe_id')->nullable()->constrained('menu_recipes')->onDelete('set null');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();

            $table->index('sppg_id');
            $table->index('menu_date');
            $table->index('recipient_category');
            $table->unique(['sppg_id', 'menu_date', 'recipient_category'], 'daily_menu_unique');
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
