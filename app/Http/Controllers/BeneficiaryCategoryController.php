<?php

namespace App\Http\Controllers;

use App\Models\BeneficiaryCategory;
use App\Models\Beneficiary;
use Illuminate\Http\Request;

class BeneficiaryCategoryController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = BeneficiaryCategory::query();
            
            if ($request->has('active_only') && $request->active_only) {
                $query->where('is_active', true);
            }
            
            $categories = $query->orderBy('name')->get();
            
            // Manually count beneficiaries for each category
            // This avoids issues with global scopes in withCount
            foreach ($categories as $category) {
                try {
                    $category->beneficiaries_count = Beneficiary::where('beneficiary_category_id', $category->id)->count();
                } catch (\Exception $e) {
                    \Log::warning('Error counting beneficiaries for category ' . $category->id . ': ' . $e->getMessage());
                    $category->beneficiaries_count = 0;
                }
            }
            
            return $this->successResponse($categories, 'Beneficiary categories retrieved successfully');
        } catch (\Exception $e) {
            \Log::error('BeneficiaryCategoryController::index error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return $this->handleException($e, 'Fetching beneficiary categories');
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'nullable|string|unique:beneficiary_categories,code',
                'description' => 'nullable|string',
                'min_age' => 'nullable|integer|min:0',
                'max_age' => 'nullable|integer|min:0|gte:min_age',
                'is_active' => 'boolean',
            ]);

            $category = BeneficiaryCategory::create([
                'name' => $validated['name'],
                'code' => $validated['code'] ?? null,
                'description' => $validated['description'] ?? null,
                'min_age' => $validated['min_age'] ?? null,
                'max_age' => $validated['max_age'] ?? null,
                'is_active' => $validated['is_active'] ?? true,
            ]);

            return $this->successResponse($category, 'Beneficiary category created successfully', 201);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Creating beneficiary category');
        }
    }

    public function show(BeneficiaryCategory $beneficiaryCategory)
    {
        try {
            // Manually count to avoid global scope issues
            try {
                $beneficiaryCategory->beneficiaries_count = Beneficiary::where('beneficiary_category_id', $beneficiaryCategory->id)->count();
            } catch (\Exception $e) {
                $beneficiaryCategory->beneficiaries_count = 0;
            }
            
            return $this->successResponse($beneficiaryCategory, 'Beneficiary category retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching beneficiary category');
        }
    }

    public function update(Request $request, BeneficiaryCategory $beneficiaryCategory)
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|string|max:255',
                'code' => 'sometimes|string|unique:beneficiary_categories,code,' . $beneficiaryCategory->id,
                'description' => 'nullable|string',
                'min_age' => 'nullable|integer|min:0',
                'max_age' => 'nullable|integer|min:0|gte:min_age',
                'is_active' => 'boolean',
            ]);

            $beneficiaryCategory->update($validated);

            return $this->successResponse($beneficiaryCategory->fresh(), 'Beneficiary category updated successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Updating beneficiary category');
        }
    }

    public function destroy(BeneficiaryCategory $beneficiaryCategory)
    {
        try {
            // Check if category has beneficiaries (using direct query to avoid global scope issues)
            $beneficiariesCount = Beneficiary::where('beneficiary_category_id', $beneficiaryCategory->id)->count();
            
            if ($beneficiariesCount > 0) {
                return $this->errorResponse(
                    'Cannot delete category with existing beneficiaries. Please deactivate instead.',
                    422
                );
            }

            $beneficiaryCategory->delete();
            return $this->successResponse(null, 'Beneficiary category deleted successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Deleting beneficiary category');
        }
    }
}
