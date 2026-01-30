<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use App\Models\Supplier;
use App\Models\Menu;
use App\Models\Purchase;
use App\Models\AjukanBahan;
use App\Models\Pembelanjaan;
use App\Models\Invoice;
use App\Models\Beneficiary;
use App\Models\Institution;
use App\Models\User;
use App\Models\DailyCookingRecord;
use App\Models\Billing;
use App\Models\ShoppingList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    /**
     * Get comprehensive statistics for Admin SPPG Dashboard
     */
    public function statistics()
    {
        try {
            $user = Auth::user();
            
            if (!$user->sppg_id) {
                return $this->errorResponse('User is not associated with an SPPG', 403);
            }

            $sppgId = $user->sppg_id;

            // Overview Statistics
            $stats = [
                // Master Data
                'total_raw_materials' => function() use ($sppgId) {
                    try {
                        return RawMaterial::where('sppg_id', $sppgId)->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting raw materials: " . $e->getMessage());
                        return 0;
                    }
                },
                'total_suppliers' => function() use ($sppgId) {
                    try {
                        return Supplier::where('sppg_id', $sppgId)->where('is_active', true)->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting suppliers: " . $e->getMessage());
                        return 0;
                    }
                },
                'total_menus' => function() use ($sppgId) {
                    try {
                        return Menu::where('sppg_id', $sppgId)->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting menus: " . $e->getMessage());
                        return 0;
                    }
                },
                'active_menus' => function() use ($sppgId) {
                    try {
                        return Menu::where('sppg_id', $sppgId)->where('is_active', true)->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting active menus: " . $e->getMessage());
                        return 0;
                    }
                },
                'total_beneficiaries' => function() use ($sppgId) {
                    try {
                        $institutionIds = Institution::where('sppg_id', $sppgId)->pluck('id')->toArray();
                        if (empty($institutionIds)) return 0;
                        return Beneficiary::whereIn('institution_id', $institutionIds)->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting beneficiaries: " . $e->getMessage());
                        return 0;
                    }
                },
                'total_institutions' => function() use ($sppgId) {
                    try {
                        return Institution::where('sppg_id', $sppgId)->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting institutions: " . $e->getMessage());
                        return 0;
                    }
                },
                'total_users' => function() use ($sppgId) {
                    try {
                        return User::where('sppg_id', $sppgId)
                            ->where('is_super_admin', false)
                            ->whereNull('mitra_id')
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting users: " . $e->getMessage());
                        return 0;
                    }
                },

                // Operational Statistics (Today)
                'purchases_today' => function() use ($sppgId) {
                    try {
                        return Purchase::where('sppg_id', $sppgId)
                            ->whereDate('created_at', today())
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting purchases today: " . $e->getMessage());
                        return 0;
                    }
                },
                'purchases_this_week' => function() use ($sppgId) {
                    try {
                        return Purchase::where('sppg_id', $sppgId)
                            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting purchases this week: " . $e->getMessage());
                        return 0;
                    }
                },
                'purchases_this_month' => function() use ($sppgId) {
                    try {
                        return Purchase::where('sppg_id', $sppgId)
                            ->whereMonth('created_at', now()->month)
                            ->whereYear('created_at', now()->year)
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting purchases this month: " . $e->getMessage());
                        return 0;
                    }
                },

                // Invoice Statistics
                'invoices_pending' => function() use ($sppgId) {
                    try {
                        return Invoice::where('sppg_id', $sppgId)
                            ->where('status', '!=', 'paid')
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting pending invoices: " . $e->getMessage());
                        return 0;
                    }
                },
                'invoices_paid' => function() use ($sppgId) {
                    try {
                        return Invoice::where('sppg_id', $sppgId)
                            ->where('status', 'paid')
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting paid invoices: " . $e->getMessage());
                        return 0;
                    }
                },
                'invoices_overdue' => function() use ($sppgId) {
                    try {
                        return Invoice::where('sppg_id', $sppgId)
                            ->where('status', '!=', 'paid')
                            ->where('due_date', '<', now())
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting overdue invoices: " . $e->getMessage());
                        return 0;
                    }
                },

                // Stock Statistics
                'low_stock_count' => function() use ($sppgId) {
                    try {
                        return RawMaterial::where('sppg_id', $sppgId)
                            ->whereNotNull('min_stock')
                            ->where('min_stock', '>', 0)
                            ->where(function($query) {
                                $query->whereColumn('current_stock', '<=', 'min_stock')
                                      ->orWhereNull('current_stock')
                                      ->orWhere('current_stock', '<=', 0);
                            })
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting low stock: " . $e->getMessage());
                        return 0;
                    }
                },

                // Financial Statistics
                'current_balance' => function() use ($sppgId) {
                    try {
                        $balance = DB::table('daily_balances')
                            ->where('sppg_id', $sppgId)
                            ->whereDate('date', today())
                            ->first();
                        return $balance ? (float) $balance->closing_balance : 0;
                    } catch (\Exception $e) {
                        \Log::warning("Error getting current balance: " . $e->getMessage());
                        return 0;
                    }
                },
                'revenue_this_month' => function() use ($sppgId) {
                    try {
                        return (float) (Billing::where('sppg_id', $sppgId)
                            ->where('status', 'paid')
                            ->whereMonth('updated_at', now()->month)
                            ->whereYear('updated_at', now()->year)
                            ->sum('total_amount') ?? 0);
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating revenue: " . $e->getMessage());
                        return 0;
                    }
                },
                'expenses_this_month' => function() use ($sppgId) {
                    try {
                        return (float) (Invoice::where('sppg_id', $sppgId)
                            ->where('status', 'paid')
                            ->whereMonth('updated_at', now()->month)
                            ->whereYear('updated_at', now()->year)
                            ->sum('total_amount') ?? 0);
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating expenses: " . $e->getMessage());
                        return 0;
                    }
                },
                'pending_payments' => function() use ($sppgId) {
                    try {
                        return (float) (Invoice::where('sppg_id', $sppgId)
                            ->where('status', '!=', 'paid')
                            ->sum('total_amount') ?? 0);
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating pending payments: " . $e->getMessage());
                        return 0;
                    }
                },
                'overdue_amount' => function() use ($sppgId) {
                    try {
                        return (float) (Invoice::where('sppg_id', $sppgId)
                            ->where('status', '!=', 'paid')
                            ->where('due_date', '<', now())
                            ->sum('total_amount') ?? 0);
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating overdue amount: " . $e->getMessage());
                        return 0;
                    }
                },

                // Activity Statistics
                'daily_cooking_today' => function() use ($sppgId) {
                    try {
                        return DailyCookingRecord::where('sppg_id', $sppgId)
                            ->whereDate('cooking_date', today()->toDateString())
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting daily cooking today: " . $e->getMessage());
                        return 0;
                    }
                },
                'daily_cooking_this_week' => function() use ($sppgId) {
                    try {
                        return DailyCookingRecord::where('sppg_id', $sppgId)
                            ->whereBetween('cooking_date', [
                                now()->startOfWeek()->toDateString(), 
                                now()->endOfWeek()->toDateString()
                            ])
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting daily cooking this week: " . $e->getMessage());
                        return 0;
                    }
                },

                // Shopping List (via raw_materials relationship)
                'shopping_list_items' => function() use ($sppgId) {
                    try {
                        $rawMaterialIds = RawMaterial::where('sppg_id', $sppgId)->pluck('id')->toArray();
                        if (empty($rawMaterialIds)) return 0;
                        return ShoppingList::whereIn('raw_material_id', $rawMaterialIds)
                            ->where('status', 'pending')
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting shopping list items: " . $e->getMessage());
                        return 0;
                    }
                },

                // Approval Statistics (if exists)
                'pending_approvals' => 0, // Will be calculated if approval system exists

                // Permintaan & Draft Belanja (Admin SPPG)
                'permintaan_masuk' => function() use ($sppgId) {
                    try {
                        return AjukanBahan::where('sppg_id', $sppgId)
                            ->where('admin_status', 'pengajuan')
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting permintaan masuk: " . $e->getMessage());
                        return 0;
                    }
                },
                'draft_belanja_count' => function() use ($sppgId) {
                    try {
                        return AjukanBahan::where('sppg_id', $sppgId)
                            ->where('admin_status', 'draft belanja')
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting draft belanja: " . $e->getMessage());
                        return 0;
                    }
                },
            ];

            // Execute closures
            foreach ($stats as $key => $value) {
                if (is_callable($value)) {
                    try {
                        $stats[$key] = $value();
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating stat {$key}: " . $e->getMessage());
                        $stats[$key] = 0;
                    }
                }
            }

            return $this->successResponse($stats, 'Statistics retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching dashboard statistics');
        }
    }

    /**
     * Get recent activities
     */
    public function recentActivities()
    {
        try {
            $user = Auth::user();
            
            if (!$user->sppg_id) {
                return $this->errorResponse('User is not associated with an SPPG', 403);
            }

            $sppgId = $user->sppg_id;
            $limit = request()->get('limit', 10);

            $activities = [];

            // Recent Purchases
            $purchases = Purchase::where('sppg_id', $sppgId)
                ->with('supplier')
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get()
                ->map(function ($purchase) {
                    return [
                        'id' => 'purchase-' . $purchase->id,
                        'type' => 'purchase',
                        'title' => 'Pembelian baru: ' . ($purchase->purchase_number ?? 'N/A'),
                        'description' => 'Supplier: ' . ($purchase->supplier->name ?? 'N/A'),
                        'time' => $purchase->created_at,
                        'icon' => 'purchase',
                        'icon_bg' => 'bg-green-100',
                        'icon_color' => 'text-green-600',
                        'link' => '/purchases/' . $purchase->id,
                    ];
                });

            // Recent Invoices
            $invoices = Invoice::where('sppg_id', $sppgId)
                ->with('supplier')
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get()
                ->map(function ($invoice) {
                    return [
                        'id' => 'invoice-' . $invoice->id,
                        'type' => 'invoice',
                        'title' => 'Invoice: ' . ($invoice->invoice_number ?? 'N/A'),
                        'description' => 'Status: ' . ucfirst($invoice->status),
                        'time' => $invoice->created_at,
                        'icon' => 'invoice',
                        'icon_bg' => 'bg-blue-100',
                        'icon_color' => 'text-blue-600',
                        'link' => '/invoices/' . $invoice->id,
                    ];
                });

            // Recent Daily Cooking Records
            $cookingRecords = DailyCookingRecord::where('sppg_id', $sppgId)
                ->orderBy('cooking_date', 'desc')
                ->limit($limit)
                ->get()
                ->map(function ($record) {
                    return [
                        'id' => 'cooking-' . $record->id,
                        'type' => 'cooking',
                        'title' => 'Record masak: ' . $record->cooking_date->format('d M Y'),
                        'description' => 'Total porsi: ' . ($record->total_portions ?? 0),
                        'time' => $record->created_at,
                        'icon' => 'cooking',
                        'icon_bg' => 'bg-purple-100',
                        'icon_color' => 'text-purple-600',
                        'link' => '/daily-cooking/' . $record->id,
                    ];
                });

            // Recent Menu Updates
            $menus = Menu::where('sppg_id', $sppgId)
                ->orderBy('updated_at', 'desc')
                ->limit($limit)
                ->get()
                ->map(function ($menu) {
                    return [
                        'id' => 'menu-' . $menu->id,
                        'type' => 'menu',
                        'title' => 'Menu: ' . $menu->name,
                        'description' => 'Periode: ' . $menu->period_type,
                        'time' => $menu->updated_at,
                        'icon' => 'menu',
                        'icon_bg' => 'bg-yellow-100',
                        'icon_color' => 'text-yellow-600',
                        'link' => '/menus/' . $menu->id,
                    ];
                });

            // Combine and sort by time
            $allActivities = collect()
                ->merge($purchases)
                ->merge($invoices)
                ->merge($cookingRecords)
                ->merge($menus)
                ->sortByDesc('time')
                ->take($limit)
                ->values();

            return $this->successResponse($allActivities, 'Recent activities retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching recent activities');
        }
    }

    /**
     * Get alerts and warnings
     */
    public function alerts()
    {
        try {
            $user = Auth::user();
            
            if (!$user->sppg_id) {
                return $this->errorResponse('User is not associated with an SPPG', 403);
            }

            $sppgId = $user->sppg_id;
            $alerts = [];

            // Low Stock Alerts
            try {
                $lowStockItems = RawMaterial::where('sppg_id', $sppgId)
                    ->whereNotNull('min_stock')
                    ->where('min_stock', '>', 0)
                    ->where(function($query) {
                        $query->whereColumn('current_stock', '<=', 'min_stock')
                              ->orWhereNull('current_stock')
                              ->orWhere('current_stock', '<=', 0);
                    })
                    ->get();
            } catch (\Exception $e) {
                \Log::warning("Error getting low stock items: " . $e->getMessage());
                $lowStockItems = collect([]);
            }

            if ($lowStockItems->count() > 0) {
                $alerts[] = [
                    'id' => 'low-stock',
                    'type' => 'low_stock',
                    'title' => $lowStockItems->count() . ' Bahan Baku Stok Rendah',
                    'message' => 'Perlu segera dilakukan pembelian untuk ' . $lowStockItems->count() . ' bahan baku',
                    'severity' => $lowStockItems->count() > 5 ? 'high' : 'medium',
                    'count' => $lowStockItems->count(),
                    'link' => '/stocks?filter=low',
                ];
            }

            // Overdue Invoices
            $overdueInvoices = Invoice::where('sppg_id', $sppgId)
                ->where('status', '!=', 'paid')
                ->where('due_date', '<', now())
                ->count();

            if ($overdueInvoices > 0) {
                $overdueAmount = Invoice::where('sppg_id', $sppgId)
                    ->where('status', '!=', 'paid')
                    ->where('due_date', '<', now())
                    ->sum('total_amount') ?? 0;

                $alerts[] = [
                    'id' => 'overdue-invoices',
                    'type' => 'overdue',
                    'title' => $overdueInvoices . ' Invoice Jatuh Tempo',
                    'message' => 'Total: ' . number_format($overdueAmount, 0, ',', '.') . ' IDR',
                    'severity' => 'high',
                    'count' => $overdueInvoices,
                    'link' => '/invoices?status=overdue',
                ];
            }

            // Pending Invoices (Warning if too many)
            $pendingInvoices = Invoice::where('sppg_id', $sppgId)
                ->where('status', '!=', 'paid')
                ->where('due_date', '>=', now())
                ->count();

            if ($pendingInvoices > 10) {
                $alerts[] = [
                    'id' => 'pending-invoices',
                    'type' => 'pending',
                    'title' => $pendingInvoices . ' Invoice Pending',
                    'message' => 'Perlu perhatian untuk pembayaran invoice',
                    'severity' => 'medium',
                    'count' => $pendingInvoices,
                    'link' => '/invoices?status=pending',
                ];
            }

            // Shopping List Items (if many unpurchased)
            try {
                $rawMaterialIds = RawMaterial::where('sppg_id', $sppgId)->pluck('id')->toArray();
                $unpurchasedItems = 0;
                if (!empty($rawMaterialIds)) {
                    $unpurchasedItems = ShoppingList::whereIn('raw_material_id', $rawMaterialIds)
                        ->where('status', 'pending')
                        ->count();
                }
            } catch (\Exception $e) {
                \Log::warning("Error counting unpurchased items: " . $e->getMessage());
                $unpurchasedItems = 0;
            }

            if ($unpurchasedItems > 20) {
                $alerts[] = [
                    'id' => 'shopping-list',
                    'type' => 'shopping_list',
                    'title' => $unpurchasedItems . ' Item Belum Dibeli',
                    'message' => 'Banyak item di shopping list yang belum dibeli',
                    'severity' => 'medium',
                    'count' => $unpurchasedItems,
                    'link' => '/shopping-lists',
                ];
            }

            return $this->successResponse($alerts, 'Alerts retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching alerts');
        }
    }
}
