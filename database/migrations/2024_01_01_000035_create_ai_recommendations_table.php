<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAiRecommendationsTable extends Migration
{
    public function up(): void
    {
        Schema::create('ai_recommendations', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // purchase_quantity, menu_optimization, cost_optimization, supplier_selection
            $table->foreignId('raw_material_id')->nullable()->constrained('raw_materials')->onDelete('cascade');
            $table->foreignId('menu_id')->nullable()->constrained('menus')->onDelete('cascade');
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->onDelete('cascade');
            $table->text('recommendation');
            $table->json('recommendation_data')->nullable(); // data detail rekomendasi
            $table->decimal('expected_benefit', 15, 2)->nullable(); // manfaat yang diharapkan (rupiah, persentase, dll)
            $table->decimal('confidence_score', 5, 2)->default(0); // 0-100
            $table->enum('status', ['pending', 'accepted', 'rejected', 'implemented'])->default('pending');
            $table->foreignId('accepted_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('accepted_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
            
            $table->index(['type', 'status']);
            $table->index(['raw_material_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_recommendations');
    }
}
