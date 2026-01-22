<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNutritionStandardsTable extends Migration
{
    public function up(): void
    {
        Schema::create('nutrition_standards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('beneficiary_category_id')->constrained('beneficiary_categories')->onDelete('cascade');
            $table->string('meal_type'); // sarapan, makan siang, makan malam, snack
            $table->decimal('calories_min', 10, 2)->nullable();
            $table->decimal('calories_max', 10, 2)->nullable();
            $table->decimal('protein_min', 10, 2)->nullable(); // gram
            $table->decimal('protein_max', 10, 2)->nullable();
            $table->decimal('carbs_min', 10, 2)->nullable(); // gram
            $table->decimal('carbs_max', 10, 2)->nullable();
            $table->decimal('fat_min', 10, 2)->nullable(); // gram
            $table->decimal('fat_max', 10, 2)->nullable();
            $table->decimal('fiber_min', 10, 2)->nullable(); // gram
            $table->decimal('fiber_max', 10, 2)->nullable();
            $table->decimal('sodium_max', 10, 2)->nullable(); // mg
            $table->decimal('sugar_max', 10, 2)->nullable(); // gram
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            $table->unique(['beneficiary_category_id', 'meal_type'], 'nutrition_std_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nutrition_standards');
    }
}
