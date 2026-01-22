<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHealthConditionsTable extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('health_conditions')) {
            return;
        }
        
        Schema::create('health_conditions', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // DM, HT, Asam Urat, dll
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->json('restricted_foods')->nullable(); // makanan yang harus dihindari
            $table->json('recommended_foods')->nullable(); // makanan yang direkomendasikan
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_conditions');
    }
}
