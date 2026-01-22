<?php

namespace Database\Seeders;

use App\Models\Sppg;
use Illuminate\Database\Seeder;

class SppgSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default SPPG for existing data
        $defaultSppg = Sppg::updateOrCreate(
            ['code' => 'DEFAULT'],
            [
                'name' => 'SPPG Default',
                'subdomain' => 'default',
                'license_status' => 'active',
                'license_start_date' => now(),
                'license_end_date' => now()->addYears(10),
                'max_users' => 100,
                'max_institutions' => 50,
                'is_active' => true,
            ]
        );

        $this->command->info("✅ Default SPPG created: {$defaultSppg->name} (ID: {$defaultSppg->id})");
        
        // Create super admin SPPG (optional, for platform management)
        $platformSppg = Sppg::updateOrCreate(
            ['code' => 'PLATFORM'],
            [
                'name' => 'Platform Management',
                'subdomain' => 'platform',
                'license_status' => 'active',
                'license_start_date' => now(),
                'license_end_date' => null, // Never expires
                'max_users' => 999,
                'max_institutions' => 999,
                'is_active' => true,
            ]
        );

        $this->command->info("✅ Platform SPPG created: {$platformSppg->name} (ID: {$platformSppg->id})");
    }
}
