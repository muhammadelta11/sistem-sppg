<?php

namespace App\Http\Controllers;

use App\Models\AnomalyAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AnomalyAlertController extends Controller
{
    public function index(Request $request)
    {
        try {
            if (!Schema::hasTable('anomaly_alerts')) {
                if ($request->has('limit')) {
                    return response()->json([]);
                }
                return response()->json(['data' => []]);
            }

            $query = AnomalyAlert::query();

            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            if ($request->has('severity')) {
                $query->where('severity', $request->severity);
            }

            if ($request->has('type')) {
                $query->where('type', $request->type);
            }

            if ($request->has('limit')) {
                $alerts = $query->orderBy('created_at', 'desc')->limit($request->limit)->get();
                return response()->json($alerts);
            } else {
                $alerts = $query->orderBy('created_at', 'desc')->paginate(20);
                return response()->json($alerts);
            }
        } catch (\Exception $e) {
            \Log::error('AnomalyAlertController::index error: ' . $e->getMessage());
            if ($request->has('limit')) {
                return response()->json([]);
            }
            return response()->json(['data' => []], 500);
        }
    }

    public function acknowledge(AnomalyAlert $alert, Request $request)
    {
        $request->validate([
            'notes' => 'nullable|string',
        ]);

        $alert->acknowledge(auth()->user(), $request->notes);

        return response()->json([
            'message' => 'Alert acknowledged',
            'alert' => $alert->fresh()
        ]);
    }
}
