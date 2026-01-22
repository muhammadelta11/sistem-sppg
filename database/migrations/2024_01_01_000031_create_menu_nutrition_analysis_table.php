<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMenuNutritionAnalysisTable extends Migration
{
    public function up(): void
    {
        Schema::create('menu_nutrition_analysis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_item_id')->constrained('menu_items')->onDelete('cascade');
            $table->foreignId('beneficiary_category_id')->nullable()->constrained('beneficiary_categories')->onDelete('set null');
            $table->decimal('total_calories', 10, 2)->default(0);
            $table->decimal('total_protein', 10, 2)->default(0); // gram
            $table->decimal('total_carbs', 10, 2)->default(0); // gram
            $table->decimal('total_fat', 10, 2)->default(0); // gram
            $table->decimal('total_fiber', 10, 2)->default(0); // gram
            $table->decimal('total_sodium', 10, 2)->default(0); // mg
            $table->decimal('total_sugar', 10, 2)->default(0); // gram
            $table->enum('compliance_status', ['compliant', 'warning', 'non_compliant'])->default('compliant');
            $table->json('compliance_details')->nullable(); // detail per nutrisi
            $table->json('contraindications')->nullable(); // kontraindikasi yang ditemukan
            $table->foreignId('validated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('validated_at')->nullable();
            $table->text('validation_notes')->nullable();
            $table->timestamps();
            
            $table->index(['menu_item_id', 'beneficiary_category_id'], 'menu_nutrition_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_nutrition_analysis');
    }
}
