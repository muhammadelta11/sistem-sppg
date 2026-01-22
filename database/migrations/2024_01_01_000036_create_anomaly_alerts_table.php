<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnomalyAlertsTable extends Migration
{
    public function up(): void
    {
        Schema::create('anomaly_alerts', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // price_spike, consumption_anomaly, waste_detected, cost_anomaly
            $table->string('title');
            $table->text('description');
            $table->enum('severity', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->foreignId('raw_material_id')->nullable()->constrained('raw_materials')->onDelete('cascade');
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->onDelete('cascade');
            $table->foreignId('purchase_id')->nullable()->constrained('purchases')->onDelete('cascade');
            $table->json('anomaly_data')->nullable(); // data anomali
            $table->json('comparison_data')->nullable(); // data perbandingan
            $table->enum('status', ['active', 'acknowledged', 'resolved', 'false_positive'])->default('active');
            $table->foreignId('acknowledged_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('acknowledged_at')->nullable();
            $table->text('resolution_notes')->nullable();
            $table->timestamps();
            
            $table->index(['type', 'status', 'severity']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anomaly_alerts');
    }
}
