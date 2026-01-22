<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class NotificationService
{
    /**
     * Create notification
     */
    public function create(array $data): Notification
    {
        return Notification::create($data);
    }

    /**
     * Send stock reminder
     */
    public function sendStockReminder(int $rawMaterialId, float $currentStock, float $minStock): void
    {
        $rawMaterial = \App\Models\RawMaterial::find($rawMaterialId);
        
        $this->create([
            'type' => 'stock_reminder',
            'title' => 'Stok Rendah: ' . $rawMaterial->name,
            'message' => "Stok {$rawMaterial->name} tersisa {$currentStock} {$rawMaterial->unit}. Minimum: {$minStock} {$rawMaterial->unit}",
            'priority' => $currentStock <= $minStock ? 'high' : 'medium',
            'channel' => 'dashboard',
            'role_id' => Role::where('slug', 'petugas-dapur')->first()?->id,
            'metadata' => [
                'raw_material_id' => $rawMaterialId,
                'current_stock' => $currentStock,
                'min_stock' => $minStock,
            ],
        ]);

        // Send WhatsApp if configured
        $this->sendWhatsAppIfEnabled('stock_reminder', [
            'raw_material' => $rawMaterial->name,
            'current_stock' => $currentStock,
            'min_stock' => $minStock,
        ]);
    }

    /**
     * Send invoice due reminder
     */
    public function sendInvoiceDueReminder(int $invoiceId): void
    {
        $invoice = \App\Models\Invoice::with('supplier')->find($invoiceId);
        
        $this->create([
            'type' => 'invoice_due',
            'title' => 'Invoice Jatuh Tempo: ' . $invoice->invoice_number,
            'message' => "Invoice {$invoice->invoice_number} dari {$invoice->supplier->name} jatuh tempo pada {$invoice->due_date->format('d/m/Y')}",
            'priority' => 'high',
            'channel' => 'dashboard',
            'role_id' => Role::where('slug', 'keuangan')->first()?->id,
            'metadata' => [
                'invoice_id' => $invoiceId,
                'amount' => $invoice->total_amount,
                'due_date' => $invoice->due_date->toDateString(),
            ],
        ]);

        $this->sendWhatsAppIfEnabled('invoice_due', [
            'invoice_number' => $invoice->invoice_number,
            'supplier' => $invoice->supplier->name,
            'amount' => $invoice->total_amount,
            'due_date' => $invoice->due_date->format('d/m/Y'),
        ]);
    }

    /**
     * Send anomaly alert
     */
    public function sendAnomalyAlert(int $alertId): void
    {
        $alert = \App\Models\AnomalyAlert::find($alertId);
        
        $this->create([
            'type' => 'anomaly_alert',
            'title' => $alert->title,
            'message' => $alert->description,
            'priority' => $this->mapSeverityToPriority($alert->severity),
            'channel' => 'dashboard',
            'role_id' => Role::where('slug', 'pimpinan')->first()?->id,
            'metadata' => [
                'alert_id' => $alertId,
                'type' => $alert->type,
                'severity' => $alert->severity,
            ],
        ]);
    }

    /**
     * Send approval request
     */
    public function sendApprovalRequest(int $approvalId): void
    {
        $approval = \App\Models\Approval::with('requester')->find($approvalId);
        
        $this->create([
            'type' => 'approval_request',
            'title' => 'Permintaan Approval: ' . ucfirst($approval->type),
            'message' => "{$approval->requester->name} meminta approval untuk {$approval->type}",
            'priority' => $approval->amount > 10000000 ? 'high' : 'medium',
            'channel' => 'dashboard',
            'role_id' => Role::where('slug', 'pimpinan')->first()?->id,
            'metadata' => [
                'approval_id' => $approvalId,
                'type' => $approval->type,
                'amount' => $approval->amount,
            ],
        ]);
    }

    /**
     * Send WhatsApp notification (if enabled)
     */
    private function sendWhatsAppIfEnabled(string $type, array $data): void
    {
        $whatsappEnabled = \App\Models\SystemConfig::getValue('whatsapp_enabled', false);
        
        if (!$whatsappEnabled) {
            return;
        }

        // TODO: Implement WhatsApp API integration
        // For now, just log
        Log::info("WhatsApp notification: {$type}", $data);
    }

    /**
     * Map severity to priority
     */
    private function mapSeverityToPriority(string $severity): string
    {
        return match($severity) {
            'critical' => 'urgent',
            'high' => 'high',
            'medium' => 'medium',
            'low' => 'low',
            default => 'medium',
        };
    }

    /**
     * Get notifications for user
     */
    public function getForUser(User $user, ?string $type = null, ?string $status = null, int $limit = 50)
    {
        try {
            if (!Schema::hasTable('notifications')) {
                return collect([]);
            }

            $query = Notification::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('role_id', $user->role_id);
            })
            ->orderBy('created_at', 'desc');

            // Filter by status if provided
            if ($status !== null && $status !== '') {
                $query->where('status', $status);
            }
            // Default: show all if no status filter
            // (removed the automatic filter for unread only)

            if ($type) {
                $query->where('type', $type);
            }

            return $query->limit($limit)->get();
        } catch (\Exception $e) {
            Log::error('NotificationService::getForUser error: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(int $notificationId, User $user): void
    {
        $notification = Notification::where('id', $notificationId)
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('role_id', $user->role_id);
            })
            ->first();

        if ($notification) {
            $notification->markAsRead();
        }
    }
}
