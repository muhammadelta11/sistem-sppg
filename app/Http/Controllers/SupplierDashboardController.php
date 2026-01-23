<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\SupplierPriceQuery;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SupplierDashboardController extends Controller
{
    public function statistics(Request $request)
    {
        try {
            $user = auth()->user();

            // Only supplier can access
            if ($user->role?->slug !== 'supplier') {
                return $this->errorResponse('Unauthorized: Only supplier can access this endpoint', 403);
            }

            // If supplier_id is null, return empty stats (user might not be linked to supplier yet)
            if (!$user->supplier_id) {
                return $this->successResponse([
                    'purchase_orders' => ['total' => 0, 'pending' => 0, 'confirmed' => 0, 'completed' => 0],
                    'price_queries' => ['total' => 0, 'pending' => 0, 'responded' => 0],
                    'invoices' => ['total' => 0, 'sent' => 0, 'paid' => 0, 'overdue' => 0, 'total_pending_amount' => 0, 'total_paid_amount' => 0],
                    'recent_purchase_orders' => [],
                    'pending_price_queries' => [],
                    'recent_invoices' => [],
                    'period' => ['type' => $request->get('period', 'month'), 'start' => Carbon::now()->startOfMonth()->format('Y-m-d'), 'end' => Carbon::now()->format('Y-m-d')],
                ], 'Dashboard statistics retrieved successfully (no supplier linked)');
            }

            $supplierId = $user->supplier_id;
            $period = $request->get('period', 'month');
            $startDate = $this->getStartDate($period);
            $endDate = Carbon::now();

            $stats = [
                // Purchase Orders (scoped by supplier_id, but also need to consider sppg_id if needed)
                'purchase_orders' => function() use ($supplierId) {
                    try {
                        return [
                            'total' => PurchaseOrder::where('supplier_id', $supplierId)->count(),
                            'pending' => PurchaseOrder::where('supplier_id', $supplierId)->where('status', 'sent')->count(),
                            'confirmed' => PurchaseOrder::where('supplier_id', $supplierId)->where('status', 'confirmed')->count(),
                            'completed' => PurchaseOrder::where('supplier_id', $supplierId)->where('status', 'completed')->count(),
                        ];
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating purchase orders: " . $e->getMessage());
                        return ['total' => 0, 'pending' => 0, 'confirmed' => 0, 'completed' => 0];
                    }
                },

                // Price Queries
                'price_queries' => function() use ($supplierId) {
                    try {
                        return [
                            'total' => SupplierPriceQuery::where('supplier_id', $supplierId)->count(),
                            'pending' => SupplierPriceQuery::where('supplier_id', $supplierId)
                                ->where(function($q) {
                                    $q->where('status', 'pending')
                                      ->orWhere('status', 'contacted');
                                })
                                ->count(),
                            'responded' => SupplierPriceQuery::where('supplier_id', $supplierId)
                                ->where('status', 'responded')
                                ->count(),
                        ];
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating price queries: " . $e->getMessage());
                        return ['total' => 0, 'pending' => 0, 'responded' => 0];
                    }
                },

                // Invoices
                'invoices' => function() use ($supplierId, $startDate, $endDate) {
                    try {
                        return [
                            'total' => Invoice::where('supplier_id', $supplierId)->count(),
                            'sent' => Invoice::where('supplier_id', $supplierId)->where('status', 'sent')->count(),
                            'paid' => Invoice::where('supplier_id', $supplierId)->where('status', 'paid')->count(),
                            'overdue' => Invoice::where('supplier_id', $supplierId)
                                ->where('status', '!=', 'paid')
                                ->where('due_date', '<', now())
                                ->count(),
                            'total_pending_amount' => (float) (Invoice::where('supplier_id', $supplierId)
                                ->whereIn('status', ['sent', 'overdue'])
                                ->sum('total_amount') ?? 0),
                            'total_paid_amount' => (float) (Invoice::where('supplier_id', $supplierId)
                                ->where('status', 'paid')
                                ->whereBetween('updated_at', [$startDate, $endDate])
                                ->sum('total_amount') ?? 0),
                        ];
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating invoices: " . $e->getMessage());
                        return [
                            'total' => 0,
                            'sent' => 0,
                            'paid' => 0,
                            'overdue' => 0,
                            'total_pending_amount' => 0,
                            'total_paid_amount' => 0,
                        ];
                    }
                },

                // Recent Purchase Orders
                'recent_purchase_orders' => function() use ($supplierId) {
                    try {
                        return PurchaseOrder::where('supplier_id', $supplierId)
                            ->orderBy('order_date', 'desc')
                            ->limit(5)
                            ->get()
                            ->map(function ($po) {
                                return [
                                    'id' => $po->id,
                                    'po_number' => $po->po_number ?? 'N/A',
                                    'order_date' => $po->order_date?->format('Y-m-d') ?? null,
                                    'target_date' => $po->target_date?->format('Y-m-d') ?? null,
                                    'status' => $po->status ?? 'unknown',
                                    'type' => $po->type ?? 'unknown',
                                ];
                            });
                    } catch (\Exception $e) {
                        \Log::warning("Error fetching recent purchase orders: " . $e->getMessage());
                        return [];
                    }
                },

                // Pending Price Queries
                'pending_price_queries' => function() use ($supplierId) {
                    try {
                        return SupplierPriceQuery::where('supplier_id', $supplierId)
                            ->where(function($q) {
                                $q->where('status', 'pending')
                                  ->orWhere('status', 'contacted');
                            })
                            ->orderBy('created_at', 'desc')
                            ->limit(5)
                            ->with('rawMaterial:id,name,code,unit')
                            ->get()
                            ->map(function ($query) {
                                return [
                                    'id' => $query->id,
                                    'raw_material' => $query->rawMaterial ? [
                                        'id' => $query->rawMaterial->id,
                                        'name' => $query->rawMaterial->name,
                                        'code' => $query->rawMaterial->code,
                                        'unit' => $query->rawMaterial->unit,
                                    ] : null,
                                    'status' => $query->status ?? 'unknown',
                                    'created_at' => $query->created_at?->format('Y-m-d H:i') ?? null,
                                ];
                            });
                    } catch (\Exception $e) {
                        \Log::warning("Error fetching pending price queries: " . $e->getMessage());
                        return [];
                    }
                },

                // Recent Invoices
                'recent_invoices' => function() use ($supplierId) {
                    try {
                        return Invoice::where('supplier_id', $supplierId)
                            ->orderBy('invoice_date', 'desc')
                            ->limit(5)
                            ->get()
                            ->map(function ($invoice) {
                                return [
                                    'id' => $invoice->id,
                                    'invoice_number' => $invoice->invoice_number ?? 'N/A',
                                    'invoice_date' => $invoice->invoice_date?->format('Y-m-d') ?? null,
                                    'due_date' => $invoice->due_date?->format('Y-m-d') ?? null,
                                    'status' => $invoice->status ?? 'unknown',
                                    'total_amount' => (float) ($invoice->total_amount ?? 0),
                                ];
                            });
                    } catch (\Exception $e) {
                        \Log::warning("Error fetching recent invoices: " . $e->getMessage());
                        return [];
                    }
                },

                // Period info
                'period' => [
                    'type' => $period,
                    'start' => $startDate->format('Y-m-d'),
                    'end' => $endDate->format('Y-m-d'),
                ],
            ];

            // Execute closures
            foreach ($stats as $key => $value) {
                if (is_callable($value)) {
                    try {
                        $stats[$key] = $value();
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating stat {$key}: " . $e->getMessage());
                        $stats[$key] = is_array($value()) ? [] : 0;
                    }
                }
            }

            return $this->successResponse($stats, 'Dashboard statistics retrieved successfully');
        } catch (\Exception $e) {
            \Log::error('Error fetching supplier dashboard: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
            ]);
            return $this->handleException($e, 'Fetching dashboard statistics');
        }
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
}
