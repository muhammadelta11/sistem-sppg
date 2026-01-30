<?php

namespace App\Http\Controllers;

use App\Models\MitraRecipientRequirement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MitraRecipientRequirementController extends Controller
{
    /**
     * Get all requirements for current MITRA
     */
    public function index()
    {
        try {
            $currentUser = auth()->user();
            
            if (!$currentUser || !$currentUser->mitra_id) {
                return $this->errorResponse('Hanya MITRA yang dapat mengakses data ini', 403);
            }
            
            // Check role
            if ($currentUser->role?->slug !== 'mitra') {
                return $this->errorResponse('Hanya MITRA yang dapat mengakses data ini', 403);
            }

            $requirements = MitraRecipientRequirement::where('mitra_id', $currentUser->mitra_id)
                ->orderBy('recipient_category')
                ->get();

            // Ensure all categories exist (return 0 if not found)
            $allCategories = [];
            foreach (MitraRecipientRequirement::CATEGORIES as $key => $label) {
                $requirement = $requirements->firstWhere('recipient_category', $key);
                $allCategories[] = [
                    'id' => $requirement ? $requirement->id : null,
                    'recipient_category' => $key,
                    'category_label' => $label,
                    'total_count' => $requirement ? $requirement->total_count : 0,
                ];
            }

            return $this->successResponse($allCategories, 'Requirements retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching requirements');
        }
    }

    /**
     * Update or create requirement (MITRA only)
     */
    public function update(Request $request)
    {
        try {
            $currentUser = auth()->user();
            
            if (!$currentUser || !$currentUser->mitra_id) {
                return $this->errorResponse('Hanya MITRA yang dapat mengakses data ini', 403);
            }
            
            // Check role
            if ($currentUser->role?->slug !== 'mitra') {
                return $this->errorResponse('Hanya MITRA yang dapat mengupdate data ini', 403);
            }

            $validated = $request->validate([
                'recipient_category' => [
                    'required',
                    Rule::in(array_keys(MitraRecipientRequirement::CATEGORIES))
                ],
                'total_count' => 'required|integer|min:0',
            ]);

            // Update or create
            $requirement = MitraRecipientRequirement::updateOrCreate(
                [
                    'mitra_id' => $currentUser->mitra_id,
                    'recipient_category' => $validated['recipient_category'],
                ],
                [
                    'total_count' => $validated['total_count'],
                ]
            );

            return $this->successResponse(
                $requirement,
                'Kebutuhan berhasil disimpan'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Updating requirement');
        }
    }

    /**
     * Bulk update multiple requirements
     */
    public function bulkUpdate(Request $request)
    {
        try {
            $currentUser = auth()->user();
            
            if (!$currentUser || !$currentUser->mitra_id) {
                return $this->errorResponse('Hanya MITRA yang dapat mengakses data ini', 403);
            }
            
            // Check role
            if ($currentUser->role?->slug !== 'mitra') {
                return $this->errorResponse('Hanya MITRA yang dapat mengupdate data ini', 403);
            }

            $validated = $request->validate([
                'requirements' => 'required|array',
                'requirements.*.recipient_category' => [
                    'required',
                    Rule::in(array_keys(MitraRecipientRequirement::CATEGORIES))
                ],
                'requirements.*.total_count' => 'required|integer|min:0',
            ]);

            DB::beginTransaction();
            
            foreach ($validated['requirements'] as $req) {
                MitraRecipientRequirement::updateOrCreate(
                    [
                        'mitra_id' => $currentUser->mitra_id,
                        'recipient_category' => $req['recipient_category'],
                    ],
                    [
                        'total_count' => $req['total_count'],
                    ]
                );
            }

            DB::commit();

            return $this->successResponse(
                null,
                'Semua kebutuhan berhasil disimpan'
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->handleException($e, 'Bulk updating requirements');
        }
    }

    /**
     * Get summary/total
     */
    public function summary()
    {
        try {
            $currentUser = auth()->user();
            
            if (!$currentUser || !$currentUser->mitra_id) {
                return $this->errorResponse('Hanya MITRA yang dapat mengakses data ini', 403);
            }
            
            // Check role
            if ($currentUser->role?->slug !== 'mitra') {
                return $this->errorResponse('Hanya MITRA yang dapat mengakses data ini', 403);
            }

            $total = MitraRecipientRequirement::where('mitra_id', $currentUser->mitra_id)
                ->sum('total_count');

            $categoriesCount = MitraRecipientRequirement::where('mitra_id', $currentUser->mitra_id)
                ->where('total_count', '>', 0)
                ->count();

            return $this->successResponse([
                'total_count' => (int) $total,
                'categories_count' => $categoriesCount,
            ], 'Summary retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching summary');
        }
    }

    /**
     * Get categories list
     */
    public function categories()
    {
        return $this->successResponse(
            MitraRecipientRequirement::CATEGORIES,
            'Categories retrieved successfully'
        );
    }
}
