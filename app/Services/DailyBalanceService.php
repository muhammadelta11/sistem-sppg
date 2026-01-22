<?php

namespace App\Services;

use App\Models\DailyBalance;
use App\Models\Purchase;
use App\Models\Invoice;
use App\Models\Billing;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DailyBalanceService
{
    /**
     * Calculate daily balance untuk tanggal tertentu
     */
    public function calculateDailyBalance(Carbon $date): DailyBalance
    {
        // Get opening balance (closing balance hari sebelumnya)
        $previousBalance = DailyBalance::where('balance_date', $date->copy()->subDay())->first();
        $openingBalance = $previousBalance?->closing_balance ?? 0;

        // Calculate income (dari billings yang sudah dibayar)
        $income = Billing::where('status', 'paid')
            ->whereDate('billing_date', $date)
            ->sum(DB::raw('COALESCE(paid_amount, 0)'));

        // Calculate expense (hanya dari invoices yang sudah dibayar)
        // Tidak menghitung dari purchase karena purchase sudah di-cover oleh invoice
        $expense = Invoice::where('status', 'paid')
            ->whereDate('invoice_date', $date)
            ->sum(DB::raw('COALESCE(paid_amount, total_amount, 0)'));

        $closingBalance = $openingBalance + $income - $expense;

        // Update or create daily balance
        $balance = DailyBalance::updateOrCreate(
            ['balance_date' => $date],
            [
                'opening_balance' => $openingBalance,
                'income' => $income,
                'expense' => $expense,
                'closing_balance' => $closingBalance,
            ]
        );

        return $balance;
    }

    /**
     * Calculate real-time balance untuk hari ini
     */
    public function getRealTimeBalance(): array
    {
        $today = Carbon::today();
        
        // Get today's balance atau calculate
        $balance = DailyBalance::where('balance_date', $today)->first();
        
        if (!$balance) {
            $balance = $this->calculateDailyBalance($today);
        }

        // Get pending income (billings yang belum dibayar)
        $pendingIncome = Billing::where('status', '!=', 'paid')
            ->where('due_date', '>=', $today)
            ->sum(DB::raw('COALESCE(total_amount, 0) - COALESCE(paid_amount, 0)'));

        // Get pending expense (invoices yang belum dibayar)
        $pendingExpense = Invoice::where('status', '!=', 'paid')
            ->where('due_date', '>=', $today)
            ->sum(DB::raw('COALESCE(total_amount, 0) - COALESCE(paid_amount, 0)'));

        return [
            'date' => $today->format('Y-m-d'),
            'opening_balance' => $balance->opening_balance,
            'income' => $balance->income,
            'expense' => $balance->expense,
            'closing_balance' => $balance->closing_balance,
            'pending_income' => $pendingIncome,
            'pending_expense' => $pendingExpense,
            'projected_balance' => $balance->closing_balance + $pendingIncome - $pendingExpense,
        ];
    }

    /**
     * Recalculate balance untuk periode tertentu
     */
    public function recalculatePeriod(Carbon $startDate, Carbon $endDate): void
    {
        $currentDate = $startDate->copy();
        
        while ($currentDate <= $endDate) {
            $this->calculateDailyBalance($currentDate);
            $currentDate->addDay();
        }
    }
}
