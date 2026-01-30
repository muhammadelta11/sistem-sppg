<?php

namespace App\Http\Controllers;

use App\Models\MitraRecipientCoverage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MitraRecipientCoverageController extends Controller
{
    /**
     * List coverage (MITRA only - their own data)
     */
    public function index(Request $request)
    {
        try {
            $currentUser = auth()->user();
            
            if (!$currentUser || !$currentUser->isMitra() || !$currentUser->mitra_id) {
                return $this->errorResponse('Hanya MITRA yang dapat mengakses data ini', 403);
            }

            $query = MitraRecipientCoverage::where('mitra_id', $currentUser->mitra_id);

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

            $coverage = $query->orderBy('start_date', 'desc')
                ->orderBy('recipient_type')
                ->get();

            return $this->successResponse($coverage, 'Cakupan penerima manfaat retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching coverage');
        }
    }

    /**
     * Get coverage detail
     */
    public function show(MitraRecipientCoverage $mitraRecipientCoverage)
    {
        try {
            $currentUser = auth()->user();
            
            // Check authorization
            if (!$currentUser || !$currentUser->isMitra() || !$currentUser->mitra_id) {
                return $this->errorResponse('Hanya MITRA yang dapat mengakses data ini', 403);
            }

            if ($mitraRecipientCoverage->mitra_id !== $currentUser->mitra_id) {
                return $this->errorResponse('Tidak memiliki akses untuk melihat data ini', 403);
            }

            return $this->successResponse(
                $mitraRecipientCoverage->load('mitra'),
                'Coverage retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching coverage');
        }
    }

    /**
     * Create coverage (MITRA only)
     */
    public function store(Request $request)
    {
        try {
            $currentUser = auth()->user();
            
            // Only MITRA can create
            if (!$currentUser || !$currentUser->isMitra() || !$currentUser->mitra_id) {
                return $this->errorResponse('Hanya MITRA yang dapat membuat cakupan penerima manfaat', 403);
            }

            $validated = $request->validate([
                'recipient_type' => [
                    'required',
                    Rule::in(array_keys(MitraRecipientCoverage::RECIPIENT_TYPES))
                ],
                'total_people' => 'required|integer|min:1',
                'meals_per_day' => 'required|integer|min:1|max:5',
                'start_date' => 'required|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
                'is_active' => 'sometimes|boolean',
                'notes' => 'nullable|string|max:1000',
            ]);

            $coverage = MitraRecipientCoverage::create([
                'mitra_id' => $currentUser->mitra_id,
                'recipient_type' => $validated['recipient_type'],
                'total_people' => $validated['total_people'],
                'meals_per_day' => $validated['meals_per_day'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'] ?? null,
                'is_active' => $validated['is_active'] ?? true,
                'notes' => $validated['notes'] ?? null,
            ]);

            return $this->successResponse(
                $coverage->load('mitra'),
                'Cakupan penerima manfaat berhasil dibuat',
                201
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Creating coverage');
        }
    }

    /**
     * Update coverage (MITRA only)
     */
    public function update(Request $request, MitraRecipientCoverage $mitraRecipientCoverage)
    {
        try {
            $currentUser = auth()->user();
            
            // Only MITRA can update
            if (!$currentUser || !$currentUser->isMitra() || !$currentUser->mitra_id) {
                return $this->errorResponse('Hanya MITRA yang dapat mengupdate cakupan penerima manfaat', 403);
            }

            // Check MITRA owns this coverage
            if ($mitraRecipientCoverage->mitra_id !== $currentUser->mitra_id) {
                return $this->errorResponse('Tidak memiliki akses untuk mengupdate data ini', 403);
            }

            $validated = $request->validate([
                'recipient_type' => [
                    'sometimes',
                    Rule::in(array_keys(MitraRecipientCoverage::RECIPIENT_TYPES))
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

            $mitraRecipientCoverage->update($validated);

            return $this->successResponse(
                $mitraRecipientCoverage->fresh()->load('mitra'),
                'Cakupan penerima manfaat berhasil diupdate'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Updating coverage');
        }
    }

    /**
     * Soft delete / Deactivate coverage (MITRA only)
     */
    public function destroy(MitraRecipientCoverage $mitraRecipientCoverage)
    {
        try {
            $currentUser = auth()->user();
            
            // Only MITRA can delete
            if (!$currentUser || !$currentUser->isMitra() || !$currentUser->mitra_id) {
                return $this->errorResponse('Hanya MITRA yang dapat menghapus cakupan penerima manfaat', 403);
            }

            // Check MITRA owns this coverage
            if ($mitraRecipientCoverage->mitra_id !== $currentUser->mitra_id) {
                return $this->errorResponse('Tidak memiliki akses untuk menghapus data ini', 403);
            }

            // Soft delete (set is_active = false and soft delete)
            $mitraRecipientCoverage->update(['is_active' => false]);
            $mitraRecipientCoverage->delete();

            return $this->successResponse(
                null,
                'Cakupan penerima manfaat berhasil dihapus (nonaktif)'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Deleting coverage');
        }
    }

    /**
     * Get summary/total coverage
     */
    public function summary(Request $request)
    {
        try {
            $currentUser = auth()->user();
            
            if (!$currentUser || !$currentUser->isMitra() || !$currentUser->mitra_id) {
                return $this->errorResponse('Hanya MITRA yang dapat mengakses data ini', 403);
            }

            $query = MitraRecipientCoverage::where('mitra_id', $currentUser->mitra_id);

            // Only currently active coverage
            $query->currentlyActive();

            // Calculate totals
            $summary = $query->select([
                DB::raw('SUM(total_people * meals_per_day) as total_portions_per_day'),
                DB::raw('SUM(total_people) as total_people'),
                DB::raw('COUNT(*) as total_records')
            ])->first();

            return $this->successResponse([
                'total_portions_per_day' => (int) ($summary->total_portions_per_day ?? 0),
                'total_people' => (int) ($summary->total_people ?? 0),
                'total_records' => (int) ($summary->total_records ?? 0),
            ], 'Summary retrieved successfully');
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
            MitraRecipientCoverage::RECIPIENT_TYPES,
            'Recipient types retrieved successfully'
        );
    }
}
