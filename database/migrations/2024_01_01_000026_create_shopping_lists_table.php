<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shopping_lists', function (Blueprint $table) {
            $table->id();
            $table->date('shopping_date'); // tanggal target belanja
            $table->foreignId('raw_material_id')->constrained('raw_materials')->onDelete('cascade');
            $table->decimal('required_quantity', 10, 2);
            $table->string('unit');
            $table->enum('status', ['pending', 'purchased', 'cancelled'])->default('pending');
            $table->foreignId('purchase_id')->nullable()->constrained('purchases')->onDelete('set null');
            $table->date('purchased_date')->nullable();
            $table->integer('days_ahead')->default(0); // H-1, H-7, dll
            $table->timestamps();
            
            $table->index(['shopping_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shopping_lists');
    }
};
