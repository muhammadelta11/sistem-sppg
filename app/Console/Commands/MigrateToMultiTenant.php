<?php

namespace App\Console\Commands;

use App\Models\Sppg;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MigrateToMultiTenant extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sppg:migrate-to-multi-tenant 
                            {--dry-run : Run without making changes}
                            {--sppg-id= : Specific SPPG ID to migrate to}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate existing data to multi-tenant structure';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');
        $sppgId = $this->option('sppg-id');

        // Get default SPPG
        if ($sppgId) {
            $defaultSppg = Sppg::find($sppgId);
            if (!$defaultSppg) {
                $this->error("❌ SPPG with ID {$sppgId} not found!");
                return 1;
            }
        } else {
            $defaultSppg = Sppg::where('code', 'DEFAULT')->first();
            if (!$defaultSppg) {
                $this->error('❌ Default SPPG not found. Please run SppgSeeder first.');
                return 1;
            }
        }

        $this->info("🔄 Migrating existing data to SPPG: {$defaultSppg->name} (ID: {$defaultSppg->id})");
        $this->newLine();

        if ($dryRun) {
            $this->warn('⚠️  DRY RUN MODE - No changes will be made');
            $this->newLine();
        }

        $tables = [
            'users' => 'users',
            'institutions' => 'institutions',
            'suppliers' => 'suppliers',
            'raw_materials' => 'raw_materials',
            'menus' => 'menus',
            'menu_items' => 'menu_items',
            'purchases' => 'purchases',
            'purchase_orders' => 'purchase_orders',
            'invoices' => 'invoices',
            'billings' => 'billings',
            'daily_balances' => 'daily_balances',
            'daily_cooking_records' => 'daily_cooking_records',
            'stock_movements' => 'stock_movements',
            'shopping_lists' => 'shopping_lists',
            'notifications' => 'notifications',
            'approvals' => 'approvals',
            'anomaly_alerts' => 'anomaly_alerts',
            'beneficiaries' => 'beneficiaries',
            'break_loss_records' => 'break_loss_records',
            'foundation_stocks' => 'foundation_stocks',
            'ai_predictions' => 'ai_predictions',
            'ai_recommendations' => 'ai_recommendations',
        ];

        $totalMigrated = 0;

        foreach ($tables as $tableName => $table) {
            if (!Schema::hasTable($table)) {
                $this->warn("⚠️  Table '{$table}' does not exist, skipping...");
                continue;
            }

            if (!Schema::hasColumn($table, 'sppg_id')) {
                $this->warn("⚠️  Table '{$table}' does not have 'sppg_id' column, skipping...");
                continue;
            }

            $count = DB::table($table)
                ->whereNull('sppg_id')
                ->count();

            if ($count > 0) {
                $this->info("📦 Migrating {$count} records from '{$table}'...");

                if (!$dryRun) {
                    $updated = DB::table($table)
                        ->whereNull('sppg_id')
                        ->update(['sppg_id' => $defaultSppg->id]);

                    $this->info("   ✅ Migrated {$updated} records");
                    $totalMigrated += $updated;
                } else {
                    $this->info("   🔍 Would migrate {$count} records");
                    $totalMigrated += $count;
                }
            } else {
                $this->line("   ✓ No records to migrate in '{$table}'");
            }
        }

        $this->newLine();
        if ($dryRun) {
            $this->info("🔍 DRY RUN: Would migrate {$totalMigrated} total records");
            $this->info("💡 Run without --dry-run to apply changes");
        } else {
            $this->info("✅ Migration completed! Migrated {$totalMigrated} total records");
        }

        return 0;
    }
}
