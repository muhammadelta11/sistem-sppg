<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('mitra_id')->nullable()->after('supplier_id')->constrained('mitras')->onDelete('set null');
            $table->index('mitra_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['mitra_id']);
            $table->dropIndex(['mitra_id']);
            $table->dropColumn('mitra_id');
        });
    }
};
