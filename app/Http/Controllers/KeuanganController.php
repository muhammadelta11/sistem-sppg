<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\DailyBalance;
use App\Models\Purchase;
use App\Models\Billing;
use Illuminate\Http\Request;
use Carbon\Carbon;

class KeuanganController extends Controller
{
    /**
     * Get dashboard statistics for keuangan
     */
    public function statistics(Request $request)
    {
        try {
            $period = $request->get('period', 'month'); // week, month
            $startDate = $this->getStartDate($period);
            $endDate = Carbon::now();

            // Current balance - with error handling
            $latestBalance = DailyBalance::latest('balance_date')->first();
            $todayBalance = DailyBalance::whereDate('balance_date', Carbon::today())->first();

            $stats = [
                // Current balance
                'balance' => [
                    'current' => (float) ($latestBalance?->closing_balance ?? 0),
                    'opening' => (float) ($todayBalance?->opening_balance ?? 0),
                    'income' => (float) ($todayBalance?->income ?? 0),
                    'expense' => (float) ($todayBalance?->expense ?? 0),
                ],

                // Invoice statistics
                'invoices' => [
                    'pending' => (int) Invoice::where('status', 'sent')->count(),
                    'overdue' => (int) Invoice::where('status', 'overdue')->count(),
                    'paid' => (int) Invoice::where('status', 'paid')->count(),
                    'total_pending_amount' => (float) (Invoice::where('status', 'sent')->sum('total_amount') ?? 0),
                    'total_overdue_amount' => (float) (Invoice::where('status', 'overdue')->sum('total_amount') ?? 0),
                    'total_paid_amount' => (float) (Invoice::where('status', 'paid')
                        ->whereBetween('updated_at', [$startDate, $endDate])
                        ->sum('total_amount') ?? 0),
                ],

                // Recent invoices
                'recent_invoices' => Invoice::with('supplier:id,name')
                    ->whereBetween('invoice_date', [$startDate, $endDate])
                    ->orderBy('invoice_date', 'desc')
                    ->limit(10)
                    ->get()
                    ->map(function ($invoice) {
                        return [
                            'id' => $invoice->id,
                            'invoice_number' => $invoice->invoice_number,
                            'invoice_date' => $invoice->invoice_date?->format('Y-m-d') ?? null,
                            'due_date' => $invoice->due_date?->format('Y-m-d') ?? null,
                            'status' => $invoice->status,
                            'total_amount' => (float) ($invoice->total_amount ?? 0),
                            'supplier' => $invoice->supplier ? [
                                'id' => $invoice->supplier->id,
                                'name' => $invoice->supplier->name,
                            ] : null,
                        ];
                    }),

                // Pending payments (invoices that need payment)
                'pending_payments' => Invoice::with('supplier:id,name')
                    ->whereIn('status', ['sent', 'overdue'])
                    ->orderBy('due_date', 'asc')
                    ->limit(10)
                    ->get()
                    ->map(function ($invoice) {
                        $daysOverdue = 0;
                        if ($invoice->due_date) {
                            try {
                                $daysOverdue = Carbon::parse($invoice->due_date)->diffInDays(Carbon::now(), false);
                            } catch (\Exception $e) {
                                $daysOverdue = 0;
                            }
                        }
                        return [
                            'id' => $invoice->id,
                            'invoice_number' => $invoice->invoice_number,
                            'invoice_date' => $invoice->invoice_date?->format('Y-m-d') ?? null,
                            'due_date' => $invoice->due_date?->format('Y-m-d') ?? null,
                            'status' => $invoice->status,
                            'total_amount' => (float) ($invoice->total_amount ?? 0),
                            'days_overdue' => $daysOverdue,
                            'supplier' => $invoice->supplier ? [
                                'id' => $invoice->supplier->id,
                                'name' => $invoice->supplier->name,
                            ] : null,
                        ];
                    }),

                // Billing statistics
                'billings' => [
                    'pending' => (int) Billing::where('status', 'pending')->count(),
                    'sent' => (int) Billing::where('status', 'sent')->count(),
                    'paid' => (int) Billing::where('status', 'paid')->count(),
                    'total_pending_amount' => (float) (Billing::where('status', 'pending')->sum('total_amount') ?? 0),
                    'total_sent_amount' => (float) (Billing::where('status', 'sent')->sum('total_amount') ?? 0),
                    'total_paid_amount' => (float) (Billing::where('status', 'paid')
                        ->whereBetween('updated_at', [$startDate, $endDate])
                        ->sum('total_amount') ?? 0),
                ],

                // Financial summary
                'financial_summary' => [
                    'total_income' => (float) (DailyBalance::whereBetween('balance_date', [$startDate, $endDate])->sum('income') ?? 0),
                    'total_expense' => (float) (DailyBalance::whereBetween('balance_date', [$startDate, $endDate])->sum('expense') ?? 0),
                    'net_income' => 0, // Will be calculated
                ],

                // Period info
                'period' => [
                    'type' => $period,
                    'start' => $startDate->format('Y-m-d'),
                    'end' => $endDate->format('Y-m-d'),
                ],
            ];

            // Calculate net income
            $stats['financial_summary']['net_income'] = $stats['financial_summary']['total_income'] - $stats['financial_summary']['total_expense'];

            return $this->successResponse($stats, 'Dashboard statistics retrieved successfully');
        } catch (\Exception $e) {
            \Log::error('KeuanganController::statistics error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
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
