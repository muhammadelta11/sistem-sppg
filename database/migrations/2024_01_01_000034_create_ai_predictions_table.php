<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAiPredictionsTable extends Migration
{
    public function up(): void
    {
        Schema::create('ai_predictions', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // stock_depletion, consumption, cost, dll
            $table->foreignId('raw_material_id')->nullable()->constrained('raw_materials')->onDelete('cascade');
            $table->date('prediction_date');
            $table->decimal('predicted_value', 15, 2);
            $table->string('predicted_unit')->nullable();
            $table->decimal('confidence_score', 5, 2)->default(0); // 0-100
            $table->json('input_data')->nullable(); // data yang digunakan untuk prediksi
            $table->json('model_parameters')->nullable();
            $table->enum('status', ['pending', 'active', 'expired', 'validated'])->default('active');
            $table->foreignId('validated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('validated_at')->nullable();
            $table->text('validation_notes')->nullable();
            $table->timestamps();
            
            $table->index(['type', 'prediction_date', 'status']);
            $table->index(['raw_material_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_predictions');
    }
}
