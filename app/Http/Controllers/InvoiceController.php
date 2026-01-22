<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Services\InvoiceService;
use App\Services\DailyBalanceService;
use App\Services\ApprovalService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class InvoiceController extends Controller
{
    public function __construct(
        private InvoiceService $invoiceService,
        private DailyBalanceService $dailyBalanceService,
        private ApprovalService $approvalService
    ) {}

    public function index(Request $request)
    {
        try {
            $user = auth()->user();
            $query = Invoice::with('supplier', 'items.rawMaterial');

            // Filter by supplier_id untuk supplier role
            if ($user->role?->slug === 'supplier' && $user->supplier_id) {
                $query->where('supplier_id', $user->supplier_id);
            } elseif ($request->has('supplier_id')) {
                $query->where('supplier_id', $request->supplier_id);
            }

            // Filter by status
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            // Filter overdue
            if ($request->has('overdue') && $request->overdue) {
                $query->where('due_date', '<', now())->where('status', '!=', 'paid');
            }

            $invoices = $query->orderBy('due_date', 'asc')->paginate(20);

            // Ensure all invoices have required fields
            $invoices->getCollection()->transform(function ($invoice) {
                if (!$invoice) {
                    return null;
                }
                // Ensure supplier is loaded
                if (!$invoice->relationLoaded('supplier')) {
                    $invoice->load('supplier');
                }
                return $invoice;
            });

            // Filter out null invoices
            $invoices->setCollection(
                $invoices->getCollection()->filter(fn($invoice) => $invoice !== null)
            );

            return $this->successResponse($invoices, 'Invoices retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching invoices');
        }
    }

    public function show(Invoice $invoice)
    {
        try {
            return $this->successResponse($invoice->load('supplier', 'purchase', 'items.rawMaterial'), 'Invoice retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching invoice');
        }
    }

    public function markAsPaid(Invoice $invoice, Request $request)
    {
        try {
            // Check if approval required and not approved yet
            if ($this->approvalService->isApprovalRequired('invoice', (float) $invoice->total_amount)) {
                $pendingApproval = \App\Models\Approval::where('approvable_type', Invoice::class)
                    ->where('approvable_id', $invoice->id)
                    ->where('status', 'pending')
                    ->first();
                
                if ($pendingApproval) {
                    return $this->errorResponse(
                        'Invoice ini memerlukan approval terlebih dahulu sebelum bisa dibayar.',
                        403
                    );
                }
            }

            $validated = $request->validate([
                'paid_amount' => 'required|numeric|min:0',
            ]);

            $paidAmount = min($validated['paid_amount'], $invoice->total_amount);
            $wasPaid = $invoice->status === 'paid';
            
            $invoice->update([
                'paid_amount' => $paidAmount,
                'status' => $paidAmount >= $invoice->total_amount ? 'paid' : $invoice->status,
            ]);

            // Update DailyBalance real-time jika status berubah jadi paid
            if ($invoice->status === 'paid' && !$wasPaid) {
                try {
                    // Recalculate balance untuk tanggal invoice
                    $invoiceDate = Carbon::parse($invoice->invoice_date);
                    $this->dailyBalanceService->calculateDailyBalance($invoiceDate);
                    
                    // Juga recalculate hari ini jika berbeda
                    if (!$invoiceDate->isToday()) {
                        $this->dailyBalanceService->calculateDailyBalance(Carbon::today());
                    }
                } catch (\Exception $e) {
                    // Log error tapi jangan gagalkan update invoice
                    \Log::warning('Failed to update DailyBalance after invoice payment: ' . $e->getMessage());
                }
            }

            return $this->successResponse($invoice->fresh(), 'Invoice payment updated successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Updating invoice payment');
        }
    }
}
