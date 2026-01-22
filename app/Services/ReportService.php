<?php

namespace App\Services;

use App\Models\Purchase;
use App\Models\Invoice;
use App\Models\DailyBalance;
use App\Models\DailyCookingRecord;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * Generate cash flow report
     */
    public function generateCashFlowReport(Carbon $startDate, Carbon $endDate): array
    {
        try {
            $incomes = DailyBalance::whereBetween('balance_date', [$startDate, $endDate])
                ->sum('income');
            
            $expenses = DailyBalance::whereBetween('balance_date', [$startDate, $endDate])
                ->sum('expense');

            // Get opening balance (from day before start date)
            $openingBalance = DailyBalance::where('balance_date', $startDate->copy()->subDay())
                ->value('closing_balance') ?? 0;

            // Get closing balance (from end date)
            $closingBalance = DailyBalance::where('balance_date', $endDate)
                ->value('closing_balance') ?? 0;

            $dailyData = DailyBalance::whereBetween('balance_date', [$startDate, $endDate])
                ->orderBy('balance_date')
                ->get()
                ->map(function ($balance) {
                    return [
                        'date' => $balance->balance_date->format('Y-m-d'),
                        'opening_balance' => $balance->opening_balance,
                        'income' => $balance->income,
                        'expense' => $balance->expense,
                        'closing_balance' => $balance->closing_balance,
                    ];
                });

            return [
                'period' => [
                    'start' => $startDate->format('Y-m-d'),
                    'end' => $endDate->format('Y-m-d'),
                ],
                'summary' => [
                    'opening_balance' => $openingBalance,
                    'closing_balance' => $closingBalance,
                    'total_income' => $incomes ?? 0,
                    'total_expense' => $expenses ?? 0,
                    'net_balance' => ($incomes ?? 0) - ($expenses ?? 0),
                ],
                'daily' => $dailyData,
            ];
        } catch (\Exception $e) {
            \Log::error('ReportService::generateCashFlowReport error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Generate cost per portion report
     */
    public function generateCostPerPortionReport(Carbon $startDate, Carbon $endDate): array
    {
        $records = DailyCookingRecord::whereBetween('cooking_date', [$startDate, $endDate])
            ->with('menuItem')
            ->get();

        $totalCost = 0;
        $totalPortions = 0;

        foreach ($records as $record) {
            $cost = $this->calculateMenuItemCost($record->menuItem);
            $totalCost += $cost * $record->actual_portions;
            $totalPortions += $record->actual_portions;
        }

        $avgCostPerPortion = $totalPortions > 0 ? $totalCost / $totalPortions : 0;

        return [
            'period' => [
                'start' => $startDate->format('Y-m-d'),
                'end' => $endDate->format('Y-m-d'),
            ],
            'summary' => [
                'total_cost' => $totalCost,
                'total_portions' => $totalPortions,
                'average_cost_per_portion' => $avgCostPerPortion,
            ],
            'by_menu_item' => $this->calculateCostByMenuItem($records),
        ];
    }

    /**
     * Calculate cost by menu item
     */
    private function calculateCostByMenuItem($records): array
    {
        $byMenuItem = [];

        foreach ($records as $record) {
            if (!$record || !$record->menuItem) {
                continue;
            }

            $menuItemId = $record->menu_item_id;
            $cost = $this->calculateMenuItemCost($record->menuItem);
            
            if (!isset($byMenuItem[$menuItemId])) {
                $byMenuItem[$menuItemId] = [
                    'menu_item_id' => $menuItemId,
                    'menu_item_name' => $record->menuItem->dish_name ?? $record->menuItem->name ?? 'Unknown',
                    'total_cost' => 0,
                    'total_portions' => 0,
                ];
            }

            $byMenuItem[$menuItemId]['total_cost'] += $cost * ($record->actual_portions ?? 0);
            $byMenuItem[$menuItemId]['total_portions'] += $record->actual_portions ?? 0;
        }

        // Calculate average
        foreach ($byMenuItem as &$item) {
            $item['average_cost_per_portion'] = $item['total_portions'] > 0 
                ? $item['total_cost'] / $item['total_portions'] 
                : 0;
        }

        return array_values($byMenuItem);
    }

    /**
     * Calculate menu item cost
     */
    private function calculateMenuItemCost($menuItem): float
    {
        if (!$menuItem) {
            return 0;
        }

        $totalCost = 0;

        // Load raw materials if not loaded
        if (!$menuItem->relationLoaded('rawMaterials')) {
            $menuItem->load('rawMaterials');
        }

        foreach ($menuItem->rawMaterials as $rawMaterial) {
            $quantity = $rawMaterial->pivot->quantity_per_portion ?? 0;
            
            // Get latest price from purchase items
            $latestPurchaseItem = \App\Models\PurchaseItem::where('raw_material_id', $rawMaterial->id)
                ->orderBy('created_at', 'desc')
                ->first();
            
            $latestPrice = $latestPurchaseItem?->unit_price ?? 0;
            
            $totalCost += $latestPrice * $quantity;
        }

        return $totalCost;
    }

    /**
     * Generate periodic report (monthly/weekly)
     */
    public function generatePeriodicReport(string $period = 'monthly', ?Carbon $date = null): array
    {
        $date = $date ?? Carbon::today();

        if ($period === 'monthly') {
            $startDate = $date->copy()->startOfMonth();
            $endDate = $date->copy()->endOfMonth();
        } else {
            $startDate = $date->copy()->startOfWeek();
            $endDate = $date->copy()->endOfWeek();
        }

        return [
            'period' => $period,
            'date_range' => [
                'start' => $startDate->format('Y-m-d'),
                'end' => $endDate->format('Y-m-d'),
            ],
            'cash_flow' => $this->generateCashFlowReport($startDate, $endDate),
            'cost_per_portion' => $this->generateCostPerPortionReport($startDate, $endDate),
            'purchases' => $this->getPurchaseSummary($startDate, $endDate),
            'invoices' => $this->getInvoiceSummary($startDate, $endDate),
        ];
    }

    /**
     * Get purchase summary
     */
    private function getPurchaseSummary(Carbon $startDate, Carbon $endDate): array
    {
        $purchases = Purchase::whereBetween('purchase_date', [$startDate, $endDate])
            ->with('items')
            ->get();

        // Use total_amount from purchase or calculate from items
        $totalAmount = $purchases->sum(function ($purchase) {
            if ($purchase->total_amount) {
                return $purchase->total_amount;
            }
            // Fallback: calculate from items
            return $purchase->items->sum(function ($item) {
                return ($item->quantity ?? 0) * ($item->unit_price ?? 0);
            });
        });

        return [
            'count' => $purchases->count(),
            'total_amount' => $totalAmount,
        ];
    }

    /**
     * Get invoice summary
     */
    private function getInvoiceSummary(Carbon $startDate, Carbon $endDate): array
    {
        $invoices = Invoice::whereBetween('invoice_date', [$startDate, $endDate])->get();

        return [
            'count' => $invoices->count(),
            'total_amount' => $invoices->sum('total_amount'),
            'paid_amount' => $invoices->where('status', 'paid')->sum('total_amount'),
            'unpaid_amount' => $invoices->where('status', '!=', 'paid')->sum('total_amount'),
        ];
    }
}
