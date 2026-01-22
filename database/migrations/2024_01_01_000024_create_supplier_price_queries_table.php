<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier_price_queries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->foreignId('supplier_contact_id')->nullable()->constrained('supplier_contacts')->onDelete('set null');
            $table->foreignId('raw_material_id')->nullable()->constrained('raw_materials')->onDelete('set null');
            $table->enum('status', ['pending', 'contacted', 'responded', 'failed'])->default('pending');
            $table->decimal('quoted_price', 12, 2)->nullable();
            $table->decimal('quoted_stock', 10, 2)->nullable();
            $table->text('response_notes')->nullable();
            $table->timestamp('contacted_at')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->text('recommendation')->nullable(); // rekomendasi sistem
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_price_queries');
    }
};
