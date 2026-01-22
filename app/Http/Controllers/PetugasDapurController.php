<?php

namespace App\Http\Controllers;

use App\Models\DailyCookingRecord;
use App\Models\BreakLossRecord;
use App\Models\StockMovement;
use App\Models\RawMaterial;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PetugasDapurController extends Controller
{
    /**
     * Get dashboard statistics for petugas dapur
     */
    public function statistics(Request $request)
    {
        try {
            $period = $request->get('period', 'week'); // week, month
            $startDate = $this->getStartDate($period);
            $endDate = Carbon::now();

            $stats = [
                // Today's cooking records
                'today_cooking' => [
                    'total_records' => DailyCookingRecord::whereDate('cooking_date', Carbon::today())->count(),
                    'total_portions' => (int) DailyCookingRecord::whereDate('cooking_date', Carbon::today())->sum('actual_portions') ?? 0,
                    'planned_portions' => (int) DailyCookingRecord::whereDate('cooking_date', Carbon::today())->sum('planned_portions') ?? 0,
                ],

                // Stock status
                'stock' => [
                    'total_materials' => RawMaterial::count(),
                    'low_stock' => RawMaterial::whereRaw('current_stock <= min_stock')->count(),
                    'out_of_stock' => RawMaterial::where('current_stock', '<=', 0)->count(),
                    'low_stock_items' => RawMaterial::whereRaw('current_stock <= min_stock')
                        ->select('id', 'name', 'code', 'current_stock', 'min_stock', 'unit')
                        ->get(),
                ],

                // Recent stock movements
                'recent_movements' => StockMovement::whereBetween('created_at', [$startDate, $endDate])
                    ->orderBy('created_at', 'desc')
                    ->limit(10)
                    ->with('rawMaterial:id,name,code,unit')
                    ->get()
                    ->map(function ($movement) {
                        return [
                            'id' => $movement->id,
                            'type' => $movement->type === 'in' ? 'in' : ($movement->type === 'out' ? 'out' : 'adjustment'),
                            'quantity' => $movement->quantity,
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
                    }),

                // Break/Loss records
                'break_loss' => [
                    'today' => BreakLossRecord::whereDate('record_date', Carbon::today())->count(),
                    'this_week' => BreakLossRecord::whereBetween('record_date', [$startDate, $endDate])->count(),
                    'total_value' => (float) BreakLossRecord::whereBetween('record_date', [$startDate, $endDate])->sum('estimated_value') ?? 0,
                ],

                // Recent purchases (for receiving)
                'recent_purchases' => Purchase::whereBetween('purchase_date', [$startDate, $endDate])
                    ->where('status', '!=', 'cancelled')
                    ->orderBy('purchase_date', 'desc')
                    ->limit(5)
                    ->with('supplier:id,name')
                    ->get()
                    ->map(function ($purchase) {
                        return [
                            'id' => $purchase->id,
                            'purchase_number' => $purchase->purchase_number,
                            'purchase_date' => $purchase->purchase_date,
                            'status' => $purchase->status,
                            'total_amount' => $purchase->total_amount,
                            'supplier' => $purchase->supplier ? [
                                'id' => $purchase->supplier->id,
                                'name' => $purchase->supplier->name,
                            ] : null,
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
            default => Carbon::now()->startOfWeek(),
        };
    }
}
