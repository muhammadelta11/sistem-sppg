<?php

namespace Database\Seeders;

use App\Models\RawMaterial;
use App\Models\Supplier;
use App\Models\SupplierContact;
use App\Models\Institution;
use App\Models\BeneficiaryCategory;
use App\Models\HealthCondition;
use App\Models\Beneficiary;
use App\Models\NutritionStandard;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\PurchaseOrder;
use App\Models\PoItem;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\StockMovement;
use App\Models\DailyCookingRecord;
use App\Models\BreakLossRecord;
use App\Models\DailyBalance;
use App\Models\Billing;
use App\Models\BillingItem;
use App\Models\ShoppingList;
use App\Models\FoundationStock;
use App\Models\SupplierPriceQuery;
use App\Models\Approval;
use App\Models\Notification;
use App\Models\AIPrediction;
use App\Models\AIRecommendation;
use App\Models\AnomalyAlert;
use App\Models\SystemConfig;
use App\Models\MenuNutritionAnalysis;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();
        
        try {
            $this->command->info('🌱 Seeding dummy data...');
            
            // Get admin user
            $admin = User::where('email', 'admin@sppg.test')->first();
            if (!$admin) {
                $this->command->warn('Admin user not found. Please run UserSeeder first.');
                return;
            }

            // 1. Raw Materials (expand existing)
            $this->command->info('📦 Creating Raw Materials...');
            $rawMaterials = $this->createRawMaterials();
            
            // 2. Suppliers (expand existing)
            $this->command->info('🏪 Creating Suppliers...');
            $suppliers = $this->createSuppliers();
            
            // 3. Supplier Contacts
            $this->command->info('📞 Creating Supplier Contacts...');
            $this->createSupplierContacts($suppliers);
            
            // 4. Institutions (expand existing)
            $this->command->info('🏫 Creating Institutions...');
            $institutions = $this->createInstitutions();
            
            // 5. Beneficiary Categories (already seeded, get them)
            $this->command->info('👥 Getting Beneficiary Categories...');
            $categories = BeneficiaryCategory::all(); // This returns a Collection
            
            // 6. Health Conditions (already seeded, get them)
            $this->command->info('🏥 Getting Health Conditions...');
            $healthConditions = HealthCondition::all(); // This returns a Collection
            
            // 7. Beneficiaries
            $this->command->info('👤 Creating Beneficiaries...');
            $beneficiaries = $this->createBeneficiaries($categories, $healthConditions, $institutions);
            
            // 8. Nutrition Standards
            $this->command->info('🥗 Creating Nutrition Standards...');
            $this->createNutritionStandards($categories);
            
            // 9. Menus
            $this->command->info('📋 Creating Menus...');
            $menus = $this->createMenus($admin);
            
            // 10. Menu Items
            $this->command->info('🍽️ Creating Menu Items...');
            $menuItems = $this->createMenuItems($menus, collect($rawMaterials));
            
            // 11. Menu Nutrition Analysis
            $this->command->info('📊 Creating Menu Nutrition Analysis...');
            $this->createMenuNutritionAnalysis($menuItems, $categories);
            
            // 12. Purchase Orders
            $this->command->info('📝 Creating Purchase Orders...');
            $purchaseOrders = $this->createPurchaseOrders(collect($suppliers), collect($rawMaterials));
            
            // 13. Purchases
            $this->command->info('🛒 Creating Purchases...');
            $purchases = $this->createPurchases(collect($suppliers), collect($rawMaterials));
            
            // 14. Invoices
            $this->command->info('🧾 Creating Invoices...');
            $invoices = $this->createInvoices(collect($purchases), collect($suppliers));
            
            // 15. Stock Movements
            $this->command->info('📦 Creating Stock Movements...');
            $this->createStockMovements(collect($purchases), collect($rawMaterials));
            
            // 16. Daily Cooking Records
            $this->command->info('🍳 Creating Daily Cooking Records...');
            $this->createDailyCookingRecords(collect($menuItems), $admin);
            
            // 17. Break Loss Records
            $this->command->info('💔 Creating Break Loss Records...');
            $this->createBreakLossRecords(collect($rawMaterials), $admin);
            
            // 18. Daily Balances
            $this->command->info('💰 Creating Daily Balances...');
            $this->createDailyBalances(collect($purchases), collect($invoices));
            
            // 19. Billings
            $this->command->info('📄 Creating Billings...');
            $this->createBillings(collect($institutions), collect($menuItems));
            
            // 20. Shopping Lists
            $this->command->info('🛍️ Creating Shopping Lists...');
            $this->createShoppingLists(collect($rawMaterials));
            
            // 21. Foundation Stocks
            $this->command->info('🏛️ Creating Foundation Stocks...');
            $this->createFoundationStocks(collect($rawMaterials));
            
            // 22. Supplier Price Queries
            $this->command->info('❓ Creating Supplier Price Queries...');
            $this->createSupplierPriceQueries(collect($suppliers), collect($rawMaterials));
            
            // 23. Approvals
            $this->command->info('✅ Creating Approvals...');
            $this->createApprovals(collect($invoices), collect($purchases), $admin);
            
            // 24. Notifications
            $this->command->info('🔔 Creating Notifications...');
            $this->createNotifications($admin);
            
            // 25. AI Predictions
            $this->command->info('🤖 Creating AI Predictions...');
            $this->createAIPredictions(collect($rawMaterials));
            
            // 26. AI Recommendations
            $this->command->info('💡 Creating AI Recommendations...');
            $this->createAIRecommendations(collect($rawMaterials), collect($menuItems));
            
            // 27. Anomaly Alerts
            $this->command->info('⚠️ Creating Anomaly Alerts...');
            $this->createAnomalyAlerts(collect($rawMaterials), collect($invoices));
            
            // 28. System Configs (already seeded, skip)
            $this->command->info('⚙️ System Configs already seeded');
            
            DB::commit();
            
            $this->command->info('✅ Dummy data seeded successfully!');
            $this->displaySummary();
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('❌ Error seeding data: ' . $e->getMessage());
            throw $e;
        }
    }

    private function createRawMaterials()
    {
        $materials = [
            ['name' => 'Beras Premium', 'code' => 'BR001', 'unit' => 'kg', 'min_stock' => 50, 'current_stock' => 100],
            ['name' => 'Minyak Goreng', 'code' => 'MG001', 'unit' => 'liter', 'min_stock' => 20, 'current_stock' => 30],
            ['name' => 'Kecap Manis', 'code' => 'KC001', 'unit' => 'botol', 'min_stock' => 10, 'current_stock' => 15],
            ['name' => 'Garam', 'code' => 'GR001', 'unit' => 'kg', 'min_stock' => 5, 'current_stock' => 10],
            ['name' => 'Gula Pasir', 'code' => 'GP001', 'unit' => 'kg', 'min_stock' => 10, 'current_stock' => 20],
            ['name' => 'Bawang Merah', 'code' => 'BM001', 'unit' => 'kg', 'min_stock' => 5, 'current_stock' => 8],
            ['name' => 'Bawang Putih', 'code' => 'BP001', 'unit' => 'kg', 'min_stock' => 3, 'current_stock' => 5],
            ['name' => 'Cabai Merah', 'code' => 'CM001', 'unit' => 'kg', 'min_stock' => 2, 'current_stock' => 3],
            ['name' => 'Tomat', 'code' => 'TM001', 'unit' => 'kg', 'min_stock' => 5, 'current_stock' => 8],
            ['name' => 'Ayam Potong', 'code' => 'AP001', 'unit' => 'kg', 'min_stock' => 10, 'current_stock' => 15],
            ['name' => 'Ikan Segar', 'code' => 'IK001', 'unit' => 'kg', 'min_stock' => 8, 'current_stock' => 12],
            ['name' => 'Telur Ayam', 'code' => 'TL001', 'unit' => 'kg', 'min_stock' => 15, 'current_stock' => 25],
            ['name' => 'Tempe', 'code' => 'TP001', 'unit' => 'kg', 'min_stock' => 5, 'current_stock' => 8],
            ['name' => 'Tahu', 'code' => 'TH001', 'unit' => 'kg', 'min_stock' => 5, 'current_stock' => 8],
            ['name' => 'Wortel', 'code' => 'WR001', 'unit' => 'kg', 'min_stock' => 3, 'current_stock' => 5],
            ['name' => 'Kangkung', 'code' => 'KK001', 'unit' => 'ikat', 'min_stock' => 10, 'current_stock' => 15],
            ['name' => 'Bayam', 'code' => 'BY001', 'unit' => 'ikat', 'min_stock' => 10, 'current_stock' => 15],
            ['name' => 'Kacang Panjang', 'code' => 'KP001', 'unit' => 'ikat', 'min_stock' => 8, 'current_stock' => 12],
            ['name' => 'Terasi', 'code' => 'TR001', 'unit' => 'bungkus', 'min_stock' => 5, 'current_stock' => 8],
            ['name' => 'Santan', 'code' => 'SN001', 'unit' => 'ml', 'min_stock' => 10, 'current_stock' => 15],
        ];

        $created = [];
        foreach ($materials as $material) {
            $created[] = RawMaterial::updateOrCreate(
                ['code' => $material['code']],
                array_merge($material, ['description' => 'Bahan baku ' . $material['name']])
            );
        }
        
        return $created;
    }

    private function createSuppliers()
    {
        $suppliers = [
            ['name' => 'PT Sumber Pangan Sejahtera', 'code' => 'SUP001', 'address' => 'Jl. Raya Pasar Induk No. 123', 'phone' => '021-12345678', 'email' => 'info@sumberpangan.com', 'is_active' => true, 'lead_time_days' => 2],
            ['name' => 'CV Bumbu Nusantara', 'code' => 'SUP002', 'address' => 'Jl. Industri Raya No. 45', 'phone' => '022-87654321', 'email' => 'contact@bumbunusantara.com', 'is_active' => true, 'lead_time_days' => 3],
            ['name' => 'UD Sayur Segar', 'code' => 'SUP003', 'address' => 'Jl. Pasar Sayur No. 67', 'phone' => '021-11223344', 'email' => 'ud@sayursegar.com', 'is_active' => true, 'lead_time_days' => 1],
            ['name' => 'PT Protein Sehat', 'code' => 'SUP004', 'address' => 'Jl. Peternakan No. 88', 'phone' => '021-99887766', 'email' => 'info@proteinsehat.com', 'is_active' => true, 'lead_time_days' => 2],
        ];

        $created = [];
        foreach ($suppliers as $supplier) {
            $created[] = Supplier::updateOrCreate(
                ['code' => $supplier['code']],
                $supplier
            );
        }
        
        return $created;
    }

    private function createSupplierContacts($suppliers)
    {
        $contacts = [
            ['name' => 'Budi Santoso', 'phone' => '081234567890', 'email' => 'budi@sumberpangan.com', 'position' => 'Sales Manager', 'is_primary' => true, 'contact_method' => 'whatsapp'],
            ['name' => 'Siti Nurhaliza', 'phone' => '081987654321', 'email' => 'siti@bumbunusantara.com', 'position' => 'Account Manager', 'is_primary' => true, 'contact_method' => 'whatsapp'],
            ['name' => 'Ahmad Fauzi', 'phone' => '081112223334', 'email' => 'ahmad@sayursegar.com', 'position' => 'Owner', 'is_primary' => true, 'contact_method' => 'whatsapp'],
            ['name' => 'Rina Wati', 'phone' => '081223334455', 'email' => 'rina@proteinsehat.com', 'position' => 'Sales', 'is_primary' => true, 'contact_method' => 'whatsapp'],
        ];

        foreach ($suppliers as $index => $supplier) {
            if (isset($contacts[$index])) {
                SupplierContact::updateOrCreate(
                    ['supplier_id' => $supplier->id, 'phone' => $contacts[$index]['phone']],
                    array_merge($contacts[$index], ['supplier_id' => $supplier->id])
                );
            }
        }
    }

    private function createInstitutions()
    {
        $institutions = [
            ['name' => 'SD Negeri 01 Jakarta', 'code' => 'SDN001', 'address' => 'Jl. Pendidikan No. 1', 'phone' => '021-11111111', 'email' => 'sdn01@diknas.go.id', 'contact_person' => 'Ibu Siti', 'is_active' => true],
            ['name' => 'SD Negeri 02 Jakarta', 'code' => 'SDN002', 'address' => 'Jl. Pendidikan No. 2', 'phone' => '021-22222222', 'email' => 'sdn02@diknas.go.id', 'contact_person' => 'Bapak Ahmad', 'is_active' => true],
            ['name' => 'SMP Negeri 01 Jakarta', 'code' => 'SMPN001', 'address' => 'Jl. Pendidikan No. 10', 'phone' => '021-33333333', 'email' => 'smpn01@diknas.go.id', 'contact_person' => 'Ibu Rina', 'is_active' => true],
            ['name' => 'PAUD Ceria', 'code' => 'PAUD001', 'address' => 'Jl. Pendidikan No. 5', 'phone' => '021-44444444', 'email' => 'paud@ceria.go.id', 'contact_person' => 'Ibu Dewi', 'is_active' => true],
        ];

        $created = [];
        foreach ($institutions as $institution) {
            $created[] = Institution::updateOrCreate(
                ['code' => $institution['code']],
                $institution
            );
        }
        
        return $created;
    }

    private function createBeneficiaries($categories, $healthConditions, $institutions)
    {
        $beneficiaries = [];
        $names = ['Ahmad', 'Siti', 'Budi', 'Rina', 'Dewi', 'Ahmad', 'Sari', 'Joko', 'Lina', 'Rudi', 'Maya', 'Andi', 'Nina', 'Bambang', 'Sinta'];
        
        // Get the highest existing code number to avoid duplicates
        $existingCodes = Beneficiary::pluck('code')->toArray();
        $codeCounter = 0;
        if (!empty($existingCodes)) {
            $numbers = array_map(function($code) {
                $num = (int) substr($code, 3); // Remove 'BEN' prefix
                return $num;
            }, $existingCodes);
            $codeCounter = max($numbers);
        }
        
        foreach ($institutions as $index => $institution) {
            for ($i = 0; $i < 5; $i++) {
                $codeCounter++;
                $code = 'BEN' . str_pad($codeCounter, 4, '0', STR_PAD_LEFT);
                
                // Check if code already exists, if so, skip or use updateOrCreate
                $category = $categories->random();
                $birthDate = Carbon::now()->subYears(rand(5, 70))->subDays(rand(0, 365));
                $gender = rand(0, 1) ? 'male' : 'female';
                
                $beneficiary = Beneficiary::updateOrCreate(
                    ['code' => $code],
                    [
                        'name' => $names[($index * 5 + $i) % count($names)] . ' ' . ($index * 5 + $i + 1),
                        'beneficiary_category_id' => $category->id,
                        'birth_date' => $birthDate,
                        'gender' => $gender,
                        'address' => 'Alamat ' . ($index * 5 + $i + 1),
                        'phone' => '081' . str_pad($index * 5 + $i + 1, 9, '0', STR_PAD_LEFT),
                        'institution_id' => $institution->id,
                        'is_active' => true,
                    ]
                );
                
                // Attach random health conditions (only if newly created or not already attached)
                if (rand(0, 1) && $healthConditions->count() > 0) {
                    $randomCondition = $healthConditions->random();
                    if (!$beneficiary->healthConditions()->where('health_conditions.id', $randomCondition->id)->exists()) {
                        $beneficiary->healthConditions()->attach($randomCondition->id);
                    }
                }
                
                $beneficiaries[] = $beneficiary;
            }
        }
        
        return $beneficiaries;
    }

    private function createNutritionStandards($categories)
    {
        $mealTypes = ['breakfast', 'lunch', 'dinner'];
        
        foreach ($categories as $category) {
            foreach ($mealTypes as $mealType) {
                NutritionStandard::updateOrCreate(
                    [
                        'beneficiary_category_id' => $category->id,
                        'meal_type' => $mealType
                    ],
                    [
                        'calories_min' => rand(300, 500),
                        'calories_max' => rand(500, 800),
                        'protein_min' => rand(10, 20),
                        'protein_max' => rand(20, 35),
                        'carbs_min' => rand(40, 60),
                        'carbs_max' => rand(60, 100),
                        'fat_min' => rand(5, 15),
                        'fat_max' => rand(15, 30),
                        'fiber_min' => rand(3, 8),
                        'fiber_max' => rand(8, 15),
                        'sodium_max' => rand(1000, 2000),
                        'sugar_max' => rand(20, 50),
                        'notes' => 'Standar gizi untuk ' . $category->name . ' - ' . $mealType,
                    ]
                );
            }
        }
    }

    private function createMenus($admin)
    {
        $menus = [];
        
        // Weekly menu for current week
        $weeklyMenu = Menu::updateOrCreate(
            ['name' => 'Menu Minggu Ini'],
            [
                'type' => 'weekly',
                'start_date' => Carbon::now()->startOfWeek(),
                'end_date' => Carbon::now()->endOfWeek(),
                'status' => 'active',
                'created_by' => $admin->id,
                'notes' => 'Menu untuk minggu ini'
            ]
        );
        $menus[] = $weeklyMenu;
        
        // Monthly menu
        $monthlyMenu = Menu::updateOrCreate(
            ['name' => 'Menu Bulan ' . Carbon::now()->format('F Y')],
            [
                'type' => 'monthly',
                'start_date' => Carbon::now()->startOfMonth(),
                'end_date' => Carbon::now()->endOfMonth(),
                'status' => 'active',
                'created_by' => $admin->id,
                'notes' => 'Menu untuk bulan ini'
            ]
        );
        $menus[] = $monthlyMenu;
        
        return $menus;
    }

    private function createMenuItems($menus, $rawMaterials)
    {
        $menuItems = [];
        $dishes = [
            ['name' => 'Nasi Goreng', 'meal_type' => 'lunch'],
            ['name' => 'Sayur Asem', 'meal_type' => 'lunch'],
            ['name' => 'Ayam Goreng', 'meal_type' => 'lunch'],
            ['name' => 'Ikan Bakar', 'meal_type' => 'lunch'],
            ['name' => 'Tempe Goreng', 'meal_type' => 'lunch'],
            ['name' => 'Tahu Goreng', 'meal_type' => 'lunch'],
            ['name' => 'Sayur Lodeh', 'meal_type' => 'lunch'],
            ['name' => 'Capcay', 'meal_type' => 'lunch'],
            ['name' => 'Bubur Ayam', 'meal_type' => 'breakfast'],
            ['name' => 'Nasi Uduk', 'meal_type' => 'breakfast'],
        ];
        
        // Convert to collection if array
        $rawMaterialsCollection = is_array($rawMaterials) ? collect($rawMaterials) : $rawMaterials;
        
        foreach ($menus as $menu) {
            $startDate = Carbon::parse($menu->start_date);
            $endDate = Carbon::parse($menu->end_date);
            $currentDate = $startDate->copy();
            
            while ($currentDate <= $endDate && $currentDate <= Carbon::now()->addDays(7)) {
                $dish = $dishes[array_rand($dishes)];
                
                $menuItem = MenuItem::create([
                    'menu_id' => $menu->id,
                    'dish_name' => $dish['name'],
                    'date' => $currentDate,
                    'meal_type' => $dish['meal_type'],
                    'portions' => rand(80, 120),
                    'notes' => 'Menu untuk ' . $currentDate->format('d M Y'),
                ]);
                
                // Attach raw materials (recipe)
                $count = min(rand(3, 6), $rawMaterialsCollection->count());
                $selectedMaterials = $rawMaterialsCollection->random($count);
                
                foreach ($selectedMaterials as $material) {
                    $materialId = is_object($material) ? $material->id : $material['id'];
                    $menuItem->rawMaterials()->attach($materialId, [
                        'quantity_per_portion' => rand(10, 100) / 10, // 0.1 to 10.0
                    ]);
                }
                
                $menuItems[] = $menuItem;
                $currentDate->addDay();
            }
        }
        
        return $menuItems;
    }

    private function createMenuNutritionAnalysis($menuItems, $categories)
    {
        // Handle both array and collection
        $menuItemsArray = is_array($menuItems) ? $menuItems : (is_object($menuItems) && method_exists($menuItems, 'toArray') ? $menuItems->toArray() : iterator_to_array($menuItems));
        $categoriesArray = is_array($categories) ? $categories : (is_object($categories) && method_exists($categories, 'toArray') ? $categories->toArray() : iterator_to_array($categories));
        
        foreach ($menuItemsArray as $menuItemData) {
            $menuItem = is_object($menuItemData) ? $menuItemData : MenuItem::find($menuItemData['id'] ?? $menuItemData);
            if (!$menuItem) continue;
            
            foreach ($categoriesArray as $categoryData) {
                $category = is_object($categoryData) ? $categoryData : BeneficiaryCategory::find($categoryData['id'] ?? $categoryData);
                if (!$category) continue;
                
                MenuNutritionAnalysis::updateOrCreate(
                    [
                        'menu_item_id' => $menuItem->id,
                        'beneficiary_category_id' => $category->id
                    ],
                    [
                        'total_calories' => rand(300, 600),
                        'total_protein' => rand(15, 30),
                        'total_carbs' => rand(50, 100),
                        'total_fat' => rand(10, 25),
                        'total_fiber' => rand(5, 15),
                        'total_sodium' => rand(500, 1500),
                        'total_sugar' => rand(10, 40),
                        'compliance_status' => ['compliant', 'warning', 'non_compliant'][rand(0, 2)],
                        'validated_by' => rand(0, 1) ? 1 : null,
                        'validated_at' => rand(0, 1) ? Carbon::now()->subDays(rand(0, 7)) : null,
                    ]
                );
            }
        }
    }

    private function createPurchaseOrders($suppliers, $rawMaterials)
    {
        $purchaseOrders = [];
        $suppliersArray = $suppliers->toArray();
        $rawMaterialsArray = $rawMaterials->toArray();
        
        // Get admin user for created_by
        $admin = User::where('email', 'admin@sppg.test')->first();
        
        // Get existing PO numbers for today to avoid duplicates
        $today = Carbon::now()->format('Ymd');
        $existingPONumbers = PurchaseOrder::where('po_number', 'like', "PO-{$today}-%")
            ->pluck('po_number')
            ->toArray();
        
        // Extract the highest number from existing PO numbers
        $maxNumber = 0;
        if (!empty($existingPONumbers)) {
            $numbers = array_map(function($poNumber) {
                $parts = explode('-', $poNumber);
                return isset($parts[2]) ? (int) $parts[2] : 0;
            }, $existingPONumbers);
            $maxNumber = max($numbers);
        }
        
        for ($i = 0; $i < 5; $i++) {
            $supplier = is_array($suppliersArray[0]) ? Supplier::find($suppliersArray[array_rand($suppliersArray)]['id']) : $suppliers->random();
            $poDate = Carbon::now()->subDays(rand(0, 14));
            
            // Generate unique PO number
            $poNumber = 'PO-' . $today . '-' . str_pad($maxNumber + $i + 1, 3, '0', STR_PAD_LEFT);
            
            $po = PurchaseOrder::updateOrCreate(
                ['po_number' => $poNumber],
                [
                    'type' => ['daily', 'weekly'][rand(0, 1)],
                    'supplier_id' => $supplier->id,
                    'order_date' => $poDate,
                    'target_date' => $poDate->copy()->addDays($supplier->lead_time_days ?? 2),
                    'status' => ['draft', 'sent', 'confirmed', 'completed', 'cancelled'][rand(0, 4)],
                    'created_by' => $admin->id ?? null,
                    'notes' => 'Purchase order untuk ' . $supplier->name,
                ]
            );
            
            // Add PO items
            $selectedMaterials = is_array($rawMaterialsArray[0]) 
                ? collect($rawMaterialsArray)->random(rand(3, min(8, count($rawMaterialsArray))))
                : $rawMaterials->random(rand(3, min(8, $rawMaterials->count())));
            
            foreach ($selectedMaterials as $material) {
                $materialId = is_object($material) ? $material->id : $material['id'];
                $materialModel = is_object($material) ? $material : RawMaterial::find($materialId);
                $quantity = rand(10, 50);
                $estimatedPrice = rand(5000, 50000);
                
                PoItem::create([
                    'purchase_order_id' => $po->id,
                    'raw_material_id' => $materialModel->id,
                    'quantity' => $quantity,
                    'unit' => $materialModel->unit ?? 'kg',
                    'estimated_price' => $estimatedPrice,
                    'notes' => 'PO item untuk ' . $materialModel->name,
                ]);
            }
            
            $purchaseOrders[] = $po;
        }
        
        return $purchaseOrders;
    }

    private function createPurchases($suppliers, $rawMaterials)
    {
        $purchases = [];
        $suppliersArray = $suppliers->toArray();
        $rawMaterialsArray = $rawMaterials->toArray();
        
        // Get existing purchase numbers to avoid duplicates
        $existingPurchaseNumbers = Purchase::pluck('purchase_number')->toArray();
        $purchaseCounter = 0;
        if (!empty($existingPurchaseNumbers)) {
            $numbers = [];
            foreach ($existingPurchaseNumbers as $purchaseNumber) {
                if (preg_match('/PUR-(\d{8})-(\d+)/', $purchaseNumber, $matches)) {
                    $numbers[] = (int) $matches[2];
                }
            }
            if (!empty($numbers)) {
                $purchaseCounter = max($numbers);
            }
        }
        
        for ($i = 0; $i < 10; $i++) {
            $supplier = is_array($suppliersArray[0]) ? Supplier::find($suppliersArray[array_rand($suppliersArray)]['id']) : $suppliers->random();
            $purchaseDate = Carbon::now()->subDays(rand(0, 30));
            
            $purchaseNumber = 'PUR-' . $purchaseDate->format('Ymd') . '-' . str_pad($purchaseCounter + $i + 1, 3, '0', STR_PAD_LEFT);
            
            $purchase = Purchase::updateOrCreate(
                ['purchase_number' => $purchaseNumber],
                [
                    'supplier_id' => $supplier->id,
                    'purchase_date' => $purchaseDate,
                    'status' => ['draft', 'completed'][rand(0, 1)],
                    'notes' => 'Pembelian dari ' . $supplier->name,
                ]
            );
            
            // Add purchase items
            $selectedMaterials = is_array($rawMaterialsArray[0])
                ? collect($rawMaterialsArray)->random(rand(3, min(10, count($rawMaterialsArray))))
                : $rawMaterials->random(rand(3, min(10, $rawMaterials->count())));
            $totalAmount = 0;
            
            foreach ($selectedMaterials as $material) {
                $materialId = is_object($material) ? $material->id : $material['id'];
                $materialModel = is_object($material) ? $material : RawMaterial::find($materialId);
                $quantity = rand(5, 30);
                $unitPrice = rand(5000, 50000);
                $totalPrice = $quantity * $unitPrice;
                $totalAmount += $totalPrice;
                
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'raw_material_id' => $materialModel->id,
                    'quantity' => $quantity,
                    'unit' => $materialModel->unit ?? 'kg',
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                    'notes' => 'Purchase item untuk ' . $materialModel->name,
                ]);
                
                // Update stock
                $materialModel->increment('current_stock', $quantity);
            }
            
            $purchase->update(['total_amount' => $totalAmount]);
            $purchases[] = $purchase;
        }
        
        return $purchases;
    }

    private function createInvoices($purchases, $suppliers)
    {
        $invoices = [];
        $purchasesArray = $purchases->toArray();
        
        // Get existing invoice numbers to avoid duplicates
        $existingInvoiceNumbers = Invoice::pluck('invoice_number')->toArray();
        $invoiceCounter = 0;
        if (!empty($existingInvoiceNumbers)) {
            $numbers = [];
            foreach ($existingInvoiceNumbers as $invoiceNumber) {
                if (preg_match('/INV-(\d{8})-(\d+)/', $invoiceNumber, $matches)) {
                    $numbers[] = (int) $matches[2];
                }
            }
            if (!empty($numbers)) {
                $invoiceCounter = max($numbers);
            }
        }
        
        foreach ($purchasesArray as $purchaseData) {
            $purchase = is_object($purchaseData) ? $purchaseData : Purchase::find($purchaseData['id']);
            if (rand(0, 1)) {
                // Get admin user for created_by
                $admin = User::where('email', 'admin@sppg.test')->first();
                
                // Check if invoice already exists for this purchase
                $existingInvoice = Invoice::where('purchase_id', $purchase->id)->first();
                if ($existingInvoice) {
                    $invoices[] = $existingInvoice;
                    continue;
                }
                
                $invoiceNumber = 'INV-' . $purchase->purchase_date->format('Ymd') . '-' . str_pad($invoiceCounter + 1, 3, '0', STR_PAD_LEFT);
                $invoiceCounter++;
                
                $invoice = Invoice::updateOrCreate(
                    ['invoice_number' => $invoiceNumber],
                    [
                        'supplier_id' => $purchase->supplier_id,
                        'purchase_id' => $purchase->id,
                        'invoice_date' => $purchase->purchase_date->copy()->addDays(rand(1, 3)),
                        'due_date' => $purchase->purchase_date->copy()->addDays(rand(7, 14)),
                        'status' => ['draft', 'sent', 'paid', 'overdue', 'cancelled'][rand(0, 4)],
                        'total_amount' => $purchase->total_amount,
                        'paid_amount' => rand(0, 1) && $purchase->total_amount > 0 ? rand(0, (int)$purchase->total_amount) : 0,
                        'created_by' => $admin->id ?? null,
                        'price_difference_notes' => rand(0, 1) ? 'Catatan selisih harga untuk invoice ' . $purchase->purchase_number : null,
                        'usage_difference_notes' => rand(0, 1) ? 'Catatan selisih pemakaian untuk invoice ' . $purchase->purchase_number : null,
                    ]
                );
                
                // Copy purchase items to invoice items
                foreach ($purchase->items as $item) {
                    InvoiceItem::create([
                        'invoice_id' => $invoice->id,
                        'raw_material_id' => $item->raw_material_id,
                        'quantity' => $item->quantity,
                        'unit' => $item->unit ?? 'kg',
                        'unit_price' => $item->unit_price,
                        'total_price' => $item->total_price,
                    ]);
                }
                
                $invoices[] = $invoice;
            }
        }
        
        return $invoices;
    }

    private function createStockMovements($purchases, $rawMaterials)
    {
        $purchasesArray = $purchases->toArray();
        $rawMaterialsArray = $rawMaterials->toArray();
        $admin = User::where('email', 'admin@sppg.test')->first();
        
        foreach ($purchasesArray as $purchaseData) {
            $purchase = is_object($purchaseData) ? $purchaseData : Purchase::find($purchaseData['id']);
            if (!$purchase) continue;
            
            foreach ($purchase->items as $item) {
                $rawMaterial = RawMaterial::find($item->raw_material_id);
                if (!$rawMaterial) continue;
                
                StockMovement::create([
                    'raw_material_id' => $item->raw_material_id,
                    'type' => 'in',
                    'quantity' => $item->quantity,
                    'unit' => $item->unit ?? $rawMaterial->unit ?? 'kg',
                    'source' => 'purchase',
                    'reference_type' => Purchase::class,
                    'reference_id' => $purchase->id,
                    'notes' => 'Stock masuk dari purchase ' . $purchase->purchase_number,
                    'created_by' => $admin->id ?? null,
                    'created_at' => $purchase->purchase_date,
                ]);
            }
        }
        
        // Add some stock out movements (usage)
        for ($i = 0; $i < 20; $i++) {
            $material = is_array($rawMaterialsArray[0]) 
                ? RawMaterial::find($rawMaterialsArray[array_rand($rawMaterialsArray)]['id'])
                : $rawMaterials->random();
            if (!$material) continue;
            
            $quantity = rand(1, 10);
            
            StockMovement::create([
                'raw_material_id' => $material->id,
                'type' => 'out',
                'quantity' => $quantity,
                'unit' => $material->unit ?? 'kg',
                'source' => 'usage',
                'reference_type' => 'cooking',
                'reference_id' => rand(1, 100),
                'notes' => 'Penggunaan untuk masak',
                'created_by' => $admin->id ?? null,
                'created_at' => Carbon::now()->subDays(rand(0, 30)),
            ]);
            
            $material->decrement('current_stock', $quantity);
        }
    }

    private function createDailyCookingRecords($menuItems, $admin)
    {
        $menuItemsArray = $menuItems->toArray();
        
        for ($i = 0; $i < 15; $i++) {
            $menuItem = is_array($menuItemsArray[0])
                ? MenuItem::find($menuItemsArray[array_rand($menuItemsArray)]['id'])
                : $menuItems->random();
            $cookingDate = Carbon::now()->subDays(rand(0, 14));
            
            DailyCookingRecord::create([
                'cooking_date' => $cookingDate,
                'menu_item_id' => $menuItem->id,
                'planned_portions' => $menuItem->portions,
                'actual_portions' => $menuItem->portions + rand(-10, 10),
                'remaining_portions' => rand(0, 5),
                'notes' => 'Cooking record untuk ' . $menuItem->dish_name,
                'created_by' => $admin->id,
            ]);
        }
    }

    private function createBreakLossRecords($rawMaterials, $admin)
    {
        $rawMaterialsArray = $rawMaterials->toArray();
        
        for ($i = 0; $i < 10; $i++) {
            $material = is_array($rawMaterialsArray[0])
                ? RawMaterial::find($rawMaterialsArray[array_rand($rawMaterialsArray)]['id'])
                : $rawMaterials->random();
            $recordDate = Carbon::now()->subDays(rand(0, 30));
            
            $quantity = rand(1, 5);
            $type = ['break', 'loss', 'expired', 'damaged'][rand(0, 3)];
            
            BreakLossRecord::create([
                'raw_material_id' => $material->id,
                'record_date' => $recordDate,
                'quantity' => $quantity,
                'unit' => $material->unit ?? 'kg',
                'type' => $type,
                'estimated_value' => rand(5000, 50000) * $quantity,
                'reason' => 'Alasan ' . $type . ' untuk ' . $material->name,
                'created_by' => $admin->id,
            ]);
        }
    }

    private function createDailyBalances($purchases, $invoices)
    {
        // Delete existing daily balances first to avoid duplicates
        DailyBalance::where('balance_date', '>=', Carbon::now()->subDays(30)->format('Y-m-d'))->delete();
        
        $openingBalance = 5000000; // Starting balance
        $purchasesArray = $purchases->toArray();
        $invoicesArray = $invoices->toArray();
        
        for ($i = 0; $i < 30; $i++) {
            $date = Carbon::now()->subDays(30 - $i)->format('Y-m-d');
            $dateCarbon = Carbon::parse($date);
            $income = 0;
            $expense = 0;
            
            // Calculate income from billings (simplified)
            $income = rand(100000, 500000);
            
            // Calculate expense from purchases and invoices
            foreach ($purchasesArray as $purchaseData) {
                $purchase = is_object($purchaseData) ? $purchaseData : Purchase::find($purchaseData['id'] ?? $purchaseData);
                if ($purchase && Carbon::parse($purchase->purchase_date)->format('Y-m-d') === $date) {
                    $expense += $purchase->total_amount ?? 0;
                }
            }
            
            foreach ($invoicesArray as $invoiceData) {
                $invoice = is_object($invoiceData) ? $invoiceData : Invoice::find($invoiceData['id'] ?? $invoiceData);
                if ($invoice && Carbon::parse($invoice->invoice_date)->format('Y-m-d') === $date && $invoice->status === 'paid') {
                    $expense += $invoice->total_amount ?? 0;
                }
            }
            
            $closingBalance = $openingBalance + $income - $expense;
            
            DailyBalance::updateOrCreate(
                ['balance_date' => $date],
                [
                    'opening_balance' => $openingBalance,
                    'income' => $income,
                    'expense' => $expense,
                    'closing_balance' => $closingBalance,
                    'notes' => 'Neraca harian tanggal ' . $dateCarbon->format('d M Y'),
                ]
            );
            
            $openingBalance = $closingBalance;
        }
    }

    private function createBillings($institutions, $menuItems)
    {
        $institutionsArray = $institutions->toArray();
        $menuItemsArray = $menuItems->toArray();
        
        $admin = User::where('email', 'admin@sppg.test')->first();
        $today = Carbon::now()->format('Ymd');
        
        foreach ($institutionsArray as $institutionData) {
            $institution = is_object($institutionData) ? $institutionData : Institution::find($institutionData['id']);
            if (!$institution) continue;
            
            $billingDate = Carbon::now()->subDays(rand(0, 7));
            $periodStart = $billingDate->copy()->subDays(7);
            $periodEnd = $billingDate->copy();
            
            // Generate unique billing number
            $billingNumber = 'BIL-' . $today . '-' . $institution->code;
            
            // Check if billing already exists for this institution and period
            $existingBilling = Billing::where('institution_id', $institution->id)
                ->where('period_start', $periodStart)
                ->where('period_end', $periodEnd)
                ->first();
            
            if ($existingBilling) {
                continue; // Skip if billing already exists for this period
            }
            
            // If billing number exists but different period, add suffix
            $counter = 1;
            while (Billing::where('billing_number', $billingNumber)->exists()) {
                $billingNumber = 'BIL-' . $today . '-' . $institution->code . '-' . str_pad($counter, 2, '0', STR_PAD_LEFT);
                $counter++;
            }
            
            $billing = Billing::updateOrCreate(
                ['billing_number' => $billingNumber],
                [
                    'institution_id' => $institution->id,
                    'billing_date' => $billingDate,
                    'due_date' => $billingDate->copy()->addDays(rand(7, 14)),
                    'period_start' => $periodStart,
                    'period_end' => $periodEnd,
                    'status' => ['draft', 'sent', 'paid', 'overdue', 'cancelled'][rand(0, 4)],
                    'total_amount' => 0,
                    'paid_amount' => 0,
                    'created_by' => $admin->id ?? null,
                    'notes' => 'Billing untuk ' . $institution->name,
                ]
            );
            
            $totalAmount = 0;
            $selectedMenuItems = is_array($menuItemsArray[0])
                ? collect($menuItemsArray)->random(rand(3, min(8, count($menuItemsArray))))
                : $menuItems->random(rand(3, min(8, $menuItems->count())));
            
            foreach ($selectedMenuItems as $menuItem) {
                $menuItemId = is_object($menuItem) ? $menuItem->id : $menuItem['id'];
                $menuItemModel = is_object($menuItem) ? $menuItem : MenuItem::find($menuItemId);
                if (!$menuItemModel) continue;
                
                $portions = rand(50, 100);
                $pricePerPortion = rand(5000, 15000);
                $totalPrice = $portions * $pricePerPortion;
                $totalAmount += $totalPrice;
                
                BillingItem::create([
                    'billing_id' => $billing->id,
                    'service_date' => $menuItemModel->date ?? $billing->billing_date,
                    'description' => $menuItemModel->dish_name ?? 'Menu ' . $menuItemModel->id,
                    'portions' => $portions,
                    'price_per_portion' => $pricePerPortion,
                    'total_price' => $totalPrice,
                ]);
            }
            
            $billing->update(['total_amount' => $totalAmount]);
        }
    }

    private function createShoppingLists($rawMaterials)
    {
        $rawMaterialsArray = $rawMaterials->toArray();
        
        // Get existing purchase IDs to use valid foreign keys
        $existingPurchaseIds = Purchase::pluck('id')->toArray();
        
        for ($i = 0; $i < 7; $i++) {
            $date = Carbon::now()->addDays($i);
            $material = is_array($rawMaterialsArray[0])
                ? RawMaterial::find($rawMaterialsArray[array_rand($rawMaterialsArray)]['id'])
                : $rawMaterials->random();
            if (!$material) continue;
            
            $isPurchased = $i < 3 && count($existingPurchaseIds) > 0;
            $purchaseId = $isPurchased && count($existingPurchaseIds) > 0 
                ? $existingPurchaseIds[array_rand($existingPurchaseIds)] 
                : null;
            
            ShoppingList::create([
                'shopping_date' => $date,
                'raw_material_id' => $material->id,
                'required_quantity' => rand(10, 50),
                'unit' => $material->unit ?? 'kg',
                'status' => $isPurchased ? 'purchased' : 'pending',
                'purchase_id' => $purchaseId,
                'purchased_date' => $isPurchased ? Carbon::now()->subDays(rand(0, 2)) : null,
                'days_ahead' => $i,
            ]);
        }
    }

    private function createFoundationStocks($rawMaterials)
    {
        $rawMaterialsArray = $rawMaterials->toArray();
        $selectedMaterials = is_array($rawMaterialsArray[0])
            ? collect($rawMaterialsArray)->random(min(5, count($rawMaterialsArray)))
            : $rawMaterials->random(min(5, $rawMaterials->count()));
        
        $admin = User::where('email', 'admin@sppg.test')->first();
        
        foreach ($selectedMaterials as $material) {
            $materialId = is_object($material) ? $material->id : $material['id'];
            $materialModel = is_object($material) ? $material : RawMaterial::find($materialId);
            if (!$materialModel) continue;
            
            FoundationStock::create([
                'raw_material_id' => $materialModel->id,
                'quantity' => rand(10, 30),
                'unit' => $materialModel->unit ?? 'kg',
                'purchase_date' => Carbon::now()->subDays(rand(0, 7)),
                'unit_price' => rand(5000, 50000),
                'notes' => 'Stok yayasan untuk ' . $materialModel->name,
                'created_by' => $admin->id ?? null,
            ]);
        }
    }

    private function createSupplierPriceQueries($suppliers, $rawMaterials)
    {
        $suppliersArray = $suppliers->toArray();
        $rawMaterialsArray = $rawMaterials->toArray();
        
        // Get supplier contacts for valid foreign keys
        $supplierContacts = SupplierContact::pluck('id')->toArray();
        
        for ($i = 0; $i < 10; $i++) {
            $supplier = is_array($suppliersArray[0])
                ? Supplier::find($suppliersArray[array_rand($suppliersArray)]['id'])
                : $suppliers->random();
            if (!$supplier) continue;
            
            $material = is_array($rawMaterialsArray[0])
                ? RawMaterial::find($rawMaterialsArray[array_rand($rawMaterialsArray)]['id'])
                : $rawMaterials->random();
            if (!$material) continue;
            
            $status = ['pending', 'contacted', 'responded', 'failed'][rand(0, 3)];
            $isResponded = in_array($status, ['responded', 'failed']);
            $contactedAt = in_array($status, ['contacted', 'responded', 'failed']) 
                ? Carbon::now()->subDays(rand(0, 7)) 
                : null;
            $respondedAt = $isResponded 
                ? ($contactedAt ? $contactedAt->copy()->addHours(rand(1, 24)) : Carbon::now()->subDays(rand(0, 3))) 
                : null;
            
            SupplierPriceQuery::create([
                'supplier_id' => $supplier->id,
                'supplier_contact_id' => count($supplierContacts) > 0 ? $supplierContacts[array_rand($supplierContacts)] : null,
                'raw_material_id' => $material->id,
                'status' => $status,
                'quoted_price' => $isResponded ? rand(5000, 50000) : null,
                'quoted_stock' => $isResponded ? rand(10, 100) : null,
                'response_notes' => $isResponded ? 'Response notes untuk query ' . $material->name : null,
                'contacted_at' => $contactedAt,
                'responded_at' => $respondedAt,
                'recommendation' => $isResponded && rand(0, 1) ? 'Rekomendasi untuk ' . $material->name : null,
            ]);
        }
    }

    private function createApprovals($invoices, $purchases, $admin)
    {
        $invoicesArray = $invoices->toArray();
        $purchasesArray = $purchases->toArray();
        
        // Approve some invoices
        $selectedInvoices = is_array($invoicesArray[0])
            ? collect($invoicesArray)->random(min(5, count($invoicesArray)))
            : $invoices->random(min(5, $invoices->count()));
        
        foreach ($selectedInvoices as $invoiceData) {
            $invoice = is_object($invoiceData) ? $invoiceData : Invoice::find($invoiceData['id'] ?? $invoiceData);
            if (!$invoice) continue;
            
            $status = ['pending', 'approved', 'rejected', 'cancelled'][rand(0, 3)];
            $isApproved = $status === 'approved';
            $isRejected = $status === 'rejected';
            $requestedAt = Carbon::now()->subDays(rand(0, 7));
            $approvedAt = ($isApproved || $isRejected) ? $requestedAt->copy()->addHours(rand(1, 24)) : null;
            
            Approval::create([
                'approvable_type' => Invoice::class,
                'approvable_id' => $invoice->id,
                'type' => 'invoice',
                'status' => $status,
                'amount' => $invoice->total_amount ?? 0,
                'request_notes' => 'Approval untuk invoice ' . $invoice->invoice_number,
                'rejection_reason' => $isRejected ? 'Alasan penolakan untuk invoice ' . $invoice->invoice_number : null,
                'requested_by' => $admin->id,
                'approved_by' => ($isApproved || $isRejected) ? $admin->id : null,
                'requested_at' => $requestedAt,
                'approved_at' => $approvedAt,
            ]);
        }
        
        // Approve some purchases
        $selectedPurchases = is_array($purchasesArray[0])
            ? collect($purchasesArray)->random(min(5, count($purchasesArray)))
            : $purchases->random(min(5, $purchases->count()));
        
        foreach ($selectedPurchases as $purchaseData) {
            $purchase = is_object($purchaseData) ? $purchaseData : Purchase::find($purchaseData['id'] ?? $purchaseData);
            if (!$purchase) continue;
            
            $status = ['pending', 'approved', 'rejected', 'cancelled'][rand(0, 3)];
            $isApproved = $status === 'approved';
            $isRejected = $status === 'rejected';
            $requestedAt = Carbon::now()->subDays(rand(0, 7));
            $approvedAt = ($isApproved || $isRejected) ? $requestedAt->copy()->addHours(rand(1, 24)) : null;
            
            Approval::create([
                'approvable_type' => Purchase::class,
                'approvable_id' => $purchase->id,
                'type' => 'purchase',
                'status' => $status,
                'amount' => $purchase->total_amount ?? 0,
                'request_notes' => 'Approval untuk purchase ' . $purchase->purchase_number,
                'rejection_reason' => $isRejected ? 'Alasan penolakan untuk purchase ' . $purchase->purchase_number : null,
                'requested_by' => $admin->id,
                'approved_by' => ($isApproved || $isRejected) ? $admin->id : null,
                'requested_at' => $requestedAt,
                'approved_at' => $approvedAt,
            ]);
        }
    }

    private function createNotifications($admin)
    {
        $notifications = [
            ['title' => 'Stok Rendah', 'message' => 'Beras Premium stok rendah', 'type' => 'stock_reminder', 'priority' => 'high'],
            ['title' => 'Invoice Jatuh Tempo', 'message' => 'Invoice INV-001 sudah jatuh tempo', 'type' => 'invoice_due', 'priority' => 'urgent'],
            ['title' => 'PO Baru', 'message' => 'Purchase Order baru dari PT Sumber Pangan', 'type' => 'approval_request', 'priority' => 'medium'],
            ['title' => 'Menu Perlu Validasi', 'message' => 'Menu Nasi Goreng perlu divalidasi', 'type' => 'menu_validation', 'priority' => 'medium'],
        ];
        
        foreach ($notifications as $notif) {
            $status = ['pending', 'sent', 'read', 'failed'][rand(0, 3)];
            $isRead = $status === 'read';
            $isSent = in_array($status, ['sent', 'read']);
            
            Notification::create([
                'type' => $notif['type'],
                'title' => $notif['title'],
                'message' => $notif['message'],
                'priority' => $notif['priority'] ?? 'medium',
                'channel' => ['dashboard', 'whatsapp', 'email', 'all'][rand(0, 3)],
                'user_id' => $admin->id,
                'role_id' => null,
                'metadata' => json_encode(['source' => 'system']),
                'status' => $status,
                'sent_at' => $isSent ? Carbon::now()->subDays(rand(0, 7)) : null,
                'read_at' => $isRead ? Carbon::now()->subDays(rand(0, 3)) : null,
                'created_at' => Carbon::now()->subDays(rand(0, 7)),
            ]);
        }
    }

    private function createAIPredictions($rawMaterials)
    {
        $rawMaterialsArray = $rawMaterials->toArray();
        $selectedMaterials = is_array($rawMaterialsArray[0])
            ? collect($rawMaterialsArray)->random(min(5, count($rawMaterialsArray)))
            : $rawMaterials->random(min(5, $rawMaterials->count()));
        
        foreach ($selectedMaterials as $material) {
            $materialId = is_object($material) ? $material->id : $material['id'];
            $materialModel = is_object($material) ? $material : RawMaterial::find($materialId);
            $admin = User::where('email', 'admin@sppg.test')->first();
            $status = ['pending', 'active', 'expired', 'validated'][rand(0, 3)];
            $isValidated = $status === 'validated';
            
            AIPrediction::create([
                'type' => 'stock_depletion',
                'raw_material_id' => $materialModel->id,
                'prediction_date' => Carbon::now()->addDays(rand(5, 15)),
                'predicted_value' => rand(0, 10),
                'predicted_unit' => $materialModel->unit ?? 'kg',
                'confidence_score' => rand(70, 95),
                'input_data' => json_encode(['historical_stock' => $materialModel->current_stock]),
                'model_parameters' => json_encode(['model' => 'linear_regression']),
                'status' => $status,
                'validated_by' => $isValidated ? $admin->id : null,
                'validated_at' => $isValidated ? Carbon::now()->subDays(rand(0, 3)) : null,
                'validation_notes' => $isValidated ? 'Validasi prediksi untuk ' . $materialModel->name : null,
                'created_at' => Carbon::now()->subDays(rand(0, 7)),
            ]);
        }
    }

    private function createAIRecommendations($rawMaterials, $menuItems)
    {
        $rawMaterialsArray = $rawMaterials->toArray();
        $menuItemsArray = $menuItems->toArray();
        $menus = Menu::pluck('id')->toArray();
        $suppliers = Supplier::pluck('id')->toArray();
        
        $admin = User::where('email', 'admin@sppg.test')->first();
        
        for ($i = 0; $i < 5; $i++) {
            $type = ['purchase_quantity', 'menu_optimization', 'cost_optimization', 'supplier_selection'][rand(0, 3)];
            $status = ['pending', 'accepted', 'rejected', 'implemented'][rand(0, 3)];
            $isAccepted = $status === 'accepted';
            
            $rawMaterialId = null;
            $menuId = null;
            $supplierId = null;
            
            if ($type === 'purchase_quantity' || $type === 'supplier_selection') {
                $material = is_array($rawMaterialsArray[0])
                    ? RawMaterial::find($rawMaterialsArray[array_rand($rawMaterialsArray)]['id'])
                    : $rawMaterials->random();
                $rawMaterialId = $material->id ?? null;
                if ($type === 'supplier_selection' && count($suppliers) > 0) {
                    $supplierId = $suppliers[array_rand($suppliers)];
                }
            } elseif ($type === 'menu_optimization' && count($menus) > 0) {
                $menuId = $menus[array_rand($menus)];
            }
            
            AIRecommendation::create([
                'type' => $type,
                'raw_material_id' => $rawMaterialId,
                'menu_id' => $menuId,
                'supplier_id' => $supplierId,
                'recommendation' => 'Rekomendasi AI untuk ' . $type,
                'recommendation_data' => json_encode(['detail' => 'Data rekomendasi untuk ' . $type]),
                'expected_benefit' => rand(100000, 1000000),
                'confidence_score' => rand(70, 95),
                'status' => $status,
                'accepted_by' => $isAccepted ? $admin->id : null,
                'accepted_at' => $isAccepted ? Carbon::now()->subDays(rand(0, 3)) : null,
                'rejection_reason' => $status === 'rejected' ? 'Alasan penolakan rekomendasi' : null,
                'created_at' => Carbon::now()->subDays(rand(0, 7)),
            ]);
        }
    }

    private function createAnomalyAlerts($rawMaterials, $invoices)
    {
        $rawMaterialsArray = $rawMaterials->toArray();
        $invoicesArray = $invoices->toArray();
        $purchases = Purchase::pluck('id')->toArray();
        
        $admin = User::where('email', 'admin@sppg.test')->first();
        
        for ($i = 0; $i < 5; $i++) {
            $type = ['price_spike', 'consumption_anomaly', 'waste_detected', 'cost_anomaly'][rand(0, 3)];
            $material = is_array($rawMaterialsArray[0])
                ? RawMaterial::find($rawMaterialsArray[array_rand($rawMaterialsArray)]['id'])
                : $rawMaterials->random();
            if (!$material) continue;
            
            $status = ['active', 'acknowledged', 'resolved', 'false_positive'][rand(0, 3)];
            $isAcknowledged = in_array($status, ['acknowledged', 'resolved']);
            $detectedAt = Carbon::now()->subDays(rand(0, 7));
            
            $invoiceId = null;
            $purchaseId = null;
            
            if ($type === 'price_spike' && count($invoicesArray) > 0) {
                $invoice = is_object($invoicesArray[array_rand($invoicesArray)]) 
                    ? $invoicesArray[array_rand($invoicesArray)]
                    : Invoice::find($invoicesArray[array_rand($invoicesArray)]['id'] ?? $invoicesArray[array_rand($invoicesArray)]);
                $invoiceId = $invoice->id ?? null;
            } elseif ($type === 'cost_anomaly' && count($purchases) > 0) {
                $purchaseId = $purchases[array_rand($purchases)];
            }
            
            AnomalyAlert::create([
                'type' => $type,
                'title' => 'Anomali: ' . $type . ' - ' . $material->name,
                'description' => 'Anomali terdeteksi pada ' . $material->name . ' dengan tipe ' . $type,
                'severity' => ['low', 'medium', 'high', 'critical'][rand(0, 3)],
                'raw_material_id' => $material->id,
                'invoice_id' => $invoiceId,
                'purchase_id' => $purchaseId,
                'anomaly_data' => json_encode(['value' => rand(100, 1000), 'threshold' => rand(50, 500)]),
                'comparison_data' => json_encode(['previous' => rand(50, 200), 'current' => rand(200, 500)]),
                'status' => $status,
                'acknowledged_by' => $isAcknowledged ? $admin->id : null,
                'acknowledged_at' => $isAcknowledged ? $detectedAt->copy()->addHours(rand(1, 24)) : null,
                'resolution_notes' => $status === 'resolved' ? 'Anomali telah diselesaikan' : null,
                'created_at' => $detectedAt,
            ]);
        }
    }

    private function displaySummary()
    {
        $this->command->info('');
        $this->command->info('📊 Data Summary:');
        $this->command->info('  - Raw Materials: ' . RawMaterial::count());
        $this->command->info('  - Suppliers: ' . Supplier::count());
        $this->command->info('  - Supplier Contacts: ' . SupplierContact::count());
        $this->command->info('  - Institutions: ' . Institution::count());
        $this->command->info('  - Beneficiaries: ' . Beneficiary::count());
        $this->command->info('  - Nutrition Standards: ' . NutritionStandard::count());
        $this->command->info('  - Menus: ' . Menu::count());
        $this->command->info('  - Menu Items: ' . MenuItem::count());
        $this->command->info('  - Menu Nutrition Analysis: ' . MenuNutritionAnalysis::count());
        $this->command->info('  - Purchase Orders: ' . PurchaseOrder::count());
        $this->command->info('  - Purchases: ' . Purchase::count());
        $this->command->info('  - Invoices: ' . Invoice::count());
        $this->command->info('  - Stock Movements: ' . StockMovement::count());
        $this->command->info('  - Daily Cooking Records: ' . DailyCookingRecord::count());
        $this->command->info('  - Break Loss Records: ' . BreakLossRecord::count());
        $this->command->info('  - Daily Balances: ' . DailyBalance::count());
        $this->command->info('  - Billings: ' . Billing::count());
        $this->command->info('  - Shopping Lists: ' . ShoppingList::count());
        $this->command->info('  - Foundation Stocks: ' . FoundationStock::count());
        $this->command->info('  - Supplier Price Queries: ' . SupplierPriceQuery::count());
        $this->command->info('  - Approvals: ' . Approval::count());
        $this->command->info('  - Notifications: ' . Notification::count());
        $this->command->info('  - AI Predictions: ' . AIPrediction::count());
        $this->command->info('  - AI Recommendations: ' . AIRecommendation::count());
        $this->command->info('  - Anomaly Alerts: ' . AnomalyAlert::count());
        $this->command->info('');
        $this->command->info('✅ All dummy data created successfully!');
    }
}
