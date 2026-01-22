<?php

namespace App\Http\Controllers;

use App\Models\Approval;
use App\Services\ApprovalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ApprovalController extends Controller
{
    protected ApprovalService $approvalService;

    public function __construct(ApprovalService $approvalService)
    {
        $this->approvalService = $approvalService;
    }

    public function index(Request $request)
    {
        try {
            // Check if table exists
            if (!Schema::hasTable('approvals')) {
                return response()->json(['data' => []]);
            }

            $query = Approval::with(['requester', 'approver']);

            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            if ($request->has('type')) {
                $query->where('type', $request->type);
            }

            if ($request->has('limit')) {
                $approvals = $query->orderBy('requested_at', 'desc')->limit($request->limit)->get();
                return response()->json(['data' => $approvals]);
            }

            return response()->json($query->orderBy('requested_at', 'desc')->paginate(20));
        } catch (\Exception $e) {
            \Log::error('ApprovalController::index error: ' . $e->getMessage());
            if ($request->has('limit')) {
                return response()->json(['data' => []], 200);
            }
            return response()->json(['data' => [], 'current_page' => 1, 'last_page' => 1, 'per_page' => 20, 'total' => 0], 200);
        }
    }

    public function request(Request $request)
    {
        $validated = $request->validate([
            'approvable_type' => 'required|string',
            'approvable_id' => 'required|integer',
            'type' => 'required|string|in:invoice,purchase_order,purchase,procurement,other',
            'amount' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        $approval = $this->approvalService->requestApproval(
            $validated['approvable_type'],
            $validated['approvable_id'],
            $validated['type'],
            auth()->user(),
            $validated['amount'] ?? null,
            $validated['notes'] ?? null
        );

        return response()->json($approval, 201);
    }

    public function approve(Approval $approval, Request $request)
    {
        $request->validate([
            'notes' => 'nullable|string',
        ]);

        $approval = $this->approvalService->approve(
            $approval->id,
            auth()->user(),
            $request->notes
        );

        return response()->json($approval);
    }

    public function reject(Approval $approval, Request $request)
    {
        $request->validate([
            'reason' => 'required|string',
        ]);

        $approval = $this->approvalService->reject(
            $approval->id,
            auth()->user(),
            $request->reason
        );

        return response()->json($approval);
    }

    public function pending()
    {
        try {
            if (!Schema::hasTable('approvals')) {
                return response()->json([]);
            }
            $approvals = $this->approvalService->getPendingApprovals();
            return response()->json($approvals);
        } catch (\Exception $e) {
            \Log::error('ApprovalController::pending error: ' . $e->getMessage());
            return response()->json([], 200);
        }
    }
}
