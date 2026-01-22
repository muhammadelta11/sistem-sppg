<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBeneficiariesTable extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('beneficiaries')) {
            return;
        }
        
        Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique()->nullable();
            $table->foreignId('beneficiary_category_id')->constrained('beneficiary_categories')->onDelete('restrict');
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->foreignId('institution_id')->nullable()->constrained('institutions')->onDelete('set null');
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['beneficiary_category_id', 'is_active']);
        });
        
        // Pivot table untuk health conditions
        if (!Schema::hasTable('beneficiary_health_conditions')) {
            Schema::create('beneficiary_health_conditions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('beneficiary_id')->constrained('beneficiaries')->onDelete('cascade');
            $table->foreignId('health_condition_id')->constrained('health_conditions')->onDelete('cascade');
            $table->text('notes')->nullable();
            $table->date('diagnosed_date')->nullable();
            $table->timestamps();
            
            $table->unique(['beneficiary_id', 'health_condition_id'], 'beneficiary_health_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('beneficiary_health_conditions');
        Schema::dropIfExists('beneficiaries');
    }
}
