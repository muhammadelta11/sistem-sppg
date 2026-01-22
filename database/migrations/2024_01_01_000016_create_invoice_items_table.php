<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->foreignId('raw_material_id')->constrained('raw_materials')->onDelete('cascade');
            $table->decimal('quantity', 10, 2);
            $table->string('unit');
            $table->decimal('unit_price', 12, 2);
            $table->decimal('total_price', 12, 2);
            $table->decimal('previous_price', 12, 2)->nullable(); // harga pembelian sebelumnya
            $table->decimal('price_difference', 12, 2)->nullable(); // selisih harga
            $table->decimal('previous_usage', 10, 2)->nullable(); // pemakaian periode sebelumnya
            $table->decimal('usage_difference', 10, 2)->nullable(); // selisih pemakaian
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};
