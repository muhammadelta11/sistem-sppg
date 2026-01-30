<?php

namespace App\Http\Controllers;

use App\Models\RecipientNeed;
use App\Models\Sppg;
use App\Services\RecipientNeedService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RecipientNeedController extends Controller
{
    /**
     * List recipient needs
     * MITRA: Only their SPPGs
     * Admin SPPG: Only their SPPG (read-only)
     */
    public function index(Request $request)
    {
        try {
            $currentUser = auth()->user();
            
            if (!$currentUser) {
                return $this->errorResponse('Unauthorized', 401);
            }

            $query = RecipientNeed::with('sppg');

            // MITRA: Can see all their SPPGs
            if ($currentUser->isMitra() && $currentUser->mitra_id) {
                $sppgIds = Sppg::where('mitra_id', $currentUser->mitra_id)
                    ->pluck('id')
                    ->toArray();
                
                if (empty($sppgIds)) {
                    return $this->successResponse([], 'No SPPGs found for this mitra');
                }
                
                $query->whereIn('sppg_id', $sppgIds);
            }
            // Admin SPPG: Only their SPPG (read-only)
            elseif ($currentUser->sppg_id) {
                $query->where('sppg_id', $currentUser->sppg_id);
            }
            // Super Admin: All
            elseif ($currentUser->isSuperAdmin()) {
                // No filter
            } else {
                return $this->errorResponse('Unauthorized access', 403);
            }

            // Filter by SPPG
            if ($request->has('sppg_id') && $request->sppg_id) {
                // Validate MITRA owns this SPPG
                if ($currentUser->isMitra() && $currentUser->mitra_id) {
                    $sppg = Sppg::where('id', $request->sppg_id)
                        ->where('mitra_id', $currentUser->mitra_id)
                        ->first();
                    
                    if (!$sppg) {
                        return $this->errorResponse('SPPG tidak ditemukan atau bukan milik Anda', 404);
                    }
                }
                
                $query->where('sppg_id', $request->sppg_id);
            }

            // Filter by recipient type
            if ($request->has('recipient_type') && $request->recipient_type) {
                $query->where('recipient_type', $request->recipient_type);
            }

            // Filter by active status
            if ($request->has('is_active')) {
                $query->where('is_active', $request->is_active);
            }

            // Filter currently active (within date range)
            if ($request->has('currently_active') && $request->currently_active) {
                $query->currentlyActive();
            }

            $needs = $query->orderBy('start_date', 'desc')
                ->orderBy('recipient_type')
                ->get();

            return $this->successResponse($needs, 'Recipient needs retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching recipient needs');
        }
    }

    /**
     * Get recipient need detail
     */
    public function show(RecipientNeed $recipientNeed)
    {
        try {
            $currentUser = auth()->user();
            
            // Check authorization
            if (!$this->canAccessRecipientNeed($currentUser, $recipientNeed)) {
                return $this->errorResponse('Tidak memiliki akses untuk melihat data ini', 403);
            }

            return $this->successResponse(
                $recipientNeed->load('sppg'),
                'Recipient need retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching recipient need');
        }
    }

    /**
     * Create recipient need (MITRA only)
     */
    public function store(Request $request)
    {
        try {
            $currentUser = auth()->user();
            
            // Only MITRA can create
            if (!$currentUser->isMitra() || !$currentUser->mitra_id) {
                return $this->errorResponse('Hanya MITRA yang dapat membuat kebutuhan penerima manfaat', 403);
            }

            $validated = $request->validate([
                'sppg_id' => 'required|exists:sppgs,id',
                'recipient_type' => [
                    'required',
                    Rule::in(array_keys(RecipientNeed::RECIPIENT_TYPES))
                ],
                'total_people' => 'required|integer|min:1',
                'meals_per_day' => 'required|integer|min:1|max:5',
                'start_date' => 'required|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
                'is_active' => 'sometimes|boolean',
                'notes' => 'nullable|string|max:1000',
            ]);

            // Validate MITRA owns this SPPG
            $sppg = Sppg::where('id', $validated['sppg_id'])
                ->where('mitra_id', $currentUser->mitra_id)
                ->first();

            if (!$sppg) {
                return $this->errorResponse('SPPG tidak ditemukan atau bukan milik Anda', 404);
            }

            $recipientNeed = RecipientNeed::create([
                'sppg_id' => $validated['sppg_id'],
                'recipient_type' => $validated['recipient_type'],
                'total_people' => $validated['total_people'],
                'meals_per_day' => $validated['meals_per_day'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'] ?? null,
                'is_active' => $validated['is_active'] ?? true,
                'notes' => $validated['notes'] ?? null,
            ]);

            return $this->successResponse(
                $recipientNeed->load('sppg'),
                'Kebutuhan penerima manfaat berhasil dibuat',
                201
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Creating recipient need');
        }
    }

    /**
     * Update recipient need (MITRA only)
     */
    public function update(Request $request, RecipientNeed $recipientNeed)
    {
        try {
            $currentUser = auth()->user();
            
            // Only MITRA can update
            if (!$currentUser->isMitra() || !$currentUser->mitra_id) {
                return $this->errorResponse('Hanya MITRA yang dapat mengupdate kebutuhan penerima manfaat', 403);
            }

            // Check MITRA owns this SPPG
            if (!$this->canAccessRecipientNeed($currentUser, $recipientNeed)) {
                return $this->errorResponse('Tidak memiliki akses untuk mengupdate data ini', 403);
            }

            $validated = $request->validate([
                'recipient_type' => [
                    'sometimes',
                    Rule::in(array_keys(RecipientNeed::RECIPIENT_TYPES))
                ],
                'total_people' => 'sometimes|integer|min:1',
                'meals_per_day' => 'sometimes|integer|min:1|max:5',
                'start_date' => 'sometimes|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
                'is_active' => 'sometimes|boolean',
                'notes' => 'nullable|string|max:1000',
            ]);

            // Validate end_date if start_date is being updated
            if (isset($validated['start_date']) && isset($validated['end_date'])) {
                if ($validated['end_date'] < $validated['start_date']) {
                    return $this->errorResponse('Tanggal selesai harus setelah atau sama dengan tanggal mulai', 422);
                }
            }

            $recipientNeed->update($validated);

            return $this->successResponse(
                $recipientNeed->fresh()->load('sppg'),
                'Kebutuhan penerima manfaat berhasil diupdate'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Updating recipient need');
        }
    }

    /**
     * Soft delete / Deactivate recipient need (MITRA only)
     */
    public function destroy(RecipientNeed $recipientNeed)
    {
        try {
            $currentUser = auth()->user();
            
            // Only MITRA can delete
            if (!$currentUser->isMitra() || !$currentUser->mitra_id) {
                return $this->errorResponse('Hanya MITRA yang dapat menghapus kebutuhan penerima manfaat', 403);
            }

            // Check MITRA owns this SPPG
            if (!$this->canAccessRecipientNeed($currentUser, $recipientNeed)) {
                return $this->errorResponse('Tidak memiliki akses untuk menghapus data ini', 403);
            }

            // Soft delete (set is_active = false and soft delete)
            $recipientNeed->update(['is_active' => false]);
            $recipientNeed->delete();

            return $this->successResponse(
                null,
                'Kebutuhan penerima manfaat berhasil dihapus (nonaktif)'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Deleting recipient need');
        }
    }

    /**
     * Get summary/total portions per SPPG
     */
    public function summary(Request $request)
    {
        try {
            $currentUser = auth()->user();
            
            if (!$currentUser) {
                return $this->errorResponse('Unauthorized', 401);
            }

            $service = new RecipientNeedService();

            // MITRA: Get summary for all their SPPGs
            if ($currentUser->isMitra() && $currentUser->mitra_id) {
                $summary = $service->getSummaryForMitra($currentUser->mitra_id);
                
                // Filter by specific SPPG if requested
                if ($request->has('sppg_id') && $request->sppg_id) {
                    // Validate MITRA owns this SPPG
                    if (!$currentUser->ownsSppg($request->sppg_id)) {
                        return $this->errorResponse('SPPG tidak ditemukan atau bukan milik Anda', 404);
                    }
                    
                    $summary = array_filter($summary, function ($item) use ($request) {
                        return $item['sppg_id'] == $request->sppg_id;
                    });
                }
            }
            // Admin SPPG: Only their SPPG
            elseif ($currentUser->sppg_id) {
                $totalPortions = $service->getTotalPortionsPerDay($currentUser->sppg_id);
                $needs = RecipientNeed::where('sppg_id', $currentUser->sppg_id)
                    ->currentlyActive()
                    ->get();
                
                $summary = [[
                    'sppg_id' => $currentUser->sppg_id,
                    'sppg' => $currentUser->sppg ? [
                        'id' => $currentUser->sppg->id,
                        'name' => $currentUser->sppg->name,
                        'code' => $currentUser->sppg->code,
                    ] : null,
                    'total_portions_per_day' => $totalPortions,
                    'total_people' => $needs->sum('total_people'),
                    'total_records' => $needs->count(),
                ]];
            }
            // Super Admin: All
            elseif ($currentUser->isSuperAdmin()) {
                $query = RecipientNeed::query();
                
                if ($request->has('sppg_id') && $request->sppg_id) {
                    $query->where('sppg_id', $request->sppg_id);
                }
                
                $summary = $query->currentlyActive()
                    ->select([
                        'sppg_id',
                        DB::raw('SUM(total_people * meals_per_day) as total_portions_per_day'),
                        DB::raw('SUM(total_people) as total_people'),
                        DB::raw('COUNT(*) as total_records')
                    ])
                    ->groupBy('sppg_id')
                    ->with('sppg:id,name,code')
                    ->get()
                    ->map(function ($item) {
                        return [
                            'sppg_id' => $item->sppg_id,
                            'sppg' => $item->sppg ? [
                                'id' => $item->sppg->id,
                                'name' => $item->sppg->name,
                                'code' => $item->sppg->code,
                            ] : null,
                            'total_portions_per_day' => (int) $item->total_portions_per_day,
                            'total_people' => (int) $item->total_people,
                            'total_records' => (int) $item->total_records,
                        ];
                    })
                    ->toArray();
            } else {
                return $this->errorResponse('Unauthorized access', 403);
            }

            return $this->successResponse(array_values($summary), 'Summary retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching summary');
        }
    }

    /**
     * Get recipient types list
     */
    public function recipientTypes()
    {
        return $this->successResponse(
            RecipientNeed::RECIPIENT_TYPES,
            'Recipient types retrieved successfully'
        );
    }

    /**
     * Check if user can access recipient need
     */
    private function canAccessRecipientNeed($user, RecipientNeed $recipientNeed): bool
    {
        // Super Admin can access all
        if ($user->isSuperAdmin()) {
            return true;
        }

        // MITRA: Check if SPPG belongs to their mitra
        if ($user->isMitra() && $user->mitra_id) {
            return $recipientNeed->sppg->mitra_id === $user->mitra_id;
        }

        // Admin SPPG: Check if SPPG matches
        if ($user->sppg_id) {
            return $recipientNeed->sppg_id === $user->sppg_id;
        }

        return false;
    }
}
