<?php

namespace App\Http\Controllers;

use App\Models\SupplierPriceQuery;
use Illuminate\Http\Request;

class SupplierPriceQueryController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = auth()->user();
            $query = SupplierPriceQuery::with('rawMaterial', 'supplier', 'supplierContact');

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

            $priceQueries = $query->orderBy('created_at', 'desc')->paginate(20);

            return $this->successResponse($priceQueries, 'Price queries retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching price queries');
        }
    }

    public function show(SupplierPriceQuery $supplierPriceQuery)
    {
        try {
            $user = auth()->user();

            // Check if supplier can access this query
            if ($user->role?->slug === 'supplier' && $user->supplier_id) {
                if ($supplierPriceQuery->supplier_id !== $user->supplier_id) {
                    return $this->errorResponse('Unauthorized access to this price query', 403);
                }
            }

            return $this->successResponse(
                $supplierPriceQuery->load('rawMaterial', 'supplier', 'supplierContact'),
                'Price query retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching price query');
        }
    }

    public function respond(SupplierPriceQuery $supplierPriceQuery, Request $request)
    {
        try {
            $user = auth()->user();

            // Only supplier can respond to their own queries
            if ($user->role?->slug !== 'supplier' || !$user->supplier_id) {
                return $this->errorResponse('Only supplier can respond to price queries', 403);
            }

            if ($supplierPriceQuery->supplier_id !== $user->supplier_id) {
                return $this->errorResponse('Unauthorized access to this price query', 403);
            }

            $validated = $request->validate([
                'quoted_price' => 'required|numeric|min:0',
                'quoted_stock' => 'nullable|numeric|min:0',
                'response_notes' => 'nullable|string',
                'recommendation' => 'nullable|string|in:buy,wait,alternative',
            ]);

            $supplierPriceQuery->update([
                'quoted_price' => $validated['quoted_price'],
                'quoted_stock' => $validated['quoted_stock'] ?? null,
                'response_notes' => $validated['response_notes'] ?? null,
                'recommendation' => $validated['recommendation'] ?? null,
                'status' => 'responded',
                'responded_at' => now(),
            ]);

            return $this->successResponse(
                $supplierPriceQuery->fresh()->load('rawMaterial', 'supplier'),
                'Price query responded successfully'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Responding to price query');
        }
    }
}
