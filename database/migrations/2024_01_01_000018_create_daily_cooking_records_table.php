<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_cooking_records', function (Blueprint $table) {
            $table->id();
            $table->date('cooking_date');
            $table->foreignId('menu_item_id')->constrained('menu_items')->onDelete('cascade');
            $table->integer('planned_portions'); // porsi yang direncanakan
            $table->integer('actual_portions')->nullable(); // porsi yang benar-benar dibuat
            $table->integer('remaining_portions')->default(0); // sisa porsi
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_cooking_records');
    }
};
