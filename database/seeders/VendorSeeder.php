<?php

namespace Database\Seeders;

use App\Models\Vendor;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        $vendors = [
            [
                'name' => 'Vendor ABC',
                'code' => 'VENDOR-ABC',
                'email' => 'vendor-abc@example.com',
                'phone' => '081234567890',
                'address' => 'Jl. Contoh No. 123, Jakarta',
                'status' => 'active',
            ],
            [
                'name' => 'Vendor XYZ',
                'code' => 'VENDOR-XYZ',
                'email' => 'vendor-xyz@example.com',
                'phone' => '081234567891',
                'address' => 'Jl. Contoh No. 456, Bandung',
                'status' => 'active',
            ],
        ];

        foreach ($vendors as $vendorData) {
            Vendor::updateOrCreate(
                ['code' => $vendorData['code']],
                $vendorData
            );
            $this->command->info("✅ Created Vendor: {$vendorData['name']} ({$vendorData['code']})");
        }
    }
}
