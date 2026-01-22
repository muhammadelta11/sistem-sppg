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
                // Purchase Orders
                'purchase_orders' => [
                    'total' => PurchaseOrder::where('supplier_id', $supplierId)->count(),
                    'pending' => PurchaseOrder::where('supplier_id', $supplierId)->where('status', 'sent')->count(),
                    'confirmed' => PurchaseOrder::where('supplier_id', $supplierId)->where('status', 'confirmed')->count(),
                    'completed' => PurchaseOrder::where('supplier_id', $supplierId)->where('status', 'completed')->count(),
                ],

                // Price Queries
                'price_queries' => [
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
                ],

                // Invoices
                'invoices' => [
                    'total' => Invoice::where('supplier_id', $supplierId)->count(),
                    'sent' => Invoice::where('supplier_id', $supplierId)->where('status', 'sent')->count(),
                    'paid' => Invoice::where('supplier_id', $supplierId)->where('status', 'paid')->count(),
                    'overdue' => Invoice::where('supplier_id', $supplierId)->where('status', 'overdue')->count(),
                    'total_pending_amount' => (float) Invoice::where('supplier_id', $supplierId)
                        ->whereIn('status', ['sent', 'overdue'])
                        ->sum('total_amount') ?? 0,
                    'total_paid_amount' => (float) Invoice::where('supplier_id', $supplierId)
                        ->where('status', 'paid')
                        ->whereBetween('updated_at', [$startDate, $endDate])
                        ->sum('total_amount') ?? 0,
                ],

                // Recent Purchase Orders
                'recent_purchase_orders' => PurchaseOrder::where('supplier_id', $supplierId)
                    ->orderBy('order_date', 'desc')
                    ->limit(5)
                    ->get()
                    ->map(function ($po) {
                        return [
                            'id' => $po->id,
                            'po_number' => $po->po_number,
                            'order_date' => $po->order_date?->format('Y-m-d') ?? null,
                            'target_date' => $po->target_date?->format('Y-m-d') ?? null,
                            'status' => $po->status,
                            'type' => $po->type,
                        ];
                    }),

                // Pending Price Queries
                'pending_price_queries' => SupplierPriceQuery::where('supplier_id', $supplierId)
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
                            'status' => $query->status,
                            'created_at' => $query->created_at?->format('Y-m-d H:i') ?? null,
                        ];
                    }),

                // Recent Invoices
                'recent_invoices' => Invoice::where('supplier_id', $supplierId)
                    ->orderBy('invoice_date', 'desc')
                    ->limit(5)
                    ->get()
                    ->map(function ($invoice) {
                        return [
                            'id' => $invoice->id,
                            'invoice_number' => $invoice->invoice_number,
                            'invoice_date' => $invoice->invoice_date?->format('Y-m-d') ?? null,
                            'due_date' => $invoice->due_date?->format('Y-m-d') ?? null,
                            'status' => $invoice->status,
                            'total_amount' => (float) ($invoice->total_amount ?? 0),
                        ];
                    }),

                // Period info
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
