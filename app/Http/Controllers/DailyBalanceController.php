<?php

namespace App\Http\Controllers;

use App\Services\DailyBalanceService;
use App\Models\DailyBalance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DailyBalanceController extends Controller
{
    public function __construct(
        private DailyBalanceService $dailyBalanceService
    ) {}

    public function realTime()
    {
        try {
            $balance = $this->dailyBalanceService->getRealTimeBalance();

            return response()->json($balance);
        } catch (\Exception $e) {
            // Return default values if there's an error (e.g., no data yet)
            return response()->json([
                'date' => now()->format('Y-m-d'),
                'opening_balance' => 0,
                'income' => 0,
                'expense' => 0,
                'closing_balance' => 0,
                'pending_income' => 0,
                'pending_expense' => 0,
                'projected_balance' => 0,
            ]);
        }
    }

    public function show(Request $request)
    {
        $date = $request->date ? Carbon::parse($request->date) : Carbon::today();

        $balance = $this->dailyBalanceService->calculateDailyBalance($date);

        return response()->json($balance);
    }

    /**
     * Set opening balance manually for a specific date
     * Only accessible by admin/keuangan role
     */
    public function setOpeningBalance(Request $request)
    {
        try {
            $validated = $request->validate([
                'date' => 'required|date',
                'opening_balance' => 'required|numeric|min:0',
                'notes' => 'nullable|string',
            ]);

            $date = Carbon::parse($validated['date']);

            // Get or create daily balance for the date
            $balance = DailyBalance::firstOrNew(['balance_date' => $date]);
            
            // Set opening balance manually
            $balance->opening_balance = $validated['opening_balance'];
            
            // Recalculate closing balance based on new opening balance
            if ($balance->exists) {
                $balance->closing_balance = $balance->opening_balance + $balance->income - $balance->expense;
            } else {
                // If new, calculate income and expense first
                $balance = $this->dailyBalanceService->calculateDailyBalance($date);
                $balance->opening_balance = $validated['opening_balance'];
                $balance->closing_balance = $balance->opening_balance + $balance->income - $balance->expense;
            }

            if (!empty($validated['notes'])) {
                $balance->notes = $validated['notes'];
            }

            $balance->save();

            // Recalculate subsequent days if needed
            $this->dailyBalanceService->recalculatePeriod($date->copy()->addDay(), Carbon::today());

            return $this->successResponse($balance, 'Saldo awal berhasil diatur');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Setting opening balance');
        }
    }

    /**
     * Get balance history
     */
    public function history(Request $request)
    {
        try {
            $dateFrom = $request->date_from ? Carbon::parse($request->date_from) : Carbon::today()->subDays(30);
            $dateTo = $request->date_to ? Carbon::parse($request->date_to) : Carbon::today();

            $balances = DailyBalance::whereBetween('balance_date', [$dateFrom, $dateTo])
                ->orderBy('balance_date', 'desc')
                ->get();

            return $this->successResponse($balances, 'Balance history retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching balance history');
        }
    }
}
