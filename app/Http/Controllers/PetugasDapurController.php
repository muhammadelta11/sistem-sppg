<?php

namespace App\Http\Controllers;

use App\Models\DailyCookingRecord;
use App\Models\BreakLossRecord;
use App\Models\StockMovement;
use App\Models\RawMaterial;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PetugasDapurController extends Controller
{
    /**
     * Get dashboard statistics for petugas dapur
     */
    public function statistics(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user->sppg_id) {
                return $this->errorResponse('User is not associated with an SPPG', 403);
            }

            $sppgId = $user->sppg_id;
            $period = $request->get('period', 'week'); // week, month
            $startDate = $this->getStartDate($period);
            $endDate = Carbon::now();

            $stats = [
                // Today's cooking records
                'today_cooking' => function() use ($sppgId) {
                    try {
                        $today = Carbon::today()->toDateString();
                        return [
                            'total_records' => DailyCookingRecord::where('sppg_id', $sppgId)
                                ->whereDate('cooking_date', $today)
                                ->count(),
                            'total_portions' => (int) (DailyCookingRecord::where('sppg_id', $sppgId)
                                ->whereDate('cooking_date', $today)
                                ->sum('actual_portions') ?? 0),
                            'planned_portions' => (int) (DailyCookingRecord::where('sppg_id', $sppgId)
                                ->whereDate('cooking_date', $today)
                                ->sum('planned_portions') ?? 0),
                        ];
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating today cooking: " . $e->getMessage());
                        return ['total_records' => 0, 'total_portions' => 0, 'planned_portions' => 0];
                    }
                },

                // Stock status
                'stock' => function() use ($sppgId) {
                    try {
                        $lowStockItems = RawMaterial::where('sppg_id', $sppgId)
                            ->whereNotNull('min_stock')
                            ->where('min_stock', '>', 0)
                            ->where(function($query) {
                                $query->whereColumn('current_stock', '<=', 'min_stock')
                                      ->orWhereNull('current_stock')
                                      ->orWhere('current_stock', '<=', 0);
                            })
                            ->select('id', 'name', 'code', 'current_stock', 'min_stock', 'unit')
                            ->get();

                        return [
                            'total_materials' => RawMaterial::where('sppg_id', $sppgId)->count(),
                            'low_stock' => $lowStockItems->count(),
                            'out_of_stock' => RawMaterial::where('sppg_id', $sppgId)
                                ->where(function($query) {
                                    $query->where('current_stock', '<=', 0)
                                          ->orWhereNull('current_stock');
                                })
                                ->count(),
                            'low_stock_items' => $lowStockItems->map(function ($item) {
                                return [
                                    'id' => $item->id,
                                    'name' => $item->name,
                                    'code' => $item->code,
                                    'current_stock' => (float) ($item->current_stock ?? 0),
                                    'min_stock' => (float) ($item->min_stock ?? 0),
                                    'unit' => $item->unit ?? '',
                                ];
                            }),
                        ];
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating stock status: " . $e->getMessage());
                        return [
                            'total_materials' => 0,
                            'low_stock' => 0,
                            'out_of_stock' => 0,
                            'low_stock_items' => [],
                        ];
                    }
                },

                // Recent stock movements
                'recent_movements' => function() use ($sppgId, $startDate, $endDate) {
                    try {
                        return StockMovement::where('sppg_id', $sppgId)
                            ->whereBetween('created_at', [$startDate, $endDate])
                            ->orderBy('created_at', 'desc')
                            ->limit(10)
                            ->with('rawMaterial:id,name,code,unit')
                            ->get()
                            ->map(function ($movement) {
                                return [
                                    'id' => $movement->id,
                                    'type' => $movement->type === 'in' ? 'in' : ($movement->type === 'out' ? 'out' : 'adjustment'),
                                    'quantity' => (float) ($movement->quantity ?? 0),
                                    'unit' => $movement->unit ?? ($movement->rawMaterial ? $movement->rawMaterial->unit : ''),
                                    'source' => $movement->source ?? 'unknown',
                                    'created_at' => $movement->created_at,
                                    'raw_material' => $movement->rawMaterial ? [
                                        'id' => $movement->rawMaterial->id,
                                        'name' => $movement->rawMaterial->name,
                                        'code' => $movement->rawMaterial->code,
                                        'unit' => $movement->rawMaterial->unit,
                                    ] : null,
                                ];
                            });
                    } catch (\Exception $e) {
                        \Log::warning("Error fetching recent movements: " . $e->getMessage());
                        return [];
                    }
                },

                // Break/Loss records
                'break_loss' => function() use ($sppgId, $startDate, $endDate) {
                    try {
                        $today = Carbon::today()->toDateString();
                        return [
                            'today' => BreakLossRecord::where('sppg_id', $sppgId)
                                ->whereDate('record_date', $today)
                                ->count(),
                            'this_week' => BreakLossRecord::where('sppg_id', $sppgId)
                                ->whereBetween('record_date', [$startDate->toDateString(), $endDate->toDateString()])
                                ->count(),
                            'total_value' => (float) (BreakLossRecord::where('sppg_id', $sppgId)
                                ->whereBetween('record_date', [$startDate->toDateString(), $endDate->toDateString()])
                                ->sum('estimated_value') ?? 0),
                        ];
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating break loss: " . $e->getMessage());
                        return ['today' => 0, 'this_week' => 0, 'total_value' => 0];
                    }
                },

                // Recent purchases (for receiving)
                'recent_purchases' => function() use ($sppgId, $startDate, $endDate) {
                    try {
                        return Purchase::where('sppg_id', $sppgId)
                            ->whereBetween('purchase_date', [$startDate->toDateString(), $endDate->toDateString()])
                            ->where('status', '!=', 'cancelled')
                            ->orderBy('purchase_date', 'desc')
                            ->limit(5)
                            ->with('supplier:id,name')
                            ->get()
                            ->map(function ($purchase) {
                                return [
                                    'id' => $purchase->id,
                                    'purchase_number' => $purchase->purchase_number ?? 'N/A',
                                    'purchase_date' => $purchase->purchase_date ? $purchase->purchase_date->format('Y-m-d') : null,
                                    'status' => $purchase->status ?? 'unknown',
                                    'total_amount' => (float) ($purchase->total_amount ?? 0),
                                    'supplier' => $purchase->supplier ? [
                                        'id' => $purchase->supplier->id,
                                        'name' => $purchase->supplier->name,
                                    ] : null,
                                ];
                            });
                    } catch (\Exception $e) {
                        \Log::warning("Error fetching recent purchases: " . $e->getMessage());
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
            \Log::error('Error fetching petugas dapur dashboard: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id(),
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
            default => Carbon::now()->startOfWeek(),
        };
    }
}
