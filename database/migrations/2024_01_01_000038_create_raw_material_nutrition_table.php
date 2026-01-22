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
        Schema::create('raw_material_nutrition', function (Blueprint $table) {
            $table->id();
            $table->foreignId('raw_material_id')->constrained('raw_materials')->onDelete('cascade');
            $table->decimal('calories', 10, 2)->default(0)->comment('Per 100g atau per unit');
            $table->decimal('protein', 10, 2)->default(0)->comment('Gram per 100g atau per unit');
            $table->decimal('carbs', 10, 2)->default(0)->comment('Gram per 100g atau per unit');
            $table->decimal('fat', 10, 2)->default(0)->comment('Gram per 100g atau per unit');
            $table->decimal('fiber', 10, 2)->default(0)->comment('Gram per 100g atau per unit');
            $table->decimal('sodium', 10, 2)->default(0)->comment('Miligram per 100g atau per unit');
            $table->decimal('sugar', 10, 2)->default(0)->comment('Gram per 100g atau per unit');
            $table->string('unit', 50)->default('100g')->comment('Unit untuk nilai gizi (100g, 1kg, 1 piece, dll)');
            $table->text('source')->nullable()->comment('Sumber data gizi');
            $table->timestamps();

            $table->unique('raw_material_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('raw_material_nutrition');
    }
};
