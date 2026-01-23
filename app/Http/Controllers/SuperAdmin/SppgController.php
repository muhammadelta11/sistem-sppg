<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Sppg;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SppgController extends Controller
{
    /**
     * Display a listing of all SPPGs
     */
    public function index(Request $request)
    {
        try {
            $query = Sppg::with(['mitra'])->withCount([
                'users',
                'institutions',
                'suppliers',
                'rawMaterials',
            ]);

            // Exclude PLATFORM SPPG (not a real tenant, just for Super Admin users)
            $query->where('code', '!=', 'PLATFORM');

            // Filter by mitra
            if ($request->has('mitra_id')) {
                $query->where('mitra_id', $request->mitra_id);
            }

            // Filter by license status
            if ($request->has('license_status')) {
                $query->where('license_status', $request->license_status);
            }

            // Filter by active status
            if ($request->has('is_active')) {
                $query->where('is_active', $request->is_active);
            }

            // Search
            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            // Get all SPPGs for super admin dashboard
            // Allow per_page parameter, default to 100 (should be enough for most cases)
            // If per_page is 0 or 'all', get all without pagination
            $perPage = $request->get('per_page', 100);
            
            if ($perPage == 0 || $perPage === 'all') {
                // Get all SPPGs without pagination
                $sppgs = $query->orderBy('created_at', 'desc')->get();
                // Convert to pagination-like structure for consistency
                return $this->successResponse([
                    'data' => $sppgs,
                    'total' => $sppgs->count(),
                    'per_page' => $sppgs->count(),
                    'current_page' => 1,
                    'last_page' => 1,
                ], 'SPPGs retrieved successfully');
            } else {
                $sppgs = $query->orderBy('created_at', 'desc')->paginate((int)$perPage);
            }

            return $this->successResponse($sppgs, 'SPPGs retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching SPPGs');
        }
    }

    /**
     * Store a newly created SPPG
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'mitra_id' => 'nullable|exists:mitras,id',
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:50|unique:sppgs,code',
                'subdomain' => 'nullable|string|max:50|unique:sppgs,subdomain',
                'address' => 'nullable|string',
                'phone' => 'nullable|string|max:50',
                'email' => 'nullable|email|max:255',
                'license_status' => 'required|in:active,suspended,expired,trial',
                'license_start_date' => 'nullable|date',
                'license_end_date' => 'nullable|date|after:license_start_date',
                'max_users' => 'nullable|integer|min:1',
                'max_institutions' => 'nullable|integer|min:1',
                'timezone' => 'nullable|string',
                'currency' => 'nullable|string|max:3',
                'settings' => 'nullable|array',
            ]);

            $sppg = Sppg::create([
                'mitra_id' => $validated['mitra_id'] ?? null,
                'name' => $validated['name'],
                'code' => $validated['code'],
                'subdomain' => $validated['subdomain'] ?? null,
                'address' => $validated['address'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
                'license_status' => $validated['license_status'],
                'license_start_date' => $validated['license_start_date'] ?? now(),
                'license_end_date' => $validated['license_end_date'] ?? null,
                'max_users' => $validated['max_users'] ?? 10,
                'max_institutions' => $validated['max_institutions'] ?? 5,
                'timezone' => $validated['timezone'] ?? 'Asia/Jakarta',
                'currency' => $validated['currency'] ?? 'IDR',
                'settings' => $validated['settings'] ?? [],
                'is_active' => true,
            ]);

            return $this->successResponse($sppg->loadCount(['users', 'institutions']), 'SPPG created successfully', 201);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Creating SPPG');
        }
    }

    /**
     * Display the specified SPPG with statistics
     */
    public function show(Sppg $sppg)
    {
        try {
            $sppg->loadCount([
                'users',
                'institutions',
                'suppliers',
                'rawMaterials',
            ]);

            // Get statistics
            $stats = [
                'users_count' => $sppg->users()->count(),
                'institutions_count' => $sppg->institutions()->count(),
                'suppliers_count' => $sppg->suppliers()->count(),
                'raw_materials_count' => $sppg->rawMaterials()->count(),
                'menus_count' => \App\Models\Menu::where('sppg_id', $sppg->id)->count(),
                'purchases_count' => \App\Models\Purchase::where('sppg_id', $sppg->id)->count(),
                'invoices_count' => \App\Models\Invoice::where('sppg_id', $sppg->id)->count(),
                'total_beneficiaries' => \App\Models\Beneficiary::where('sppg_id', $sppg->id)->count(),
                'license_status' => $sppg->license_status,
                'is_license_active' => $sppg->isLicenseActive(),
                'is_license_expired' => $sppg->isLicenseExpired(),
                'is_user_limit_reached' => $sppg->isUserLimitReached(),
                'last_activity_at' => $sppg->last_activity_at,
            ];

            return $this->successResponse([
                'sppg' => $sppg,
                'statistics' => $stats,
            ], 'SPPG retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching SPPG');
        }
    }

    /**
     * Update the specified SPPG
     */
    public function update(Request $request, Sppg $sppg)
    {
        try {
            $validated = $request->validate([
                'mitra_id' => 'nullable|exists:mitras,id',
                'name' => 'sometimes|required|string|max:255',
                'code' => 'sometimes|required|string|max:50|unique:sppgs,code,' . $sppg->id,
                'subdomain' => 'nullable|string|max:50|unique:sppgs,subdomain,' . $sppg->id,
                'address' => 'nullable|string',
                'phone' => 'nullable|string|max:50',
                'email' => 'nullable|email|max:255',
                'license_status' => 'sometimes|required|in:active,suspended,expired,trial',
                'license_start_date' => 'nullable|date',
                'license_end_date' => 'nullable|date|after:license_start_date',
                'max_users' => 'nullable|integer|min:1',
                'max_institutions' => 'nullable|integer|min:1',
                'timezone' => 'nullable|string',
                'currency' => 'nullable|string|max:3',
                'settings' => 'nullable|array',
                'is_active' => 'sometimes|boolean',
            ]);

            $sppg->update($validated);

            return $this->successResponse($sppg->fresh()->loadCount(['users', 'institutions']), 'SPPG updated successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Updating SPPG');
        }
    }

    /**
     * Remove the specified SPPG (soft delete)
     */
    public function destroy(Sppg $sppg)
    {
        try {
            // Check if SPPG has data
            $hasData = $sppg->users()->count() > 0 || 
                      $sppg->institutions()->count() > 0;

            if ($hasData) {
                // Soft delete
                $sppg->delete();
                $message = 'SPPG soft deleted successfully (has data)';
            } else {
                // Hard delete if no data
                $sppg->forceDelete();
                $message = 'SPPG deleted successfully';
            }

            return $this->successResponse(null, $message);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Deleting SPPG');
        }
    }

    /**
     * Activate SPPG license
     */
    public function activate(Sppg $sppg)
    {
        try {
            $sppg->update([
                'license_status' => 'active',
                'is_active' => true,
            ]);

            return $this->successResponse($sppg->fresh(), 'SPPG activated successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Activating SPPG');
        }
    }

    /**
     * Suspend SPPG license
     */
    public function suspend(Sppg $sppg)
    {
        try {
            $sppg->update([
                'license_status' => 'suspended',
                'is_active' => false,
            ]);

            return $this->successResponse($sppg->fresh(), 'SPPG suspended successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Suspending SPPG');
        }
    }

    /**
     * Get SPPG statistics for dashboard
     */
    public function statistics()
    {
        try {
            // Exclude PLATFORM SPPG from statistics (not a real tenant, just for Super Admin users)
            $stats = [
                'total_sppgs' => Sppg::where('code', '!=', 'PLATFORM')->count(),
                'active_sppgs' => Sppg::where('code', '!=', 'PLATFORM')
                    ->where('is_active', true)
                    ->where('license_status', 'active')
                    ->count(),
                'suspended_sppgs' => Sppg::where('code', '!=', 'PLATFORM')
                    ->where('license_status', 'suspended')
                    ->count(),
                'expired_sppgs' => Sppg::where('code', '!=', 'PLATFORM')
                    ->where('license_status', 'expired')
                    ->count(),
                'trial_sppgs' => Sppg::where('code', '!=', 'PLATFORM')
                    ->where('license_status', 'trial')
                    ->count(),
                'total_users' => \App\Models\User::where('is_super_admin', false)->count(),
                'total_institutions' => \App\Models\Institution::count(),
                'total_beneficiaries' => \App\Models\Beneficiary::count(),
                'recent_activity' => Sppg::where('code', '!=', 'PLATFORM')
                    ->whereNotNull('last_activity_at')
                    ->orderBy('last_activity_at', 'desc')
                    ->limit(10)
                    ->get(['id', 'name', 'code', 'last_activity_at']),
            ];

            return $this->successResponse($stats, 'Statistics retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching statistics');
        }
    }
}
