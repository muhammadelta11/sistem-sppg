<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use App\Models\BeneficiaryCategory;
use App\Services\BeneficiaryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BeneficiaryController extends Controller
{
    protected BeneficiaryService $beneficiaryService;

    public function __construct(BeneficiaryService $beneficiaryService)
    {
        $this->beneficiaryService = $beneficiaryService;
    }

    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user->sppg_id) {
                return $this->errorResponse('User is not associated with an SPPG', 403);
            }

            $sppgId = $user->sppg_id;

            // Query beneficiaries with proper scoping
            $query = Beneficiary::where('sppg_id', $sppgId)
                ->with(['category', 'healthConditions']);

            // Eager load institution with proper scoping
            $query->with(['institution' => function($q) use ($sppgId) {
                $q->where('sppg_id', $sppgId);
            }]);

            if ($request->has('category_id')) {
                $query->where('beneficiary_category_id', $request->category_id);
            }

            if ($request->has('search')) {
                $query->where('name', 'LIKE', "%{$request->search}%");
            }

            if ($request->has('institution_id')) {
                $query->where('institution_id', $request->institution_id);
            }

            if ($request->has('is_active')) {
                $query->where('is_active', $request->is_active === 'true' || $request->is_active === '1');
            }

            if ($request->has('limit')) {
                $beneficiaries = $query->limit($request->limit)->get();
                return $this->successResponse($beneficiaries, 'Beneficiaries retrieved successfully');
            }

            $beneficiaries = $query->paginate($request->get('per_page', 20));
            return $this->successResponse($beneficiaries, 'Beneficiaries retrieved successfully');
        } catch (\Exception $e) {
            \Log::error('Error fetching beneficiaries: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            return $this->handleException($e, 'Fetching beneficiaries');
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'code' => 'nullable|string|unique:beneficiaries,code',
            'beneficiary_category_id' => 'required|exists:beneficiary_categories,id',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'institution_id' => 'nullable|exists:institutions,id',
            'health_condition_ids' => 'nullable|array',
            'health_condition_ids.*' => 'exists:health_conditions,id',
        ]);

        $beneficiary = $this->beneficiaryService->createBeneficiary(
            $validated,
            $request->health_condition_ids ?? []
        );

        return response()->json($beneficiary, 201);
    }

    public function show(Beneficiary $beneficiary)
    {
        return response()->json($beneficiary->load(['category', 'healthConditions', 'institution']));
    }

    public function update(Request $request, Beneficiary $beneficiary)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string',
            'code' => 'sometimes|string|unique:beneficiaries,code,' . $beneficiary->id,
            'beneficiary_category_id' => 'sometimes|exists:beneficiary_categories,id',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'institution_id' => 'nullable|exists:institutions,id',
            'health_condition_ids' => 'nullable|array',
            'health_condition_ids.*' => 'exists:health_conditions,id',
        ]);

        $beneficiary = $this->beneficiaryService->updateBeneficiary(
            $beneficiary,
            $validated,
            $request->health_condition_ids ?? []
        );

        return response()->json($beneficiary);
    }

    public function destroy(Beneficiary $beneficiary)
    {
        $beneficiary->update(['is_active' => false]);
        return response()->json(['message' => 'Beneficiary deactivated']);
    }

    public function statistics()
    {
        return response()->json($this->beneficiaryService->getStatistics());
    }
}
