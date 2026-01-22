<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\MenuNutritionAnalysis;
use App\Models\NutritionStandard;
use App\Services\NutritionService;
use Illuminate\Http\Request;

class NutritionController extends Controller
{
    protected NutritionService $nutritionService;

    public function __construct(NutritionService $nutritionService)
    {
        $this->nutritionService = $nutritionService;
    }

    public function analyzeMenu(MenuItem $menuItem, Request $request)
    {
        $beneficiaryCategoryId = $request->input('beneficiary_category_id');
        
        $analysis = $this->nutritionService->analyzeMenuCompliance(
            $menuItem,
            $beneficiaryCategoryId
        );

        return response()->json($analysis);
    }

    public function validateMenu(MenuNutritionAnalysis $analysis, Request $request)
    {
        $request->validate([
            'notes' => 'nullable|string',
        ]);

        $this->nutritionService->validateMenu(
            $analysis,
            auth()->id(),
            $request->notes
        );

        return response()->json(['message' => 'Menu validated']);
    }

    public function getStandards(Request $request)
    {
        try {
            $request->validate([
                'beneficiary_category_id' => 'nullable|exists:beneficiary_categories,id',
                'meal_type' => 'nullable|string',
            ]);

            // If beneficiary_category_id is provided, get standards for that category
            if ($request->beneficiary_category_id) {
                $standards = $this->nutritionService->getStandardsForCategory(
                    $request->beneficiary_category_id,
                    $request->meal_type
                );
            } else {
                // Otherwise, get all standards
                $query = NutritionStandard::with('category');
                
                if ($request->meal_type) {
                    $query->where('meal_type', $request->meal_type);
                }
                
                $standards = $query->orderBy('beneficiary_category_id')->orderBy('meal_type')->get();
            }

            // Ensure we return an array/collection
            if (empty($standards)) {
                $standards = collect([]);
            }

            return $this->successResponse($standards, 'Standards retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching nutrition standards');
        }
    }

    public function storeStandard(Request $request)
    {
        $validated = $request->validate([
            'beneficiary_category_id' => 'required|exists:beneficiary_categories,id',
            'meal_type' => 'required|string',
            'calories_min' => 'nullable|numeric',
            'calories_max' => 'nullable|numeric',
            'protein_min' => 'nullable|numeric',
            'protein_max' => 'nullable|numeric',
            'carbs_min' => 'nullable|numeric',
            'carbs_max' => 'nullable|numeric',
            'fat_min' => 'nullable|numeric',
            'fat_max' => 'nullable|numeric',
            'fiber_min' => 'nullable|numeric',
            'fiber_max' => 'nullable|numeric',
            'sodium_max' => 'nullable|numeric',
            'sugar_max' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();

        $standard = NutritionStandard::create($validated);

        return response()->json($standard, 201);
    }

    public function getAnalyses(Request $request)
    {
        try {
            $query = MenuNutritionAnalysis::with(['menuItem.menu', 'category', 'validator']);

            if ($request->date) {
                $query->whereHas('menuItem', function($q) use ($request) {
                    $q->whereDate('date', $request->date);
                });
            }

            if ($request->status) {
                if ($request->status === 'pending') {
                    $query->whereNull('validated_by');
                } else if ($request->status === 'validated') {
                    $query->whereNotNull('validated_by');
                }
            }

            if ($request->limit) {
                $analyses = $query->orderBy('created_at', 'desc')->limit($request->limit)->get();
                return $this->successResponse($analyses, 'Analyses retrieved successfully');
            }

            $analyses = $query->orderBy('created_at', 'desc')->paginate(20);
            return $this->successResponse($analyses, 'Analyses retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching nutrition analyses');
        }
    }
}
