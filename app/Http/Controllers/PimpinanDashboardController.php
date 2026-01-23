<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Purchase;
use App\Models\Billing;
use App\Models\DailyCookingRecord;
use App\Models\BreakLossRecord;
use App\Models\RawMaterial;
use App\Models\User;
use App\Models\Approval;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PimpinanDashboardController extends Controller
{
    /**
     * Get comprehensive statistics for Pimpinan Dashboard
     */
    public function statistics()
    {
        try {
            $user = Auth::user();
            
            if (!$user->sppg_id) {
                return $this->errorResponse('User is not associated with an SPPG', 403);
            }

            $sppgId = $user->sppg_id;

            // Executive Summary Statistics
            $stats = [
                // Financial Overview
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
                'net_profit_this_month' => function() use ($sppgId) {
                    try {
                        $revenue = (float) (Billing::where('sppg_id', $sppgId)
                            ->where('status', 'paid')
                            ->whereMonth('updated_at', now()->month)
                            ->whereYear('updated_at', now()->year)
                            ->sum('total_amount') ?? 0);
                        $expenses = (float) (Invoice::where('sppg_id', $sppgId)
                            ->where('status', 'paid')
                            ->whereMonth('updated_at', now()->month)
                            ->whereYear('updated_at', now()->year)
                            ->sum('total_amount') ?? 0);
                        return $revenue - $expenses;
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating net profit: " . $e->getMessage());
                        return 0;
                    }
                },

                // Approval Statistics
                'pending_approvals' => function() use ($sppgId) {
                    try {
                        return Approval::where('sppg_id', $sppgId)
                            ->where('status', 'pending')
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting pending approvals: " . $e->getMessage());
                        return 0;
                    }
                },
                'pending_approvals_high_priority' => function() use ($sppgId) {
                    try {
                        // Count approvals with high amount (> 5M) as high priority
                        return Approval::where('sppg_id', $sppgId)
                            ->where('status', 'pending')
                            ->where('amount', '>', 5000000)
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting high priority approvals: " . $e->getMessage());
                        return 0;
                    }
                },

                // Invoice Statistics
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
                'pending_invoices' => function() use ($sppgId) {
                    try {
                        return Invoice::where('sppg_id', $sppgId)
                            ->where('status', '!=', 'paid')
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting pending invoices: " . $e->getMessage());
                        return 0;
                    }
                },
                'pending_invoices_amount' => function() use ($sppgId) {
                    try {
                        return (float) (Invoice::where('sppg_id', $sppgId)
                            ->where('status', '!=', 'paid')
                            ->sum('total_amount') ?? 0);
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating pending invoices amount: " . $e->getMessage());
                        return 0;
                    }
                },

                // Performance Metrics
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
                'purchases_this_month' => function() use ($sppgId) {
                    try {
                        return Purchase::where('sppg_id', $sppgId)
                            ->whereMonth('created_at', now()->month)
                            ->whereYear('created_at', now()->year)
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting purchases: " . $e->getMessage());
                        return 0;
                    }
                },
                'purchases_amount_this_month' => function() use ($sppgId) {
                    try {
                        return (float) (Purchase::where('sppg_id', $sppgId)
                            ->whereMonth('created_at', now()->month)
                            ->whereYear('created_at', now()->year)
                            ->sum('total_amount') ?? 0);
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating purchases amount: " . $e->getMessage());
                        return 0;
                    }
                },
                'cooking_records_this_month' => function() use ($sppgId) {
                    try {
                        return DailyCookingRecord::where('sppg_id', $sppgId)
                            ->whereMonth('cooking_date', now()->month)
                            ->whereYear('cooking_date', now()->year)
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting cooking records: " . $e->getMessage());
                        return 0;
                    }
                },
                'total_portions_this_month' => function() use ($sppgId) {
                    try {
                        return (int) (DailyCookingRecord::where('sppg_id', $sppgId)
                            ->whereMonth('cooking_date', now()->month)
                            ->whereYear('cooking_date', now()->year)
                            ->sum('actual_portions') ?? 0);
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating total portions: " . $e->getMessage());
                        return 0;
                    }
                },
                'break_loss_this_month' => function() use ($sppgId) {
                    try {
                        return (float) (BreakLossRecord::where('sppg_id', $sppgId)
                            ->whereMonth('record_date', now()->month)
                            ->whereYear('record_date', now()->year)
                            ->sum('estimated_value') ?? 0);
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating break loss: " . $e->getMessage());
                        return 0;
                    }
                },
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
     * Get financial summary with trends
     */
    public function financialSummary(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user->sppg_id) {
                return $this->errorResponse('User is not associated with an SPPG', 403);
            }

            $sppgId = $user->sppg_id;
            $period = $request->get('period', 'month'); // month, quarter, year

            $startDate = $this->getStartDate($period);
            $endDate = now();

            // Current Period
            $currentRevenue = (float) (Billing::where('sppg_id', $sppgId)
                ->where('status', 'paid')
                ->whereBetween('updated_at', [$startDate, $endDate])
                ->sum('total_amount') ?? 0);

            $currentExpenses = (float) (Invoice::where('sppg_id', $sppgId)
                ->where('status', 'paid')
                ->whereBetween('updated_at', [$startDate, $endDate])
                ->sum('total_amount') ?? 0);

            // Previous Period (for comparison)
            $previousStartDate = $this->getPreviousStartDate($period);
            $previousEndDate = $startDate->copy()->subDay();

            $previousRevenue = (float) (Billing::where('sppg_id', $sppgId)
                ->where('status', 'paid')
                ->whereBetween('updated_at', [$previousStartDate, $previousEndDate])
                ->sum('total_amount') ?? 0);

            $previousExpenses = (float) (Invoice::where('sppg_id', $sppgId)
                ->where('status', 'paid')
                ->whereBetween('updated_at', [$previousStartDate, $previousEndDate])
                ->sum('total_amount') ?? 0);

            // Calculate trends
            $revenueTrend = $previousRevenue > 0 
                ? (($currentRevenue - $previousRevenue) / $previousRevenue) * 100 
                : 0;
            $expensesTrend = $previousExpenses > 0 
                ? (($currentExpenses - $previousExpenses) / $previousExpenses) * 100 
                : 0;

            $summary = [
                'current_period' => [
                    'revenue' => $currentRevenue,
                    'expenses' => $currentExpenses,
                    'net_profit' => $currentRevenue - $currentExpenses,
                ],
                'previous_period' => [
                    'revenue' => $previousRevenue,
                    'expenses' => $previousExpenses,
                    'net_profit' => $previousRevenue - $previousExpenses,
                ],
                'trends' => [
                    'revenue' => round($revenueTrend, 2),
                    'expenses' => round($expensesTrend, 2),
                    'net_profit' => $previousRevenue - $previousExpenses > 0 
                        ? round((($currentRevenue - $currentExpenses) - ($previousRevenue - $previousExpenses)) / ($previousRevenue - $previousExpenses) * 100, 2)
                        : 0,
                ],
                'period' => [
                    'type' => $period,
                    'start' => $startDate->format('Y-m-d'),
                    'end' => $endDate->format('Y-m-d'),
                ],
            ];

            return $this->successResponse($summary, 'Financial summary retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching financial summary');
        }
    }

    /**
     * Get performance metrics
     */
    public function performanceMetrics(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user->sppg_id) {
                return $this->errorResponse('User is not associated with an SPPG', 403);
            }

            $sppgId = $user->sppg_id;
            $period = $request->get('period', 'month');

            $startDate = $this->getStartDate($period);
            $endDate = now();

            // Cost per Portion
            $totalExpenses = (float) (Invoice::where('sppg_id', $sppgId)
                ->where('status', 'paid')
                ->whereBetween('updated_at', [$startDate, $endDate])
                ->sum('total_amount') ?? 0);

            $totalPortions = (int) (DailyCookingRecord::where('sppg_id', $sppgId)
                ->whereBetween('cooking_date', [$startDate->toDateString(), $endDate->toDateString()])
                ->sum('actual_portions') ?? 0);

            $costPerPortion = $totalPortions > 0 ? $totalExpenses / $totalPortions : 0;

            // Efficiency Metrics
            $totalBreakLoss = (float) (BreakLossRecord::where('sppg_id', $sppgId)
                ->whereBetween('record_date', [$startDate->toDateString(), $endDate->toDateString()])
                ->sum('estimated_value') ?? 0);

            $breakLossPercentage = $totalExpenses > 0 ? ($totalBreakLoss / $totalExpenses) * 100 : 0;

            // Utilization Rate (based on cooking records vs planned)
            $plannedPortions = (int) (DailyCookingRecord::where('sppg_id', $sppgId)
                ->whereBetween('cooking_date', [$startDate->toDateString(), $endDate->toDateString()])
                ->sum('planned_portions') ?? 0);

            $utilizationRate = $plannedPortions > 0 
                ? ($totalPortions / $plannedPortions) * 100 
                : 0;

            $metrics = [
                'cost_per_portion' => round($costPerPortion, 2),
                'break_loss_percentage' => round($breakLossPercentage, 2),
                'break_loss_amount' => $totalBreakLoss,
                'utilization_rate' => round($utilizationRate, 2),
                'total_portions' => $totalPortions,
                'planned_portions' => $plannedPortions,
                'total_expenses' => $totalExpenses,
                'period' => [
                    'type' => $period,
                    'start' => $startDate->format('Y-m-d'),
                    'end' => $endDate->format('Y-m-d'),
                ],
            ];

            return $this->successResponse($metrics, 'Performance metrics retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching performance metrics');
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

            // Recent Approvals
            $approvals = Approval::where('sppg_id', $sppgId)
                ->where('status', 'pending')
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get()
                ->map(function ($approval) {
                    $isHighPriority = $approval->amount && $approval->amount > 5000000;
                    return [
                        'id' => 'approval-' . $approval->id,
                        'type' => 'approval',
                        'title' => ($isHighPriority ? '⚠️ ' : '') . 'Approval: ' . ucfirst($approval->type ?? 'Unknown'),
                        'description' => 'Status: Pending' . ($approval->amount ? ' - ' . number_format($approval->amount, 0, ',', '.') . ' IDR' : ''),
                        'time' => $approval->created_at,
                        'icon' => 'approval',
                        'icon_bg' => $isHighPriority ? 'bg-red-100' : 'bg-yellow-100',
                        'icon_color' => $isHighPriority ? 'text-red-600' : 'text-yellow-600',
                        'link' => '/approvals/' . $approval->id,
                    ];
                });

            // Recent Invoices (especially overdue)
            $invoices = Invoice::where('sppg_id', $sppgId)
                ->where('status', '!=', 'paid')
                ->orderBy('due_date', 'asc')
                ->limit($limit)
                ->with('supplier')
                ->get()
                ->map(function ($invoice) {
                    $isOverdue = $invoice->due_date && $invoice->due_date < now();
                    return [
                        'id' => 'invoice-' . $invoice->id,
                        'type' => 'invoice',
                        'title' => ($isOverdue ? '⚠️ ' : '') . 'Invoice: ' . ($invoice->invoice_number ?? 'N/A'),
                        'description' => 'Supplier: ' . ($invoice->supplier->name ?? 'N/A') . ($isOverdue ? ' - OVERDUE' : ''),
                        'time' => $invoice->created_at,
                        'icon' => 'invoice',
                        'icon_bg' => $isOverdue ? 'bg-red-100' : 'bg-blue-100',
                        'icon_color' => $isOverdue ? 'text-red-600' : 'text-blue-600',
                        'link' => '/invoices/' . $invoice->id,
                    ];
                });

            // Recent Purchases (large amounts)
            $purchases = Purchase::where('sppg_id', $sppgId)
                ->where('total_amount', '>', 1000000) // Only show purchases > 1M
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->with('supplier')
                ->get()
                ->map(function ($purchase) {
                    return [
                        'id' => 'purchase-' . $purchase->id,
                        'type' => 'purchase',
                        'title' => 'Pembelian besar: ' . ($purchase->purchase_number ?? 'N/A'),
                        'description' => 'Supplier: ' . ($purchase->supplier->name ?? 'N/A') . ' - ' . number_format($purchase->total_amount ?? 0, 0, ',', '.') . ' IDR',
                        'time' => $purchase->created_at,
                        'icon' => 'purchase',
                        'icon_bg' => 'bg-green-100',
                        'icon_color' => 'text-green-600',
                        'link' => '/purchases/' . $purchase->id,
                    ];
                });

            // Combine and sort by time
            $allActivities = collect()
                ->merge($approvals)
                ->merge($invoices)
                ->merge($purchases)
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
                    'message' => 'Total: ' . number_format($overdueAmount, 0, ',', '.') . ' IDR - Perlu segera ditindaklanjuti',
                    'severity' => 'critical',
                    'count' => $overdueInvoices,
                    'link' => '/invoices?status=overdue',
                ];
            }

            // Pending Approvals (High Priority - based on amount > 5M)
            $highPriorityApprovals = Approval::where('sppg_id', $sppgId)
                ->where('status', 'pending')
                ->where('amount', '>', 5000000)
                ->count();

            if ($highPriorityApprovals > 0) {
                $alerts[] = [
                    'id' => 'high-priority-approvals',
                    'type' => 'approval',
                    'title' => $highPriorityApprovals . ' Approval Prioritas Tinggi',
                    'message' => 'Perlu segera ditinjau dan disetujui',
                    'severity' => 'high',
                    'count' => $highPriorityApprovals,
                    'link' => '/approvals?priority=high&status=pending',
                ];
            }

            // Many Pending Approvals
            $pendingApprovals = Approval::where('sppg_id', $sppgId)
                ->where('status', 'pending')
                ->count();

            if ($pendingApprovals > 10) {
                $alerts[] = [
                    'id' => 'many-pending-approvals',
                    'type' => 'approval',
                    'title' => $pendingApprovals . ' Approval Menunggu',
                    'message' => 'Banyak approval yang perlu ditinjau',
                    'severity' => 'medium',
                    'count' => $pendingApprovals,
                    'link' => '/approvals?status=pending',
                ];
            }

            // Low Stock
            $lowStockCount = RawMaterial::where('sppg_id', $sppgId)
                ->whereNotNull('min_stock')
                ->where('min_stock', '>', 0)
                ->where(function($query) {
                    $query->whereColumn('current_stock', '<=', 'min_stock')
                          ->orWhereNull('current_stock')
                          ->orWhere('current_stock', '<=', 0);
                })
                ->count();

            if ($lowStockCount > 0) {
                $alerts[] = [
                    'id' => 'low-stock',
                    'type' => 'low_stock',
                    'title' => $lowStockCount . ' Bahan Baku Stok Rendah',
                    'message' => 'Perlu segera dilakukan pembelian',
                    'severity' => $lowStockCount > 5 ? 'high' : 'medium',
                    'count' => $lowStockCount,
                    'link' => '/stocks?filter=low',
                ];
            }

            // Negative Balance Warning
            try {
                $balance = DB::table('daily_balances')
                    ->where('sppg_id', $sppgId)
                    ->whereDate('date', today())
                    ->first();
                
                if ($balance && $balance->closing_balance < 0) {
                    $alerts[] = [
                        'id' => 'negative-balance',
                        'type' => 'financial',
                        'title' => 'Saldo Negatif',
                        'message' => 'Saldo saat ini: ' . number_format($balance->closing_balance, 0, ',', '.') . ' IDR',
                        'severity' => 'critical',
                        'count' => 1,
                        'link' => '/daily-balance',
                    ];
                }
            } catch (\Exception $e) {
                \Log::warning("Error checking balance: " . $e->getMessage());
            }

            return $this->successResponse($alerts, 'Alerts retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching alerts');
        }
    }

    /**
     * Get start date based on period
     */
    private function getStartDate(string $period): \Carbon\Carbon
    {
        return match($period) {
            'week' => now()->startOfWeek(),
            'month' => now()->startOfMonth(),
            'quarter' => now()->startOfQuarter(),
            'year' => now()->startOfYear(),
            default => now()->startOfMonth(),
        };
    }

    /**
     * Get previous period start date
     */
    private function getPreviousStartDate(string $period): \Carbon\Carbon
    {
        return match($period) {
            'week' => now()->subWeek()->startOfWeek(),
            'month' => now()->subMonth()->startOfMonth(),
            'quarter' => now()->subQuarter()->startOfQuarter(),
            'year' => now()->subYear()->startOfYear(),
            default => now()->subMonth()->startOfMonth(),
        };
    }
}
