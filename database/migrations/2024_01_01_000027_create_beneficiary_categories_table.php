<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBeneficiaryCategoriesTable extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('beneficiary_categories')) {
            return;
        }
        
        Schema::create('beneficiary_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // anak, balita, lansia, ibu hamil
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->integer('min_age')->nullable();
            $table->integer('max_age')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beneficiary_categories');
    }
}
