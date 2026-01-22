<?php

namespace Database\Seeders;

use App\Models\Supplier;
use App\Models\SupplierContact;
use App\Models\RawMaterial;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Institution;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Suppliers
        $supplier1 = Supplier::updateOrCreate(
            ['code' => 'SUP001'],
            [
                'name' => 'PT Sumber Pangan Sejahtera',
                'address' => 'Jl. Raya Pasar Induk No. 123, Jakarta',
                'phone' => '021-12345678',
                'email' => 'info@sumberpangan.com',
                'is_active' => true,
                'notes' => 'Supplier utama untuk bahan pokok'
            ]
        );

        $supplier2 = Supplier::updateOrCreate(
            ['code' => 'SUP002'],
            [
                'name' => 'CV Bumbu Nusantara',
                'address' => 'Jl. Industri Raya No. 45, Bandung',
                'phone' => '022-87654321',
                'email' => 'contact@bumbunusantara.com',
                'is_active' => true,
                'notes' => 'Supplier bumbu dan rempah'
            ]
        );

        $supplier3 = Supplier::updateOrCreate(
            ['code' => 'SUP003'],
            [
                'name' => 'UD Sayur Segar',
                'address' => 'Jl. Pasar Sayur No. 67, Jakarta',
                'phone' => '021-11223344',
                'email' => 'ud@sayursegar.com',
                'is_active' => true,
                'notes' => 'Supplier sayur dan buah segar'
            ]
        );

        // Create Supplier Contacts
        SupplierContact::updateOrCreate(
            ['supplier_id' => $supplier1->id, 'phone' => '081234567890'],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@sumberpangan.com',
                'position' => 'Sales Manager',
                'is_primary' => true,
                'contact_method' => 'whatsapp'
            ]
        );

        SupplierContact::updateOrCreate(
            ['supplier_id' => $supplier2->id, 'phone' => '081987654321'],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti@bumbunusantara.com',
                'position' => 'Account Manager',
                'is_primary' => true,
                'contact_method' => 'whatsapp'
            ]
        );

        SupplierContact::updateOrCreate(
            ['supplier_id' => $supplier3->id, 'phone' => '081112223334'],
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad@sayursegar.com',
                'position' => 'Owner',
                'is_primary' => true,
                'contact_method' => 'whatsapp'
            ]
        );

        // 2. Create Raw Materials
        $rawMaterials = [
            [
                'name' => 'Beras Premium',
                'code' => 'BR001',
                'unit' => 'kg',
                'min_stock' => 50,
                'current_stock' => 100,
                'description' => 'Beras premium kualitas terbaik'
            ],
            [
                'name' => 'Minyak Goreng',
                'code' => 'MG001',
                'unit' => 'liter',
                'min_stock' => 20,
                'current_stock' => 30,
                'description' => 'Minyak goreng kemasan 2 liter'
            ],
            [
                'name' => 'Kecap Manis',
                'code' => 'KC001',
                'unit' => 'botol',
                'min_stock' => 10,
                'current_stock' => 15,
                'description' => 'Kecap manis botol 600ml'
            ],
            [
                'name' => 'Garam',
                'code' => 'GR001',
                'unit' => 'kg',
                'min_stock' => 5,
                'current_stock' => 10,
                'description' => 'Garam halus kemasan 1kg'
            ],
            [
                'name' => 'Gula Pasir',
                'code' => 'GP001',
                'unit' => 'kg',
                'min_stock' => 10,
                'current_stock' => 20,
                'description' => 'Gula pasir putih kemasan 1kg'
            ],
            [
                'name' => 'Bawang Merah',
                'code' => 'BM001',
                'unit' => 'kg',
                'min_stock' => 5,
                'current_stock' => 8,
                'description' => 'Bawang merah lokal'
            ],
            [
                'name' => 'Bawang Putih',
                'code' => 'BP001',
                'unit' => 'kg',
                'min_stock' => 3,
                'current_stock' => 5,
                'description' => 'Bawang putih lokal'
            ],
            [
                'name' => 'Cabai Merah',
                'code' => 'CM001',
                'unit' => 'kg',
                'min_stock' => 2,
                'current_stock' => 3,
                'description' => 'Cabai merah keriting'
            ],
            [
                'name' => 'Tomat',
                'code' => 'TM001',
                'unit' => 'kg',
                'min_stock' => 5,
                'current_stock' => 8,
                'description' => 'Tomat merah segar'
            ],
            [
                'name' => 'Ayam Potong',
                'code' => 'AP001',
                'unit' => 'kg',
                'min_stock' => 10,
                'current_stock' => 15,
                'description' => 'Ayam potong segar'
            ],
        ];

        foreach ($rawMaterials as $material) {
            RawMaterial::updateOrCreate(
                ['code' => $material['code']],
                $material
            );
        }

        // 3. Create Institutions
        $institutions = [
            [
                'name' => 'SD Negeri 01 Jakarta',
                'code' => 'SDN001',
                'address' => 'Jl. Pendidikan No. 1, Jakarta',
                'phone' => '021-11111111',
                'email' => 'sdn01@diknas.go.id',
                'contact_person' => 'Ibu Siti',
                'is_active' => true
            ],
            [
                'name' => 'SD Negeri 02 Jakarta',
                'code' => 'SDN002',
                'address' => 'Jl. Pendidikan No. 2, Jakarta',
                'phone' => '021-22222222',
                'email' => 'sdn02@diknas.go.id',
                'contact_person' => 'Bapak Ahmad',
                'is_active' => true
            ],
            [
                'name' => 'SMP Negeri 01 Jakarta',
                'code' => 'SMPN001',
                'address' => 'Jl. Pendidikan No. 10, Jakarta',
                'phone' => '021-33333333',
                'email' => 'smpn01@diknas.go.id',
                'contact_person' => 'Ibu Rina',
                'is_active' => true
            ],
        ];

        foreach ($institutions as $institution) {
            Institution::updateOrCreate(
                ['code' => $institution['code']],
                $institution
            );
        }

        // 4. Create Sample Menu
        $menu = Menu::updateOrCreate(
            ['name' => 'Menu Bulan Januari 2024'],
            [
                'type' => 'monthly',
                'start_date' => Carbon::now()->startOfMonth(),
                'end_date' => Carbon::now()->endOfMonth(),
                'status' => 'active',
                'notes' => 'Menu untuk bulan Januari 2024'
            ]
        );

        // Create Menu Items for this week
        $menuItems = [
            [
                'menu_id' => $menu->id,
                'dish_name' => 'Nasi Goreng',
                'meal_type' => 'lunch',
                'date' => Carbon::today(),
                'portions' => 100,
                'notes' => 'Nasi goreng dengan telur dan ayam'
            ],
            [
                'menu_id' => $menu->id,
                'dish_name' => 'Sayur Asem',
                'meal_type' => 'lunch',
                'date' => Carbon::today(),
                'portions' => 100,
                'notes' => 'Sayur asem dengan kacang panjang'
            ],
            [
                'menu_id' => $menu->id,
                'dish_name' => 'Ayam Goreng',
                'meal_type' => 'lunch',
                'date' => Carbon::today(),
                'portions' => 100,
                'notes' => 'Ayam goreng bumbu kuning'
            ],
        ];

        foreach ($menuItems as $item) {
            MenuItem::updateOrCreate(
                [
                    'menu_id' => $item['menu_id'],
                    'dish_name' => $item['dish_name'],
                    'date' => $item['date'],
                    'meal_type' => $item['meal_type']
                ],
                $item
            );
        }

        $this->command->info('Sample data seeded successfully!');
        $this->command->info('- ' . Supplier::count() . ' Suppliers');
        $this->command->info('- ' . RawMaterial::count() . ' Raw Materials');
        $this->command->info('- ' . Institution::count() . ' Institutions');
        $this->command->info('- ' . Menu::count() . ' Menus');
        $this->command->info('- ' . MenuItem::count() . ' Menu Items');
    }
}
