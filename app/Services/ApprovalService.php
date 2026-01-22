<?php

namespace App\Services;

use App\Models\Approval;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ApprovalService
{
    protected NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Request approval
     */
    public function requestApproval(string $approvableType, int $approvableId, string $type, User $requester, ?float $amount = null, ?string $notes = null): Approval
    {
        $approval = Approval::create([
            'approvable_type' => $approvableType,
            'approvable_id' => $approvableId,
            'type' => $type,
            'status' => 'pending',
            'amount' => $amount,
            'request_notes' => $notes,
            'requested_by' => $requester->id,
            'requested_at' => now(),
        ]);

        // Send notification
        $this->notificationService->sendApprovalRequest($approval->id);

        return $approval;
    }

    /**
     * Approve
     */
    public function approve(int $approvalId, User $approver, ?string $notes = null): Approval
    {
        $approval = Approval::findOrFail($approvalId);
        
        $approval->approve($approver, $notes);

        // Notify requester
        $this->notifyApprovalStatus($approval, 'approved');

        return $approval->fresh();
    }

    /**
     * Reject
     */
    public function reject(int $approvalId, User $approver, string $reason): Approval
    {
        $approval = Approval::findOrFail($approvalId);
        
        $approval->reject($approver, $reason);

        // Notify requester
        $this->notifyApprovalStatus($approval, 'rejected');

        return $approval->fresh();
    }

    /**
     * Get pending approvals for role
     */
    public function getPendingApprovals(?string $roleSlug = null)
    {
        try {
            if (!Schema::hasTable('approvals')) {
                return collect([]);
            }

            $query = Approval::where('status', 'pending')
                ->with(['requester'])
                ->orderBy('requested_at', 'desc');

            return $query->get();
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('ApprovalService::getPendingApprovals error: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Check if approval required
     */
    public function isApprovalRequired(string $type, float $amount): bool
    {
        $threshold = \App\Models\SystemConfig::getValue("approval_threshold_{$type}", 10000000);
        return $amount >= $threshold;
    }

    /**
     * Notify approval status
     */
    private function notifyApprovalStatus(Approval $approval, string $status): void
    {
        $this->notificationService->create([
            'type' => 'approval_' . $status,
            'title' => 'Approval ' . ucfirst($status),
            'message' => "Permintaan approval Anda untuk {$approval->type} telah {$status}",
            'priority' => 'medium',
            'channel' => 'dashboard',
            'user_id' => $approval->requested_by,
            'metadata' => [
                'approval_id' => $approval->id,
                'type' => $approval->type,
                'status' => $status,
            ],
        ]);
    }
}
