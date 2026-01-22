<?php

namespace Database\Seeders;

use App\Models\Sppg;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MigrateToMultiTenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * This seeder assigns all existing data to the default SPPG
     */
    public function run(): void
    {
        $defaultSppg = Sppg::where('code', 'DEFAULT')->first();
        
        if (!$defaultSppg) {
            $this->command->error('❌ Default SPPG not found. Please run SppgSeeder first.');
            return;
        }

        $this->command->info("🔄 Migrating existing data to SPPG: {$defaultSppg->name} (ID: {$defaultSppg->id})");

        // Migrate users
        $usersUpdated = User::whereNull('sppg_id')->update(['sppg_id' => $defaultSppg->id]);
        $this->command->info("✅ Migrated {$usersUpdated} users to default SPPG");

        // Note: Other tables will be migrated when we add sppg_id columns
        // This is just for users for now

        $this->command->info("✅ Migration completed!");
    }
}
