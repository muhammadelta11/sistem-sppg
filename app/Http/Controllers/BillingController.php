<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Services\BillingService;
use App\Services\DailyBalanceService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BillingController extends Controller
{
    public function __construct(
        private BillingService $billingService,
        private DailyBalanceService $dailyBalanceService
    ) {}

    public function index(Request $request)
    {
        try {
            $billings = Billing::with('institution', 'items')
                ->when($request->status, fn($q) => $q->where('status', $request->status))
                ->when($request->institution_id, fn($q) => $q->where('institution_id', $request->institution_id))
                ->orderBy('billing_date', 'desc')
                ->paginate(20);

            return $this->successResponse($billings, 'Billings retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching billings');
        }
    }

    public function show(Billing $billing)
    {
        try {
            return $this->successResponse(
                $billing->load('institution', 'items', 'creator'),
                'Billing retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching billing');
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'institution_id' => 'required|exists:institutions,id',
                'billing_date' => 'required|date',
                'due_date' => 'required|date|after_or_equal:billing_date',
                'period_start' => 'required|date',
                'period_end' => 'required|date|after_or_equal:period_start',
                'total_amount' => 'required|numeric|min:0',
                'notes' => 'nullable|string',
                'items' => 'required|array|min:1',
                'items.*.menu_item_id' => 'nullable|exists:menu_items,id',
                'items.*.description' => 'required|string',
                'items.*.quantity' => 'required|numeric|min:0',
                'items.*.unit_price' => 'required|numeric|min:0',
            ]);

            $billing = $this->billingService->createBilling($validated, auth()->user());

            return $this->successResponse($billing->load('institution', 'items'), 'Billing created successfully', 201);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Creating billing');
        }
    }

    public function update(Request $request, Billing $billing)
    {
        try {
            $validated = $request->validate([
                'institution_id' => 'required|exists:institutions,id',
                'billing_date' => 'required|date',
                'due_date' => 'required|date|after_or_equal:billing_date',
                'period_start' => 'required|date',
                'period_end' => 'required|date|after_or_equal:period_start',
                'total_amount' => 'required|numeric|min:0',
                'notes' => 'nullable|string',
            ]);

            $billing->update($validated);

            return $this->successResponse($billing->fresh()->load('institution', 'items'), 'Billing updated successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Updating billing');
        }
    }

    public function markAsPaid(Billing $billing, Request $request)
    {
        try {
            $validated = $request->validate([
                'paid_amount' => 'required|numeric|min:0',
            ]);

            $paidAmount = min($validated['paid_amount'], $billing->total_amount);
            $wasPaid = $billing->status === 'paid';
            
            $billing->update([
                'paid_amount' => $paidAmount,
                'status' => $paidAmount >= $billing->total_amount ? 'paid' : $billing->status,
            ]);

            // Update DailyBalance real-time jika status berubah jadi paid
            if ($billing->status === 'paid' && !$wasPaid) {
                try {
                    // Recalculate balance untuk tanggal billing
                    $billingDate = Carbon::parse($billing->billing_date);
                    $this->dailyBalanceService->calculateDailyBalance($billingDate);
                    
                    // Juga recalculate hari ini jika berbeda
                    if (!$billingDate->isToday()) {
                        $this->dailyBalanceService->calculateDailyBalance(Carbon::today());
                    }
                } catch (\Exception $e) {
                    // Log error tapi jangan gagalkan update billing
                    \Log::warning('Failed to update DailyBalance after billing payment: ' . $e->getMessage());
                }
            }

            return $this->successResponse($billing->fresh()->load('institution', 'items'), 'Billing payment updated successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Updating billing payment');
        }
    }

    public function destroy(Billing $billing)
    {
        try {
            $billing->delete();
            return $this->successResponse(null, 'Billing deleted successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Deleting billing');
        }
    }
}
