<?php

namespace App\Http\Controllers;

use App\Models\AIPrediction;
use App\Models\AIRecommendation;
use App\Services\AIEngineService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

class AIEngineController extends Controller
{
    protected ?AIEngineService $aiService = null;

    public function __construct()
    {
        // Try to resolve service, but don't fail if it doesn't exist
        try {
            $this->aiService = app(AIEngineService::class);
        } catch (\Throwable $e) {
            Log::warning('AIEngineService not available: ' . $e->getMessage());
            $this->aiService = null;
        }
    }

    public function predictStock(Request $request)
    {
        if (!$this->aiService) {
            return response()->json(['error' => 'AI Engine service not available'], 503);
        }

        $request->validate([
            'raw_material_id' => 'required|exists:raw_materials,id',
        ]);

        $prediction = $this->aiService->predictStockDepletion($request->raw_material_id);

        return response()->json($prediction);
    }

    public function recommendPurchase(Request $request)
    {
        if (!$this->aiService) {
            return response()->json(['error' => 'AI Engine service not available'], 503);
        }

        $request->validate([
            'raw_material_id' => 'required|exists:raw_materials,id',
            'days_ahead' => 'nullable|integer|min:1|max:30',
        ]);

        $recommendation = $this->aiService->recommendPurchaseQuantity(
            $request->raw_material_id,
            $request->days_ahead ?? 7
        );

        return response()->json($recommendation);
    }

    public function optimizeMenu(Request $request)
    {
        if (!$this->aiService) {
            return response()->json(['error' => 'AI Engine service not available'], 503);
        }

        $request->validate([
            'menu_id' => 'required|exists:menus,id',
        ]);

        $optimizations = $this->aiService->optimizeMenuCost($request->menu_id);

        return response()->json($optimizations);
    }

    public function analyzeCostTrends(Request $request)
    {
        if (!$this->aiService) {
            return response()->json(['error' => 'AI Engine service not available'], 503);
        }

        $request->validate([
            'raw_material_id' => 'required|exists:raw_materials,id',
            'days' => 'nullable|integer|min:7|max:365',
        ]);

        $trends = $this->aiService->analyzeCostTrends(
            $request->raw_material_id,
            $request->days ?? 30
        );

        return response()->json($trends);
    }

    public function generateAll()
    {
        if (!$this->aiService) {
            return response()->json(['error' => 'AI Engine service not available'], 503);
        }

        $this->aiService->generateAllPredictions();
        return response()->json(['message' => 'All predictions and recommendations generated']);
    }

    public function predictions(Request $request)
    {
        try {
            // Check if table exists first
            if (!Schema::hasTable('ai_predictions')) {
                return response()->json([
                    'data' => [],
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => 20,
                    'total' => 0
                ], 200);
            }

            // Try to query, but catch any error
            try {
                $query = AIPrediction::query();

                if ($request->has('type') && $request->type) {
                    $query->where('type', $request->type);
                }

                if ($request->has('status') && $request->status) {
                    $query->where('status', $request->status);
                }

                $predictions = $query->orderBy('prediction_date', 'desc')->paginate(20);
                
                return response()->json($predictions);
            } catch (\Throwable $e) {
                // If query fails, return empty
                Log::error('Query error in predictions: ' . $e->getMessage());
                return response()->json([
                    'data' => [],
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => 20,
                    'total' => 0
                ], 200);
            }
        } catch (\Throwable $e) {
            // Catch any other error
            Log::error('Error in predictions method: ' . $e->getMessage());
            return response()->json([
                'data' => [],
                'current_page' => 1,
                'last_page' => 1,
                'per_page' => 20,
                'total' => 0
            ], 200);
        }
    }

    public function recommendations(Request $request)
    {
        try {
            // Check if table exists first
            if (!Schema::hasTable('ai_recommendations')) {
                return response()->json([
                    'data' => [],
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => 20,
                    'total' => 0
                ], 200);
            }

            // Try to query, but catch any error
            try {
                $query = AIRecommendation::query();

                if ($request->has('type') && $request->type) {
                    $query->where('type', $request->type);
                }

                if ($request->has('status') && $request->status) {
                    $query->where('status', $request->status);
                }

                $recommendations = $query->orderBy('created_at', 'desc')->paginate(20);
                
                return response()->json($recommendations);
            } catch (\Throwable $e) {
                // If query fails, return empty
                Log::error('Query error in recommendations: ' . $e->getMessage());
                return response()->json([
                    'data' => [],
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => 20,
                    'total' => 0
                ], 200);
            }
        } catch (\Throwable $e) {
            // Catch any other error
            Log::error('Error in recommendations method: ' . $e->getMessage());
            return response()->json([
                'data' => [],
                'current_page' => 1,
                'last_page' => 1,
                'per_page' => 20,
                'total' => 0
            ], 200);
        }
    }
}
