<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Get all roles
        $roles = [
            'admin-sppg' => Role::where('slug', 'admin-sppg')->first(),
            'admin' => Role::where('slug', 'admin')->first(),
            'petugas-dapur' => Role::where('slug', 'petugas-dapur')->first(),
            'ahli-gizi' => Role::where('slug', 'ahli-gizi')->first(),
            'keuangan' => Role::where('slug', 'keuangan')->first(),
            'pimpinan' => Role::where('slug', 'pimpinan')->first(),
            'supplier' => Role::where('slug', 'supplier')->first(),
            'mitra' => Role::where('slug', 'mitra')->first(),
            'sppi' => Role::where('slug', 'sppi')->first(),
        ];

        // Get Mitras (Platform Level) - Must be seeded first
        $mitra1 = \App\Models\Mitra::where('code', 'MITRA-ABC')->first();
        $mitra2 = \App\Models\Mitra::where('code', 'MITRA-XYZ')->first();
        
        // Get SPPGs - Must be seeded after Mitras
        $platformSppg = \App\Models\Sppg::where('code', 'PLATFORM')->first();
        $defaultSppg = \App\Models\Sppg::where('code', 'DEFAULT')->first(); // SPPG Jakarta Selatan (MITRA-ABC)
        $sppgBandung = \App\Models\Sppg::where('code', 'SPPG-BANDUNG')->first(); // SPPG Bandung (MITRA-XYZ)
        $sppgJakartaUtara = \App\Models\Sppg::where('code', 'SPPG-JAKARTA-UTARA')->first(); // SPPG Jakarta Utara (MITRA-ABC)

        // Default password for all demo accounts
        $defaultPassword = Hash::make('password');

        // ============================================
        // SUPER ADMIN / ADMINISTRATOR SISTEM
        // ============================================
        $superAdminUsers = [
            ['name' => 'Administrator Sistem', 'email' => 'admin-sistem@sppg.test'],
            ['name' => 'Super Admin 1', 'email' => 'super-admin1@sppg.test'],
            ['name' => 'Super Admin 2', 'email' => 'super-admin2@sppg.test'],
        ];
        foreach ($superAdminUsers as $userData) {
            $userDataArray = [
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => $defaultPassword,
                'role_id' => $roles['admin']?->id ?? $roles['admin-sppg']?->id,
                'is_super_admin' => true,
            ];
            
            // Assign to platform SPPG
            if ($platformSppg) {
                $userDataArray['sppg_id'] = $platformSppg->id;
            }
            
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userDataArray
            );
            $this->command->info("✅ Created Super Admin: {$userData['email']} [SUPER ADMIN]");
        }

        // ============================================
        // MITRA (Platform Level - Monitoring SPPG)
        // ============================================
        $mitraPlatformUsers = [
            ['name' => 'Mitra Admin 1', 'email' => 'mitra1@sppg.test', 'mitra' => $mitra1],
            ['name' => 'Mitra Admin 2', 'email' => 'mitra2@sppg.test', 'mitra' => $mitra2],
        ];
        foreach ($mitraPlatformUsers as $userData) {
            if ($roles['mitra'] && $userData['mitra']) {
                $userDataArray = [
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => $defaultPassword,
                    'role_id' => $roles['mitra']->id,
                    'mitra_id' => $userData['mitra']->id,
                    'sppg_id' => null, // Mitra user tidak terikat ke SPPG spesifik
                ];
                
                User::updateOrCreate(
                    ['email' => $userData['email']],
                    $userDataArray
                );
                $this->command->info("✅ Created Mitra (Platform): {$userData['email']} [MITRA: {$userData['mitra']->name}]");
            }
        }

        // ============================================
        // ADMIN SPPG (Master Controller SPPG)
        // ============================================
        // Distribute admin SPPG ke SPPG yang berbeda untuk demo
        $adminSppgUsers = [
            ['name' => 'Admin SPPG 1', 'email' => 'admin-sppg1@sppg.test', 'sppg' => $defaultSppg], // SPPG Jakarta Selatan (MITRA-ABC)
            ['name' => 'Admin SPPG 2', 'email' => 'admin-sppg2@sppg.test', 'sppg' => $sppgBandung], // SPPG Bandung (MITRA-XYZ)
            ['name' => 'Admin SPPG 3', 'email' => 'admin-sppg3@sppg.test', 'sppg' => $sppgJakartaUtara], // SPPG Jakarta Utara (MITRA-ABC)
        ];
        foreach ($adminSppgUsers as $userData) {
            if ($roles['admin-sppg']) {
                $userDataArray = [
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => $defaultPassword,
                    'role_id' => $roles['admin-sppg']->id,
                ];
                
                // Assign to specific SPPG
                if ($userData['sppg']) {
                    $userDataArray['sppg_id'] = $userData['sppg']->id;
                    $mitraName = $userData['sppg']->mitra ? $userData['sppg']->mitra->name : 'No Mitra';
                    $this->command->info("✅ Created Admin SPPG: {$userData['email']} → {$userData['sppg']->name} (Mitra: {$mitraName})");
                } else {
                    // Fallback to default SPPG
                    if ($defaultSppg) {
                        $userDataArray['sppg_id'] = $defaultSppg->id;
                    }
                    $this->command->info("✅ Created Admin SPPG: {$userData['email']} → Default SPPG");
                }
                
                User::updateOrCreate(
                    ['email' => $userData['email']],
                    $userDataArray
                );
            }
        }

        // ============================================
        // PIMPINAN (Kepala SPPG)
        // ============================================
        $pimpinanUsers = [
            ['name' => 'Kepala SPPG 1', 'email' => 'pimpinan1@sppg.test'],
            ['name' => 'Kepala SPPG 2', 'email' => 'pimpinan2@sppg.test'],
            ['name' => 'Kepala SPPG 3', 'email' => 'pimpinan3@sppg.test'],
        ];
        foreach ($pimpinanUsers as $userData) {
            if ($roles['pimpinan']) {
                $userDataArray = [
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => $defaultPassword,
                    'role_id' => $roles['pimpinan']->id,
                ];
                
                if ($defaultSppg) {
                    $userDataArray['sppg_id'] = $defaultSppg->id;
                }
                
                User::updateOrCreate(
                    ['email' => $userData['email']],
                    $userDataArray
                );
                $this->command->info("✅ Created Pimpinan: {$userData['email']}");
            }
        }

        // ============================================
        // AHLI GIZI
        // ============================================
        $ahliGiziUsers = [
            ['name' => 'Ahli Gizi 1', 'email' => 'ahli-gizi1@sppg.test'],
            ['name' => 'Ahli Gizi 2', 'email' => 'ahli-gizi2@sppg.test'],
            ['name' => 'Ahli Gizi 3', 'email' => 'ahli-gizi3@sppg.test'],
        ];
        foreach ($ahliGiziUsers as $userData) {
            if ($roles['ahli-gizi']) {
                $userDataArray = [
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => $defaultPassword,
                    'role_id' => $roles['ahli-gizi']->id,
                ];
                
                if ($defaultSppg) {
                    $userDataArray['sppg_id'] = $defaultSppg->id;
                }
                
                User::updateOrCreate(
                    ['email' => $userData['email']],
                    $userDataArray
                );
                $this->command->info("✅ Created Ahli Gizi: {$userData['email']}");
            }
        }

        // ============================================
        // OPERATOR DAPUR (Petugas Dapur)
        // ============================================
        $petugasDapurUsers = [
            ['name' => 'Operator Dapur 1', 'email' => 'petugas-dapur1@sppg.test'],
            ['name' => 'Operator Dapur 2', 'email' => 'petugas-dapur2@sppg.test'],
            ['name' => 'Operator Dapur 3', 'email' => 'petugas-dapur3@sppg.test'],
            ['name' => 'Operator Dapur 4', 'email' => 'petugas-dapur4@sppg.test'],
            ['name' => 'Operator Dapur 5', 'email' => 'petugas-dapur5@sppg.test'],
        ];
        foreach ($petugasDapurUsers as $userData) {
            if ($roles['petugas-dapur']) {
                $userDataArray = [
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => $defaultPassword,
                    'role_id' => $roles['petugas-dapur']->id,
                ];
                
                if ($defaultSppg) {
                    $userDataArray['sppg_id'] = $defaultSppg->id;
                }
                
                User::updateOrCreate(
                    ['email' => $userData['email']],
                    $userDataArray
                );
                $this->command->info("✅ Created Petugas Dapur: {$userData['email']}");
            }
        }

        // ============================================
        // ADMIN KEUANGAN
        // ============================================
        $keuanganUsers = [
            ['name' => 'Admin Keuangan 1', 'email' => 'keuangan1@sppg.test'],
            ['name' => 'Admin Keuangan 2', 'email' => 'keuangan2@sppg.test'],
            ['name' => 'Admin Keuangan 3', 'email' => 'keuangan3@sppg.test'],
        ];
        foreach ($keuanganUsers as $userData) {
            if ($roles['keuangan']) {
                $userDataArray = [
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => $defaultPassword,
                    'role_id' => $roles['keuangan']->id,
                ];
                
                if ($defaultSppg) {
                    $userDataArray['sppg_id'] = $defaultSppg->id;
                }
                
                User::updateOrCreate(
                    ['email' => $userData['email']],
                    $userDataArray
                );
                $this->command->info("✅ Created Admin Keuangan: {$userData['email']}");
            }
        }

        // ============================================
        // SUPPLIER (Vendor Bahan Baku untuk SPPG)
        // ============================================
        // Note: Supplier users perlu supplier_id, tapi untuk demo kita assign ke default SPPG dulu
        // Supplier_id akan di-assign saat create supplier di sistem
        $supplierUsers = [
            ['name' => 'Supplier Ayam', 'email' => 'supplier1@sppg.test'],
            ['name' => 'Supplier Sayur', 'email' => 'supplier2@sppg.test'],
            ['name' => 'Supplier Bumbu', 'email' => 'supplier3@sppg.test'],
        ];
        foreach ($supplierUsers as $userData) {
            if ($roles['supplier']) {
                $userDataArray = [
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => $defaultPassword,
                    'role_id' => $roles['supplier']->id,
                ];
                
                if ($defaultSppg) {
                    $userDataArray['sppg_id'] = $defaultSppg->id;
                }
                
                User::updateOrCreate(
                    ['email' => $userData['email']],
                    $userDataArray
                );
                $this->command->info("✅ Created Supplier: {$userData['email']}");
            }
        }

        // ============================================
        // ADMIN (Legacy - maps to Admin SPPG)
        // ============================================
        $adminLegacyUsers = [
            ['name' => 'Administrator', 'email' => 'admin@sppg.test'],
            ['name' => 'Admin 2', 'email' => 'admin2@sppg.test'],
        ];
        foreach ($adminLegacyUsers as $userData) {
            if ($roles['admin']) {
                $userDataArray = [
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => $defaultPassword,
                    'role_id' => $roles['admin']->id,
                ];
                
                if ($defaultSppg) {
                    $userDataArray['sppg_id'] = $defaultSppg->id;
                }
                
                User::updateOrCreate(
                    ['email' => $userData['email']],
                    $userDataArray
                );
                $this->command->info("✅ Created Admin (Legacy): {$userData['email']}");
            }
        }

        // ============================================
        // SPPI (Legacy)
        // ============================================
        $sppiUsers = [
            ['name' => 'Staf SPPI', 'email' => 'sppi@sppg.test'],
            ['name' => 'Staf SPPI 2', 'email' => 'sppi2@sppg.test'],
        ];
        foreach ($sppiUsers as $userData) {
            if ($roles['sppi']) {
                $userDataArray = [
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => $defaultPassword,
                    'role_id' => $roles['sppi']->id,
                ];
                
                if ($defaultSppg) {
                    $userDataArray['sppg_id'] = $defaultSppg->id;
                }
                
                User::updateOrCreate(
                    ['email' => $userData['email']],
                    $userDataArray
                );
                $this->command->info("✅ Created SPPI (Legacy): {$userData['email']}");
            }
        }

        // ============================================
        // MITRA (Legacy - untuk backward compatibility)
        // ============================================
        // Note: Ini untuk backward compatibility, sebaiknya tidak digunakan
        // Gunakan Mitra Platform Level di atas
        $mitraLegacyUsers = [
            ['name' => 'Mitra SPPG', 'email' => 'mitra@sppg.test'],
            ['name' => 'Mitra 2', 'email' => 'mitra2@sppg.test'],
        ];
        foreach ($mitraLegacyUsers as $userData) {
            if ($roles['mitra']) {
                $userDataArray = [
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => $defaultPassword,
                    'role_id' => $roles['mitra']->id,
                ];
                
                // Legacy mitra masih terikat ke SPPG (untuk backward compatibility)
                if ($defaultSppg) {
                    $userDataArray['sppg_id'] = $defaultSppg->id;
                }
                
                User::updateOrCreate(
                    ['email' => $userData['email']],
                    $userDataArray
                );
                $this->command->info("✅ Created Mitra (Legacy): {$userData['email']}");
            }
        }

        // Update all other users to assign to default SPPG
        // (This is a fallback for any users that weren't assigned above)
        if ($defaultSppg) {
            User::whereNull('sppg_id')->where('is_super_admin', false)->whereNull('mitra_id')->update(['sppg_id' => $defaultSppg->id]);
        }

        $this->command->info('');
        $this->command->info('✅ Demo users created successfully!');
        $this->command->info('📝 All accounts use password: "password"');
        $this->command->info('');
        $this->command->info('📋 Demo Accounts Summary:');
        $this->command->info('   • 🎯 Super Admin: 3 accounts');
        $this->command->info('      - admin-sistem@sppg.test');
        $this->command->info('      - super-admin1@sppg.test');
        $this->command->info('      - super-admin2@sppg.test');
        $this->command->info('   • 🏢 Mitra (Platform Level): 2 accounts');
        $this->command->info('      - mitra1@sppg.test (Mitra ABC)');
        $this->command->info('      - mitra2@sppg.test (Mitra XYZ)');
        $this->command->info('   • 👑 Admin SPPG: 3 accounts');
        $this->command->info('      - admin-sppg1@sppg.test');
        $this->command->info('      - admin-sppg2@sppg.test');
        $this->command->info('      - admin-sppg3@sppg.test');
        $this->command->info('   • 👔 Pimpinan (Kepala): 3 accounts');
        $this->command->info('      - pimpinan1@sppg.test');
        $this->command->info('      - pimpinan2@sppg.test');
        $this->command->info('      - pimpinan3@sppg.test');
        $this->command->info('   • 🥗 Ahli Gizi: 3 accounts');
        $this->command->info('      - ahli-gizi1@sppg.test');
        $this->command->info('      - ahli-gizi2@sppg.test');
        $this->command->info('      - ahli-gizi3@sppg.test');
        $this->command->info('   • 👨‍🍳 Operator Dapur: 5 accounts');
        $this->command->info('      - petugas-dapur1@sppg.test');
        $this->command->info('      - petugas-dapur2@sppg.test');
        $this->command->info('      - petugas-dapur3@sppg.test');
        $this->command->info('      - petugas-dapur4@sppg.test');
        $this->command->info('      - petugas-dapur5@sppg.test');
        $this->command->info('   • 💰 Admin Keuangan: 3 accounts');
        $this->command->info('      - keuangan1@sppg.test');
        $this->command->info('      - keuangan2@sppg.test');
        $this->command->info('      - keuangan3@sppg.test');
        $this->command->info('   • 🏪 Supplier (Vendor Bahan Baku): 3 accounts');
        $this->command->info('      - supplier1@sppg.test');
        $this->command->info('      - supplier2@sppg.test');
        $this->command->info('      - supplier3@sppg.test');
        $this->command->info('   • 📦 Legacy Accounts:');
        $this->command->info('      - admin@sppg.test (Admin Legacy)');
        $this->command->info('      - admin2@sppg.test (Admin Legacy)');
        $this->command->info('      - mitra@sppg.test (Mitra Legacy)');
        $this->command->info('      - mitra2@sppg.test (Mitra Legacy)');
        $this->command->info('      - sppi@sppg.test (SPPI Legacy)');
        $this->command->info('      - sppi2@sppg.test (SPPI Legacy)');
        $this->command->info('');
        $this->command->info('🔑 Total: ' . User::count() . ' demo accounts');
        $this->command->info('🔑 Login format: {role}{number}@sppg.test');
        $this->command->info('   Example: admin-sistem@sppg.test (Super Admin)');
        $this->command->info('            mitra1@sppg.test (Mitra Platform)');
        $this->command->info('            admin-sppg1@sppg.test (Admin SPPG)');
        $this->command->info('            pimpinan1@sppg.test (Kepala SPPG)');
    }
}
