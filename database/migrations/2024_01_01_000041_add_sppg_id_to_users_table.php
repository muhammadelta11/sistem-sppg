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
            $table->foreignId('sppg_id')->nullable()->after('role_id')->constrained('sppgs')->onDelete('cascade');
            $table->boolean('is_super_admin')->default(false)->after('sppg_id');
            
            // Indexes
            $table->index('sppg_id');
            $table->index('is_super_admin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['sppg_id']);
            $table->dropIndex(['sppg_id']);
            $table->dropIndex(['is_super_admin']);
            $table->dropColumn(['sppg_id', 'is_super_admin']);
        });
    }
};
