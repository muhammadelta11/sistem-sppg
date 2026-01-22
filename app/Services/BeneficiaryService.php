<?php

namespace App\Services;

use App\Models\Beneficiary;
use App\Models\BeneficiaryCategory;
use App\Models\HealthCondition;
use Illuminate\Support\Facades\DB;

class BeneficiaryService
{
    /**
     * Create beneficiary dengan health conditions
     */
    public function createBeneficiary(array $data, array $healthConditionIds = []): Beneficiary
    {
        return DB::transaction(function () use ($data, $healthConditionIds) {
            $beneficiary = Beneficiary::create($data);
            
            if (!empty($healthConditionIds)) {
                $beneficiary->healthConditions()->attach($healthConditionIds);
            }
            
            return $beneficiary->load('category', 'healthConditions');
        });
    }

    /**
     * Update beneficiary
     */
    public function updateBeneficiary(Beneficiary $beneficiary, array $data, array $healthConditionIds = []): Beneficiary
    {
        return DB::transaction(function () use ($beneficiary, $data, $healthConditionIds) {
            $beneficiary->update($data);
            
            if (isset($healthConditionIds)) {
                $beneficiary->healthConditions()->sync($healthConditionIds);
            }
            
            return $beneficiary->load('category', 'healthConditions');
        });
    }

    /**
     * Get beneficiaries by category
     */
    public function getByCategory(int $categoryId)
    {
        return Beneficiary::where('beneficiary_category_id', $categoryId)
            ->where('is_active', true)
            ->with(['category', 'healthConditions'])
            ->get();
    }

    /**
     * Get beneficiaries with specific health condition
     */
    public function getByHealthCondition(int $healthConditionId)
    {
        return Beneficiary::whereHas('healthConditions', function ($query) use ($healthConditionId) {
            $query->where('health_conditions.id', $healthConditionId);
        })
        ->where('is_active', true)
        ->with(['category', 'healthConditions'])
        ->get();
    }

    /**
     * Get statistics
     */
    public function getStatistics(): array
    {
        $total = Beneficiary::where('is_active', true)->count();
        $byCategory = Beneficiary::where('is_active', true)
            ->select('beneficiary_category_id', DB::raw('count(*) as count'))
            ->groupBy('beneficiary_category_id')
            ->with('category')
            ->get();
        
        $withHealthConditions = Beneficiary::whereHas('healthConditions')
            ->where('is_active', true)
            ->count();

        return [
            'total' => $total,
            'by_category' => $byCategory,
            'with_health_conditions' => $withHealthConditions,
        ];
    }
}
