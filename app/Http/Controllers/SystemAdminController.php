<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Institution;
use App\Models\Supplier;
use App\Models\RawMaterial;
use App\Models\Menu;
use App\Models\Purchase;
use App\Models\Invoice;
use App\Models\Billing;
use App\Models\Beneficiary;
use App\Models\DailyBalance;
use App\Models\DailyCookingRecord;
use App\Models\StockMovement;
use App\Models\Approval;
use App\Models\Notification;
use App\Models\AnomalyAlert;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SystemAdminController extends Controller
{
    /**
     * Get comprehensive dashboard statistics
     */
    public function statistics(Request $request)
    {
        try {
            $period = $request->get('period', 'month'); // month, week, year
            $startDate = $this->getStartDate($period);
            $endDate = Carbon::now();

            $stats = [
                // User & Institution Stats
                'users' => [
                    'total' => User::where('is_super_admin', false)->count(),
                    'active' => User::whereNotNull('email_verified_at')->where('is_super_admin', false)->count(),
                    'by_role' => User::where('is_super_admin', false)
                        ->join('roles', 'users.role_id', '=', 'roles.id')
                        ->select('roles.name', 'roles.slug', DB::raw('count(*) as count'))
                        ->groupBy('roles.id', 'roles.name', 'roles.slug')
                        ->get()
                        ->map(fn($r) => ['role' => $r->name, 'slug' => $r->slug, 'count' => $r->count]),
                ],
                'institutions' => [
                    'total' => Institution::count(),
                    'active' => Institution::where('is_active', true)->count(),
                ],

                // Beneficiary Stats
                'beneficiaries' => [
                    'total' => Beneficiary::count(),
                    'active' => Beneficiary::where('is_active', true)->count(),
                    'by_category' => Beneficiary::join('beneficiary_categories', 'beneficiaries.beneficiary_category_id', '=', 'beneficiary_categories.id')
                        ->select('beneficiary_categories.name', DB::raw('count(*) as count'))
                        ->groupBy('beneficiary_categories.id', 'beneficiary_categories.name')
                        ->get()
                        ->map(fn($b) => ['category' => $b->name, 'count' => $b->count]),
                ],

                // Financial Stats
                'financial' => [
                    'current_balance' => DailyBalance::latest('balance_date')->first()?->closing_balance ?? 0,
                    'monthly_income' => DailyBalance::whereBetween('balance_date', [$startDate, $endDate])->sum('income'),
                    'monthly_expense' => DailyBalance::whereBetween('balance_date', [$startDate, $endDate])->sum('expense'),
                    'pending_invoices' => Invoice::where('status', '!=', 'paid')->sum(DB::raw('total_amount - paid_amount')),
                    'pending_billings' => Billing::where('status', '!=', 'paid')->sum(DB::raw('total_amount - paid_amount')),
                ],

                // Purchase & Inventory Stats
                'purchases' => [
                    'total' => Purchase::count(),
                    'this_month' => Purchase::whereBetween('purchase_date', [$startDate, $endDate])->count(),
                    'total_amount' => Purchase::whereBetween('purchase_date', [$startDate, $endDate])->sum('total_amount'),
                    'pending_po' => \App\Models\PurchaseOrder::where('status', 'pending')->count(),
                ],
                'inventory' => [
                    'total_materials' => RawMaterial::count(),
                    'low_stock' => RawMaterial::whereColumn('current_stock', '<=', 'min_stock')->count(),
                    'out_of_stock' => RawMaterial::where('current_stock', '<=', 0)->count(),
                    'total_value' => RawMaterial::sum(DB::raw('current_stock * (SELECT unit_price FROM purchase_items WHERE purchase_items.raw_material_id = raw_materials.id ORDER BY created_at DESC LIMIT 1)')),
                ],

                // Menu & Cooking Stats
                'menus' => [
                    'total' => Menu::count(),
                    'active' => Menu::where('status', 'active')->count(),
                    'this_month' => Menu::whereBetween('start_date', [$startDate, $endDate])->count(),
                ],
                'cooking' => [
                    'total_records' => DailyCookingRecord::count(),
                    'this_month' => DailyCookingRecord::whereBetween('cooking_date', [$startDate, $endDate])->count(),
                    'total_portions' => DailyCookingRecord::whereBetween('cooking_date', [$startDate, $endDate])->sum('actual_portions'),
                ],

                // Supplier Stats
                'suppliers' => [
                    'total' => Supplier::count(),
                    'active' => Supplier::where('is_active', true)->count(),
                ],

                // Approval & Notification Stats
                'approvals' => [
                    'pending' => Approval::where('status', 'pending')->count(),
                    'this_month' => Approval::whereBetween('created_at', [$startDate, $endDate])->count(),
                ],
                'notifications' => [
                    'unread' => Notification::where('status', '!=', 'read')->count(),
                    'today' => Notification::whereDate('created_at', Carbon::today())->count(),
                ],

                // Alerts
                'alerts' => [
                    'total' => AnomalyAlert::where('status', '!=', 'acknowledged')->count(),
                    'high_severity' => AnomalyAlert::where('severity', 'high')->where('status', '!=', 'acknowledged')->count(),
                ],

                // Recent Activity
                'recent_activity' => $this->getRecentActivity($startDate, $endDate),

                // Period Info
                'period' => [
                    'type' => $period,
                    'start' => $startDate->format('Y-m-d'),
                    'end' => $endDate->format('Y-m-d'),
                ],
            ];

            return $this->successResponse($stats, 'Dashboard statistics retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching dashboard statistics');
        }
    }

    /**
     * Get recent activity summary
     */
    private function getRecentActivity(Carbon $startDate, Carbon $endDate): array
    {
        return [
            'purchases' => Purchase::whereBetween('created_at', [$startDate, $endDate])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(['id', 'purchase_number', 'total_amount', 'purchase_date', 'status']),
            'invoices' => Invoice::whereBetween('created_at', [$startDate, $endDate])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->with('supplier:id,name')
                ->get(['id', 'invoice_number', 'total_amount', 'status', 'supplier_id']),
            'menus' => Menu::whereBetween('created_at', [$startDate, $endDate])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(['id', 'name', 'type', 'status', 'start_date', 'end_date']),
            'stock_movements' => StockMovement::whereBetween('created_at', [$startDate, $endDate])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->with('rawMaterial:id,name,code')
                ->get(['id', 'raw_material_id', 'type', 'quantity', 'source', 'created_at']),
        ];
    }

    /**
     * Get start date based on period
     */
    private function getStartDate(string $period): Carbon
    {
        return match($period) {
            'week' => Carbon::now()->startOfWeek(),
            'month' => Carbon::now()->startOfMonth(),
            'year' => Carbon::now()->startOfYear(),
            default => Carbon::now()->startOfMonth(),
        };
    }

    /**
     * Get system health status
     */
    public function health()
    {
        try {
            $health = [
                'status' => 'healthy',
                'checks' => [],
            ];

            // Check low stock
            $lowStockCount = RawMaterial::whereColumn('current_stock', '<=', 'min_stock')->count();
            if ($lowStockCount > 0) {
                $health['checks'][] = [
                    'type' => 'warning',
                    'message' => "{$lowStockCount} bahan baku dengan stok rendah",
                    'action' => 'stocks',
                ];
            }

            // Check pending approvals
            $pendingApprovals = Approval::where('status', 'pending')->count();
            if ($pendingApprovals > 5) {
                $health['checks'][] = [
                    'type' => 'warning',
                    'message' => "{$pendingApprovals} approval menunggu persetujuan",
                    'action' => 'approvals',
                ];
            }

            // Check overdue invoices
            $overdueInvoices = Invoice::where('status', '!=', 'paid')
                ->where('due_date', '<', Carbon::now())
                ->count();
            if ($overdueInvoices > 0) {
                $health['checks'][] = [
                    'type' => 'error',
                    'message' => "{$overdueInvoices} invoice sudah jatuh tempo",
                    'action' => 'invoices',
                ];
            }

            // Check unread notifications
            $unreadNotifications = Notification::where('status', '!=', 'read')->count();
            if ($unreadNotifications > 20) {
                $health['checks'][] = [
                    'type' => 'info',
                    'message' => "{$unreadNotifications} notifikasi belum dibaca",
                    'action' => 'notifications',
                ];
            }

            // Check alerts
            $alerts = AnomalyAlert::where('status', '!=', 'acknowledged')->where('severity', 'high')->count();
            if ($alerts > 0) {
                $health['checks'][] = [
                    'type' => 'error',
                    'message' => "{$alerts} alert dengan severity tinggi",
                    'action' => 'anomaly-alerts',
                ];
            }

            // Determine overall status
            if (collect($health['checks'])->contains(fn($c) => $c['type'] === 'error')) {
                $health['status'] = 'critical';
            } elseif (collect($health['checks'])->contains(fn($c) => $c['type'] === 'warning')) {
                $health['status'] = 'warning';
            }

            return $this->successResponse($health, 'System health retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching system health');
        }
    }

    /**
     * Get quick actions available for admin
     */
    public function quickActions()
    {
        try {
            $actions = [
                [
                    'title' => 'Tambah User',
                    'description' => 'Buat akun user baru',
                    'icon' => 'user-plus',
                    'route' => '/users',
                    'action' => 'create',
                ],
                [
                    'title' => 'Buat Menu Plan',
                    'description' => 'Rencanakan menu baru',
                    'icon' => 'calendar',
                    'route' => '/menus',
                    'action' => 'create',
                ],
                [
                    'title' => 'Tambah Supplier',
                    'description' => 'Daftarkan supplier baru',
                    'icon' => 'truck',
                    'route' => '/suppliers',
                    'action' => 'create',
                ],
                [
                    'title' => 'Input Pembelian',
                    'description' => 'Catat pembelian baru',
                    'icon' => 'shopping-cart',
                    'route' => '/purchases',
                    'action' => 'create',
                ],
                [
                    'title' => 'Generate Shopping List',
                    'description' => 'Buat daftar belanja otomatis',
                    'icon' => 'list',
                    'route' => '/shopping-lists',
                    'action' => 'generate',
                ],
                [
                    'title' => 'Set Saldo Awal',
                    'description' => 'Atur saldo awal harian',
                    'icon' => 'dollar-sign',
                    'route' => '/daily-balance',
                    'action' => 'set-opening-balance',
                ],
            ];

            return $this->successResponse($actions, 'Quick actions retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching quick actions');
        }
    }
}
