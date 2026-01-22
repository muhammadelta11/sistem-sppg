<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class NotificationController extends Controller
{
    protected NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index(Request $request)
    {
        try {
            if (!Schema::hasTable('notifications')) {
                return response()->json(['data' => []]);
            }

            $user = auth()->user();
            if (!$user) {
                return response()->json(['data' => []]);
            }

            $notifications = $this->notificationService->getForUser(
                $user,
                $request->type,
                $request->status, // Pass status filter
                $request->limit ?? 50
            );

            return response()->json(['data' => $notifications]);
        } catch (\Exception $e) {
            \Log::error('NotificationController::index error: ' . $e->getMessage());
            return response()->json(['data' => []], 200);
        }
    }

    public function markAsRead(Notification $notification)
    {
        $this->notificationService->markAsRead($notification->id, auth()->user());
        return response()->json(['message' => 'Notification marked as read']);
    }

    public function unreadCount()
    {
        try {
            if (!Schema::hasTable('notifications')) {
                return response()->json(['count' => 0]);
            }

            $user = auth()->user();
            if (!$user) {
                return response()->json(['count' => 0]);
            }

            $count = Notification::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('role_id', $user->role_id);
            })
            ->where('status', '!=', 'read')
            ->count();

            return response()->json(['count' => $count]);
        } catch (\Exception $e) {
            \Log::error('NotificationController::unreadCount error: ' . $e->getMessage());
            return response()->json(['count' => 0], 200);
        }
    }
}
