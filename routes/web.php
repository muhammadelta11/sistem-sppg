<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\DailyCookingController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\ShoppingListController;
use App\Http\Controllers\DailyBalanceController;

// CSRF Token Route (must be before auth routes)
Route::get('/api/csrf-token', function () {
    return response()->json(['token' => csrf_token()]);
});

// Auth Routes
Route::prefix('api/auth')->group(function () {
    Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);
    Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->middleware('auth');
    Route::get('/user', [\App\Http\Controllers\AuthController::class, 'user'])->middleware('auth');
});

Route::prefix('api')->middleware('auth')->group(function () {

    // Shopping List Routes
    Route::prefix('shopping-lists')->group(function () {
        Route::get('/', [ShoppingListController::class, 'index']);
        Route::post('/generate', [ShoppingListController::class, 'generate'])->middleware('role:admin,admin-sppg');
    });

    // Purchase Routes
    Route::prefix('purchases')->group(function () {
        Route::get('/', [PurchaseController::class, 'index']);
        Route::post('/', [PurchaseController::class, 'store']);
        Route::post('/process-ocr', [PurchaseController::class, 'processOCR']);
        Route::get('/{purchase}', [PurchaseController::class, 'show']);
        Route::put('/{purchase}', [PurchaseController::class, 'update']);
        Route::delete('/{purchase}', [PurchaseController::class, 'destroy']);
    });

    // Daily Cooking Routes
    Route::prefix('daily-cooking')->group(function () {
        Route::get('/', [DailyCookingController::class, 'index']);
        Route::post('/', [DailyCookingController::class, 'store']);
        Route::put('/{dailyCookingRecord}', [DailyCookingController::class, 'update']);
        Route::delete('/{dailyCookingRecord}', [DailyCookingController::class, 'destroy']);
    });

    // Evaluation Routes
    Route::prefix('evaluations')->group(function () {
        Route::get('/remaining-portions', [EvaluationController::class, 'remainingPortions']);
        Route::get('/material-efficiency', [EvaluationController::class, 'materialEfficiency']);
        Route::get('/break-loss', [EvaluationController::class, 'breakLoss']);
    });

    // Daily Balance Routes
    Route::prefix('daily-balance')->group(function () {
        Route::get('/realtime', [DailyBalanceController::class, 'realTime']);
        Route::get('/history', [DailyBalanceController::class, 'history']);
        Route::get('/', [DailyBalanceController::class, 'show']);
        Route::post('/set-opening-balance', [DailyBalanceController::class, 'setOpeningBalance'])->middleware('role:admin,admin-sppg,keuangan');
    });

    // Supplier Routes
    Route::prefix('suppliers')->group(function () {
        Route::get('/', [\App\Http\Controllers\SupplierController::class, 'index']);
        Route::post('/', [\App\Http\Controllers\SupplierController::class, 'store'])->middleware('role:admin,admin-sppg');
        Route::get('/{supplier}', [\App\Http\Controllers\SupplierController::class, 'show']);
        Route::put('/{supplier}', [\App\Http\Controllers\SupplierController::class, 'update'])->middleware('role:admin,admin-sppg');
        Route::delete('/{supplier}', [\App\Http\Controllers\SupplierController::class, 'destroy'])->middleware('role:admin,admin-sppg');
    });

    // Invoice Routes
    Route::prefix('invoices')->group(function () {
        Route::get('/', [\App\Http\Controllers\InvoiceController::class, 'index']);
        Route::get('/{invoice}', [\App\Http\Controllers\InvoiceController::class, 'show']);
        Route::post('/{invoice}/pay', [\App\Http\Controllers\InvoiceController::class, 'markAsPaid'])
            ->middleware('role:keuangan,admin,admin-sppg');
    });

    // Purchase Order Routes
    Route::prefix('purchase-orders')->group(function () {
        Route::get('/', [\App\Http\Controllers\PurchaseOrderController::class, 'index']);
        Route::get('/{purchaseOrder}', [\App\Http\Controllers\PurchaseOrderController::class, 'show']);
        Route::post('/{purchaseOrder}/confirm', [\App\Http\Controllers\PurchaseOrderController::class, 'confirm'])
            ->middleware('role:supplier');
        Route::post('/{purchaseOrder}/reject', [\App\Http\Controllers\PurchaseOrderController::class, 'reject'])
            ->middleware('role:supplier');
    });

    // Supplier Price Query Routes
    Route::prefix('supplier-price-queries')->group(function () {
        Route::get('/', [\App\Http\Controllers\SupplierPriceQueryController::class, 'index']);
        Route::get('/{supplierPriceQuery}', [\App\Http\Controllers\SupplierPriceQueryController::class, 'show']);
        Route::post('/{supplierPriceQuery}/respond', [\App\Http\Controllers\SupplierPriceQueryController::class, 'respond'])
            ->middleware('role:supplier');
    });

    // Supplier Dashboard Routes
    Route::prefix('supplier')->middleware('role:supplier')->group(function () {
        Route::get('/statistics', [\App\Http\Controllers\SupplierDashboardController::class, 'statistics']);
    });

    // Stock Routes
    Route::prefix('stocks')->group(function () {
        Route::get('/', [\App\Http\Controllers\StockController::class, 'index']);
        Route::get('/{rawMaterial}', [\App\Http\Controllers\StockController::class, 'show']);
        Route::post('/foundation', [\App\Http\Controllers\StockController::class, 'addFoundationStock']);
    });

    // Break Loss Routes
    Route::prefix('break-loss')->group(function () {
        Route::get('/', [\App\Http\Controllers\BreakLossController::class, 'index']);
        Route::post('/', [\App\Http\Controllers\BreakLossController::class, 'store']);
        Route::put('/{breakLossRecord}', [\App\Http\Controllers\BreakLossController::class, 'update']);
        Route::delete('/{breakLossRecord}', [\App\Http\Controllers\BreakLossController::class, 'destroy']);
    });

    // Raw Material Routes
    Route::prefix('raw-materials')->group(function () {
        Route::get('/', [\App\Http\Controllers\RawMaterialController::class, 'index']);
        Route::post('/', [\App\Http\Controllers\RawMaterialController::class, 'store'])->middleware('role:admin,admin-sppg');
        Route::get('/{rawMaterial}', [\App\Http\Controllers\RawMaterialController::class, 'show']);
        Route::put('/{rawMaterial}', [\App\Http\Controllers\RawMaterialController::class, 'update'])->middleware('role:admin,admin-sppg');
        Route::delete('/{rawMaterial}', [\App\Http\Controllers\RawMaterialController::class, 'destroy'])->middleware('role:admin,admin-sppg');
    });

    // Menu Routes (Admin only)
    Route::prefix('menus')->middleware('role:admin,admin-sppg,ahli-gizi')->group(function () {
        Route::get('/', [\App\Http\Controllers\MenuController::class, 'index']);
        Route::post('/', [\App\Http\Controllers\MenuController::class, 'store']);
        Route::get('/{menu}', [\App\Http\Controllers\MenuController::class, 'show']);
        Route::put('/{menu}', [\App\Http\Controllers\MenuController::class, 'update']);
        Route::delete('/{menu}', [\App\Http\Controllers\MenuController::class, 'destroy']);
    });

    // Menu Item Routes (Admin only)
    Route::prefix('menu-items')->middleware('role:admin,admin-sppg,ahli-gizi')->group(function () {
        Route::get('/{menuItem}', [\App\Http\Controllers\MenuItemController::class, 'show']);
        Route::post('/', [\App\Http\Controllers\MenuItemController::class, 'store']);
        Route::put('/{menuItem}', [\App\Http\Controllers\MenuItemController::class, 'update']);
        Route::delete('/{menuItem}', [\App\Http\Controllers\MenuItemController::class, 'destroy']);
    });

    // Institution Routes (Admin only)
    Route::prefix('institutions')->middleware('role:admin,admin-sppg,sppi')->group(function () {
        Route::get('/', [\App\Http\Controllers\InstitutionController::class, 'index']);
        Route::post('/', [\App\Http\Controllers\InstitutionController::class, 'store']);
        Route::get('/{institution}', [\App\Http\Controllers\InstitutionController::class, 'show']);
        Route::put('/{institution}', [\App\Http\Controllers\InstitutionController::class, 'update']);
        Route::delete('/{institution}', [\App\Http\Controllers\InstitutionController::class, 'destroy']);
    });

    // Beneficiary Routes
    Route::prefix('beneficiaries')->group(function () {
        Route::get('/', [\App\Http\Controllers\BeneficiaryController::class, 'index']);
        Route::post('/', [\App\Http\Controllers\BeneficiaryController::class, 'store']);
        Route::get('/statistics', [\App\Http\Controllers\BeneficiaryController::class, 'statistics']);
        Route::get('/{beneficiary}', [\App\Http\Controllers\BeneficiaryController::class, 'show']);
        Route::put('/{beneficiary}', [\App\Http\Controllers\BeneficiaryController::class, 'update']);
        Route::delete('/{beneficiary}', [\App\Http\Controllers\BeneficiaryController::class, 'destroy']);
    });

    // Nutrition Routes (Ahli Gizi & Admin)
    Route::prefix('nutrition')->middleware('role:admin,admin-sppg,ahli-gizi')->group(function () {
        Route::get('/standards', [\App\Http\Controllers\NutritionController::class, 'getStandards']);
        Route::post('/standards', [\App\Http\Controllers\NutritionController::class, 'storeStandard']);
        Route::get('/analyses', [\App\Http\Controllers\NutritionController::class, 'getAnalyses']);
        Route::post('/analyze/{menuItem}', [\App\Http\Controllers\NutritionController::class, 'analyzeMenu']);
        Route::post('/validate/{analysis}', [\App\Http\Controllers\NutritionController::class, 'validateMenu']);
    });
    
    // Alias for nutrition-standards (for backward compatibility)
    Route::get('/nutrition-standards', [\App\Http\Controllers\NutritionController::class, 'getStandards'])->middleware('role:admin,admin-sppg,ahli-gizi');

    // Approval Routes
    Route::prefix('approvals')->group(function () {
        Route::get('/', [\App\Http\Controllers\ApprovalController::class, 'index']);
        Route::get('/pending', [\App\Http\Controllers\ApprovalController::class, 'pending']);
        Route::post('/request', [\App\Http\Controllers\ApprovalController::class, 'request']);
        Route::post('/{approval}/approve', [\App\Http\Controllers\ApprovalController::class, 'approve'])->middleware('role:admin,admin-sppg');
        Route::post('/{approval}/reject', [\App\Http\Controllers\ApprovalController::class, 'reject'])->middleware('role:admin,admin-sppg');
    });

    // Notification Routes
    Route::prefix('notifications')->group(function () {
        Route::get('/', [\App\Http\Controllers\NotificationController::class, 'index']);
        Route::get('/unread-count', [\App\Http\Controllers\NotificationController::class, 'unreadCount']);
        Route::post('/{notification}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead']);
    });

    // AI Engine Routes
    Route::prefix('ai')->group(function () {
        Route::get('/predictions', [\App\Http\Controllers\AIEngineController::class, 'predictions']);
        Route::get('/recommendations', [\App\Http\Controllers\AIEngineController::class, 'recommendations']);
        Route::post('/predict-stock', [\App\Http\Controllers\AIEngineController::class, 'predictStock']);
        Route::post('/recommend-purchase', [\App\Http\Controllers\AIEngineController::class, 'recommendPurchase']);
        Route::post('/optimize-menu', [\App\Http\Controllers\AIEngineController::class, 'optimizeMenu']);
        Route::post('/analyze-cost-trends', [\App\Http\Controllers\AIEngineController::class, 'analyzeCostTrends']);
        Route::post('/generate-all', [\App\Http\Controllers\AIEngineController::class, 'generateAll']);
    });

    // Report Routes
    Route::prefix('reports')->group(function () {
        Route::get('/cash-flow', [\App\Http\Controllers\ReportController::class, 'cashFlow']);
        Route::get('/cost-per-portion', [\App\Http\Controllers\ReportController::class, 'costPerPortion']);
        Route::get('/periodic', [\App\Http\Controllers\ReportController::class, 'periodic']);
    });

    // Beneficiary Category Routes
    Route::prefix('beneficiary-categories')->group(function () {
        Route::get('/', [\App\Http\Controllers\BeneficiaryCategoryController::class, 'index']);
        Route::post('/', [\App\Http\Controllers\BeneficiaryCategoryController::class, 'store'])->middleware('role:admin,admin-sppg,ahli-gizi');
        Route::get('/{beneficiaryCategory}', [\App\Http\Controllers\BeneficiaryCategoryController::class, 'show']);
        Route::put('/{beneficiaryCategory}', [\App\Http\Controllers\BeneficiaryCategoryController::class, 'update'])->middleware('role:admin,admin-sppg,ahli-gizi');
        Route::delete('/{beneficiaryCategory}', [\App\Http\Controllers\BeneficiaryCategoryController::class, 'destroy'])->middleware('role:admin,admin-sppg,ahli-gizi');
    });

    // Health Condition Routes
    Route::get('/health-conditions', [\App\Http\Controllers\HealthConditionController::class, 'index']);

    // Menu Item Routes (additional)
    Route::get('/menu-items', [\App\Http\Controllers\MenuItemController::class, 'index']);

    // User Management Routes (Admin only)
    Route::prefix('users')->middleware('role:admin,admin-sppg')->group(function () {
        Route::get('/', [\App\Http\Controllers\UserController::class, 'index']);
        Route::post('/', [\App\Http\Controllers\UserController::class, 'store']);
        Route::put('/{user}', [\App\Http\Controllers\UserController::class, 'update']);
        Route::delete('/{user}', [\App\Http\Controllers\UserController::class, 'destroy']);
    });

    // Admin SPPG Dashboard Routes
    Route::prefix('admin-dashboard')->middleware('role:admin,admin-sppg')->group(function () {
        Route::get('/statistics', [\App\Http\Controllers\AdminDashboardController::class, 'statistics']);
        Route::get('/recent-activities', [\App\Http\Controllers\AdminDashboardController::class, 'recentActivities']);
        Route::get('/alerts', [\App\Http\Controllers\AdminDashboardController::class, 'alerts']);
    });

    // System Admin Dashboard Routes
    Route::prefix('system-admin')->middleware('role:admin,admin-sppg')->group(function () {
        Route::get('/statistics', [\App\Http\Controllers\SystemAdminController::class, 'statistics']);
        Route::get('/health', [\App\Http\Controllers\SystemAdminController::class, 'health']);
        Route::get('/quick-actions', [\App\Http\Controllers\SystemAdminController::class, 'quickActions']);
    });

    // Petugas Dapur Dashboard Routes
    Route::prefix('petugas-dapur')->middleware('role:petugas-dapur')->group(function () {
        Route::get('/statistics', [\App\Http\Controllers\PetugasDapurController::class, 'statistics']);
    });

    // Pimpinan Dashboard Routes
    Route::prefix('pimpinan-dashboard')->middleware('role:pimpinan')->group(function () {
        Route::get('/statistics', [\App\Http\Controllers\PimpinanDashboardController::class, 'statistics']);
        Route::get('/financial-summary', [\App\Http\Controllers\PimpinanDashboardController::class, 'financialSummary']);
        Route::get('/performance-metrics', [\App\Http\Controllers\PimpinanDashboardController::class, 'performanceMetrics']);
        Route::get('/recent-activities', [\App\Http\Controllers\PimpinanDashboardController::class, 'recentActivities']);
        Route::get('/alerts', [\App\Http\Controllers\PimpinanDashboardController::class, 'alerts']);
    });

    // Nutritionist Dashboard Routes
    Route::prefix('nutritionist-dashboard')->middleware('role:ahli-gizi')->group(function () {
        Route::get('/statistics', [\App\Http\Controllers\NutritionistDashboardController::class, 'statistics']);
        Route::get('/pending-validations', [\App\Http\Controllers\NutritionistDashboardController::class, 'pendingValidations']);
        Route::get('/recent-activities', [\App\Http\Controllers\NutritionistDashboardController::class, 'recentActivities']);
        Route::get('/alerts', [\App\Http\Controllers\NutritionistDashboardController::class, 'alerts']);
    });

    // Keuangan Dashboard Routes
    Route::prefix('keuangan')->middleware('role:keuangan,admin,admin-sppg')->group(function () {
        Route::get('/statistics', [\App\Http\Controllers\KeuanganController::class, 'statistics']);
    });

    // Billing Routes
    Route::prefix('billings')->group(function () {
        Route::get('/', [\App\Http\Controllers\BillingController::class, 'index']);
        Route::post('/', [\App\Http\Controllers\BillingController::class, 'store'])->middleware('role:admin,admin-sppg,sppi');
        Route::get('/{billing}', [\App\Http\Controllers\BillingController::class, 'show']);
        Route::put('/{billing}', [\App\Http\Controllers\BillingController::class, 'update'])->middleware('role:admin,admin-sppg,sppi');
        Route::post('/{billing}/pay', [\App\Http\Controllers\BillingController::class, 'markAsPaid'])
            ->middleware('role:keuangan,admin,admin-sppg');
        Route::delete('/{billing}', [\App\Http\Controllers\BillingController::class, 'destroy'])->middleware('role:admin,admin-sppg');
    });

    // Role Routes (Admin only)
    Route::get('/roles', [\App\Http\Controllers\RoleController::class, 'index'])->middleware('role:admin,admin-sppg');

    // Anomaly Alerts Routes
    Route::prefix('anomaly-alerts')->group(function () {
        Route::get('/', [\App\Http\Controllers\AnomalyAlertController::class, 'index']);
        Route::post('/{alert}/acknowledge', [\App\Http\Controllers\AnomalyAlertController::class, 'acknowledge']);
    });

    // Super Admin Routes (Super Admin only)
    // Mitra Dashboard Routes
    Route::prefix('mitra')->middleware('role:mitra')->group(function () {
        // Dashboard
        Route::get('/dashboard/statistics', [\App\Http\Controllers\Mitra\MitraDashboardController::class, 'statistics']);
        Route::get('/financial-summary', [\App\Http\Controllers\Mitra\MitraDashboardController::class, 'financialSummary']);
        
        // SPPG Management (Read-Only)
        Route::get('/sppgs', [\App\Http\Controllers\Mitra\MitraDashboardController::class, 'sppgs']);
        Route::get('/sppgs/{sppg}', [\App\Http\Controllers\Mitra\MitraDashboardController::class, 'showSppg']);
        
        // User Management for SPPGs
        Route::prefix('users')->group(function () {
            Route::get('/', [\App\Http\Controllers\Mitra\SppgUserController::class, 'index']);
            Route::get('/roles', [\App\Http\Controllers\Mitra\SppgUserController::class, 'getRoles']);
            Route::get('/sppgs', [\App\Http\Controllers\Mitra\SppgUserController::class, 'getSppgs']);
            Route::post('/', [\App\Http\Controllers\Mitra\SppgUserController::class, 'store']);
            Route::put('/{user}', [\App\Http\Controllers\Mitra\SppgUserController::class, 'update']);
            Route::delete('/{user}', [\App\Http\Controllers\Mitra\SppgUserController::class, 'destroy']);
        });
    });

    Route::prefix('super-admin')->middleware('super-admin')->group(function () {
        // Mitra Management
        Route::prefix('mitras')->group(function () {
            Route::get('/', [\App\Http\Controllers\SuperAdmin\MitraController::class, 'index']);
            Route::get('/all', [\App\Http\Controllers\SuperAdmin\MitraController::class, 'all']);
            Route::post('/', [\App\Http\Controllers\SuperAdmin\MitraController::class, 'store']);
            Route::get('/{mitra}', [\App\Http\Controllers\SuperAdmin\MitraController::class, 'show']);
            Route::put('/{mitra}', [\App\Http\Controllers\SuperAdmin\MitraController::class, 'update']);
            Route::delete('/{mitra}', [\App\Http\Controllers\SuperAdmin\MitraController::class, 'destroy']);
            Route::post('/{mitra}/create-user', [\App\Http\Controllers\SuperAdmin\MitraController::class, 'createUser']);
        });

        // SPPG Management
        Route::prefix('sppgs')->group(function () {
            Route::get('/', [\App\Http\Controllers\SuperAdmin\SppgController::class, 'index']);
            Route::get('/statistics', [\App\Http\Controllers\SuperAdmin\SppgController::class, 'statistics']);
            Route::post('/', [\App\Http\Controllers\SuperAdmin\SppgController::class, 'store']);
            Route::get('/{sppg}', [\App\Http\Controllers\SuperAdmin\SppgController::class, 'show']);
            Route::put('/{sppg}', [\App\Http\Controllers\SuperAdmin\SppgController::class, 'update']);
            Route::delete('/{sppg}', [\App\Http\Controllers\SuperAdmin\SppgController::class, 'destroy']);
            Route::post('/{sppg}/activate', [\App\Http\Controllers\SuperAdmin\SppgController::class, 'activate']);
            Route::post('/{sppg}/suspend', [\App\Http\Controllers\SuperAdmin\SppgController::class, 'suspend']);
        });
    });
});

// Vue.js SPA Routes - harus di akhir setelah semua API routes
Route::get('/{any}', function () {
    return view('app');
})->where('any', '^(?!api).*$');
