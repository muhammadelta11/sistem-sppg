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
        // Add sppg_id to core master data tables
        $tables = [
            'institutions',
            'suppliers',
            'raw_materials',
            'menus',
            'menu_items',
            'purchases',
            'purchase_orders',
            'invoices',
            'billings',
            'daily_balances',
            'daily_cooking_records',
            'stock_movements',
            'shopping_lists',
            'notifications',
            'approvals',
            'anomaly_alerts',
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    // Check if column doesn't exist
                    if (!Schema::hasColumn($tableName, 'sppg_id')) {
                        $table->foreignId('sppg_id')->nullable()->after('id')->constrained('sppgs')->onDelete('cascade');
                        $table->index('sppg_id');
                    }
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'institutions',
            'suppliers',
            'raw_materials',
            'menus',
            'menu_items',
            'purchases',
            'purchase_orders',
            'invoices',
            'billings',
            'daily_balances',
            'daily_cooking_records',
            'stock_movements',
            'shopping_lists',
            'notifications',
            'approvals',
            'anomaly_alerts',
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (Schema::hasColumn($tableName, 'sppg_id')) {
                        $table->dropForeign(['sppg_id']);
                        $table->dropIndex(['sppg_id']);
                        $table->dropColumn('sppg_id');
                    }
                });
            }
        }
    }
};
