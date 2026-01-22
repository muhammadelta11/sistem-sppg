<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = auth()->user();
            $query = PurchaseOrder::with('supplier', 'items.rawMaterial', 'creator');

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

            // Filter by type
            if ($request->has('type')) {
                $query->where('type', $request->type);
            }

            $purchaseOrders = $query->orderBy('order_date', 'desc')->paginate(20);

            return $this->successResponse($purchaseOrders, 'Purchase orders retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching purchase orders');
        }
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        try {
            $user = auth()->user();

            // Check if supplier can access this PO
            if ($user->role?->slug === 'supplier' && $user->supplier_id) {
                if ($purchaseOrder->supplier_id !== $user->supplier_id) {
                    return $this->errorResponse('Unauthorized access to this purchase order', 403);
                }
            }

            return $this->successResponse(
                $purchaseOrder->load('supplier', 'items.rawMaterial', 'creator', 'purchases'),
                'Purchase order retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching purchase order');
        }
    }

    public function confirm(PurchaseOrder $purchaseOrder, Request $request)
    {
        try {
            $user = auth()->user();

            // Only supplier can confirm their own PO
            if ($user->role?->slug !== 'supplier' || !$user->supplier_id) {
                return $this->errorResponse('Only supplier can confirm purchase orders', 403);
            }

            if ($purchaseOrder->supplier_id !== $user->supplier_id) {
                return $this->errorResponse('Unauthorized access to this purchase order', 403);
            }

            $validated = $request->validate([
                'notes' => 'nullable|string',
            ]);

            $purchaseOrder->update([
                'status' => 'confirmed',
                'notes' => $validated['notes'] ?? $purchaseOrder->notes,
            ]);

            return $this->successResponse($purchaseOrder->fresh()->load('supplier', 'items'), 'Purchase order confirmed successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Confirming purchase order');
        }
    }

    public function reject(PurchaseOrder $purchaseOrder, Request $request)
    {
        try {
            $user = auth()->user();

            // Only supplier can reject their own PO
            if ($user->role?->slug !== 'supplier' || !$user->supplier_id) {
                return $this->errorResponse('Only supplier can reject purchase orders', 403);
            }

            if ($purchaseOrder->supplier_id !== $user->supplier_id) {
                return $this->errorResponse('Unauthorized access to this purchase order', 403);
            }

            $validated = $request->validate([
                'reason' => 'required|string',
            ]);

            $purchaseOrder->update([
                'status' => 'cancelled',
                'notes' => ($purchaseOrder->notes ? $purchaseOrder->notes . "\n\n" : '') . 'Rejected: ' . $validated['reason'],
            ]);

            return $this->successResponse($purchaseOrder->fresh()->load('supplier', 'items'), 'Purchase order rejected successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Rejecting purchase order');
        }
    }
}
