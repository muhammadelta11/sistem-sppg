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
        // Get Mitras (must be seeded first)
        $mitra1 = \App\Models\Mitra::where('code', 'MITRA-ABC')->first();
        $mitra2 = \App\Models\Mitra::where('code', 'MITRA-XYZ')->first();

        // Create default SPPG for existing data - Assign to MITRA-ABC
        $defaultSppg = Sppg::updateOrCreate(
            ['code' => 'DEFAULT'],
            [
                'name' => 'SPPG Jakarta Selatan',
                'subdomain' => 'jakarta-selatan',
                'mitra_id' => $mitra1?->id, // Assign to MITRA-ABC
                'license_status' => 'active',
                'license_start_date' => now(),
                'license_end_date' => now()->addYears(10),
                'max_users' => 100,
                'max_institutions' => 50,
                'is_active' => true,
            ]
        );

        $this->command->info("✅ Default SPPG created: {$defaultSppg->name} (ID: {$defaultSppg->id}) - Mitra: " . ($mitra1?->name ?? 'None'));
        
        // Create SPPG for MITRA-XYZ
        if ($mitra2) {
            $sppgMitra2 = Sppg::updateOrCreate(
                ['code' => 'SPPG-BANDUNG'],
                [
                    'name' => 'SPPG Bandung',
                    'subdomain' => 'bandung',
                    'mitra_id' => $mitra2->id,
                    'license_status' => 'active',
                    'license_start_date' => now(),
                    'license_end_date' => now()->addYears(10),
                    'max_users' => 100,
                    'max_institutions' => 50,
                    'is_active' => true,
                ]
            );
            $this->command->info("✅ SPPG Bandung created: {$sppgMitra2->name} (ID: {$sppgMitra2->id}) - Mitra: {$mitra2->name}");
        }

        // Create another SPPG for MITRA-ABC
        if ($mitra1) {
            $sppgMitra1B = Sppg::updateOrCreate(
                ['code' => 'SPPG-JAKARTA-UTARA'],
                [
                    'name' => 'SPPG Jakarta Utara',
                    'subdomain' => 'jakarta-utara',
                    'mitra_id' => $mitra1->id,
                    'license_status' => 'active',
                    'license_start_date' => now(),
                    'license_end_date' => now()->addYears(10),
                    'max_users' => 100,
                    'max_institutions' => 50,
                    'is_active' => true,
                ]
            );
            $this->command->info("✅ SPPG Jakarta Utara created: {$sppgMitra1B->name} (ID: {$sppgMitra1B->id}) - Mitra: {$mitra1->name}");
        }
        
        // Create super admin SPPG (optional, for platform management)
        $platformSppg = Sppg::updateOrCreate(
            ['code' => 'PLATFORM'],
            [
                'name' => 'Platform Management',
                'subdomain' => 'platform',
                'mitra_id' => null, // Platform SPPG tidak terikat ke mitra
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
