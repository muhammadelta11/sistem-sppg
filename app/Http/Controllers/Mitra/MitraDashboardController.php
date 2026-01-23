<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Sppg;
use App\Models\Mitra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MitraDashboardController extends Controller
{
    /**
     * Get mitra dashboard statistics
     */
    public function statistics()
    {
        try {
            $user = Auth::user();
            
            if (!$user->mitra_id) {
                return $this->handleException(new \Exception('User is not associated with a mitra'), 'Fetching statistics');
            }

            $mitra = Mitra::withCount('sppgs')->findOrFail($user->mitra_id);
            
            // Get all SPPGs for this mitra (same query as sppgs() method)
            // Use $user->mitra_id to ensure consistency with sppgs() method
            $sppgs = Sppg::where('mitra_id', $user->mitra_id)->get();
            
            $sppgIds = $sppgs->pluck('id')->toArray();
            
            // Calculate aggregated statistics
            $totalSppgs = $sppgs->count();
            $activeSppgs = $sppgs->where('is_active', true)->where('license_status', 'active')->count();
            
            // Initialize default values
            $totalPurchases = 0;
            $totalMenus = 0;
            $totalCookingRecords = 0;
            $totalUsers = 0;
            $totalInstitutions = 0;
            $totalBeneficiaries = 0;
            $totalSuppliers = 0;
            $totalRawMaterials = 0;
            $recentActivity = [];
            
            // Only calculate if there are SPPGs
            if (!empty($sppgIds)) {
                $last30Days = now()->subDays(30);
                
                try {
                    $totalPurchases = \App\Models\Purchase::withoutGlobalScope('sppg')
                        ->whereIn('sppg_id', $sppgIds)
                        ->where('created_at', '>=', $last30Days)
                        ->count();
                } catch (\Exception $e) {
                    \Log::warning('Error counting purchases: ' . $e->getMessage());
                }
                
                try {
                    $totalMenus = \App\Models\Menu::withoutGlobalScope('sppg')
                        ->whereIn('sppg_id', $sppgIds)
                        ->where('created_at', '>=', $last30Days)
                        ->count();
                } catch (\Exception $e) {
                    \Log::warning('Error counting menus: ' . $e->getMessage());
                }
                
                try {
                    $totalCookingRecords = \App\Models\DailyCookingRecord::withoutGlobalScope('sppg')
                        ->whereIn('sppg_id', $sppgIds)
                        ->where('created_at', '>=', $last30Days)
                        ->count();
                } catch (\Exception $e) {
                    \Log::warning('Error counting cooking records: ' . $e->getMessage());
                }
                
                try {
                    $totalUsers = \App\Models\User::whereIn('sppg_id', $sppgIds)
                        ->where('is_super_admin', false)
                        ->whereNull('mitra_id') // Exclude mitra platform users
                        ->count();
                } catch (\Exception $e) {
                    \Log::warning('Error counting users: ' . $e->getMessage());
                }
                
                try {
                    $totalInstitutions = \App\Models\Institution::withoutGlobalScope('sppg')
                        ->whereIn('sppg_id', $sppgIds)
                        ->count();
                } catch (\Exception $e) {
                    \Log::warning('Error counting institutions: ' . $e->getMessage());
                }
                
                try {
                    // Beneficiaries are linked through institutions, so count via institutions
                    $institutionIds = \App\Models\Institution::withoutGlobalScope('sppg')
                        ->whereIn('sppg_id', $sppgIds)
                        ->pluck('id')
                        ->toArray();
                    
                    if (!empty($institutionIds)) {
                        $totalBeneficiaries = \App\Models\Beneficiary::whereIn('institution_id', $institutionIds)->count();
                    } else {
                        $totalBeneficiaries = 0;
                    }
                } catch (\Exception $e) {
                    \Log::warning('Error counting beneficiaries: ' . $e->getMessage());
                    $totalBeneficiaries = 0;
                }
                
                try {
                    $totalSuppliers = \App\Models\Supplier::withoutGlobalScope('sppg')
                        ->whereIn('sppg_id', $sppgIds)
                        ->count();
                } catch (\Exception $e) {
                    \Log::warning('Error counting suppliers: ' . $e->getMessage());
                }
                
                try {
                    $totalRawMaterials = \App\Models\RawMaterial::withoutGlobalScope('sppg')
                        ->whereIn('sppg_id', $sppgIds)
                        ->count();
                } catch (\Exception $e) {
                    \Log::warning('Error counting raw materials: ' . $e->getMessage());
                }
                
                try {
                    $recentActivity = Sppg::whereIn('id', $sppgIds)
                        ->whereNotNull('last_activity_at')
                        ->orderBy('last_activity_at', 'desc')
                        ->limit(5)
                        ->get(['id', 'name', 'code', 'last_activity_at'])
                        ->map(function ($sppg) {
                            return [
                                'id' => $sppg->id,
                                'name' => $sppg->name,
                                'code' => $sppg->code,
                                'last_activity_at' => $sppg->last_activity_at?->toDateTimeString(),
                            ];
                        })
                        ->toArray();
                } catch (\Exception $e) {
                    \Log::warning('Error getting recent activity: ' . $e->getMessage());
                }
            }
            
            $stats = [
                'mitra' => [
                    'id' => $mitra->id,
                    'name' => $mitra->name,
                    'code' => $mitra->code,
                    'status' => $mitra->status,
                ],
                'total_sppgs' => $totalSppgs,
                'active_sppgs' => $activeSppgs,
                'suspended_sppgs' => $sppgs->where('license_status', 'suspended')->count(),
                'expired_sppgs' => $sppgs->where('license_status', 'expired')->count(),
                'trial_sppgs' => $sppgs->where('license_status', 'trial')->count(),
                'total_users' => $totalUsers,
                'total_institutions' => $totalInstitutions,
                'total_beneficiaries' => $totalBeneficiaries,
                'total_suppliers' => $totalSuppliers,
                'total_raw_materials' => $totalRawMaterials,
                // Activity metrics (last 30 days)
                'total_purchases_30d' => $totalPurchases,
                'total_menus_30d' => $totalMenus,
                'total_cooking_records_30d' => $totalCookingRecords,
                // Recent activity
                'recent_activity' => $recentActivity,
            ];

            return $this->successResponse($stats, 'Statistics retrieved successfully');
        } catch (\Exception $e) {
            \Log::error('Error in statistics method: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            return $this->handleException($e, 'Fetching statistics');
        }
    }

    /**
     * Get all SPPGs for this mitra (read-only)
     */
    public function sppgs(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user->mitra_id) {
                return $this->handleException(new \Exception('User is not associated with a mitra'), 'Fetching SPPGs');
            }

            $query = Sppg::where('mitra_id', $user->mitra_id)
                ->withCount([
                    'users',
                    'institutions',
                    'suppliers',
                    'rawMaterials',
                ])
                ->select('sppgs.*'); // Ensure we get all fields including last_activity_at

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

            $sppgs = $query->orderBy('created_at', 'desc')->paginate($request->get('per_page', 15));

            // Ensure all required fields are included in the response
            $sppgs->getCollection()->transform(function ($sppg) {
                // Ensure all fields are loaded
                return $sppg->makeVisible([
                    'license_start_date',
                    'license_end_date',
                    'max_users',
                    'max_institutions',
                    'last_activity_at',
                    'is_active',
                    'license_status',
                ]);
            });

            return $this->successResponse($sppgs, 'SPPGs retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching SPPGs');
        }
    }

    /**
     * Get SPPG detail (read-only)
     */
    public function showSppg(Sppg $sppg)
    {
        try {
            $user = Auth::user();
            
            if (!$user->mitra_id || $sppg->mitra_id !== $user->mitra_id) {
                return response()->json(['message' => 'Forbidden'], 403);
            }

            $sppg->loadCount([
                'users',
                'institutions',
                'suppliers',
                'rawMaterials',
            ]);

            // Get statistics with error handling
            $totalBeneficiaries = 0;
            try {
                // Beneficiaries are linked through institutions
                $institutionIds = \App\Models\Institution::withoutGlobalScope('sppg')
                    ->where('sppg_id', $sppg->id)
                    ->pluck('id')
                    ->toArray();
                
                if (!empty($institutionIds)) {
                    $totalBeneficiaries = \App\Models\Beneficiary::whereIn('institution_id', $institutionIds)->count();
                }
            } catch (\Exception $e) {
                \Log::warning('Error counting beneficiaries in showSppg: ' . $e->getMessage());
            }
            
            try {
                $stats = [
                    'users_count' => $sppg->users()->count(),
                    'institutions_count' => $sppg->institutions()->count(),
                    'suppliers_count' => $sppg->suppliers()->count(),
                    'raw_materials_count' => $sppg->rawMaterials()->count(),
                    'menus_count' => \App\Models\Menu::withoutGlobalScope('sppg')->where('sppg_id', $sppg->id)->count(),
                    'purchases_count' => \App\Models\Purchase::withoutGlobalScope('sppg')->where('sppg_id', $sppg->id)->count(),
                    'invoices_count' => \App\Models\Invoice::withoutGlobalScope('sppg')->where('sppg_id', $sppg->id)->count(),
                    'total_beneficiaries' => $totalBeneficiaries,
                    'license_status' => $sppg->license_status,
                    'is_license_active' => $sppg->isLicenseActive(),
                    'is_license_expired' => $sppg->isLicenseExpired(),
                    'is_user_limit_reached' => $sppg->isUserLimitReached(),
                    'last_activity_at' => $sppg->last_activity_at,
                ];
            } catch (\Exception $e) {
                // Fallback if any query fails
                \Log::error('Error calculating SPPG statistics: ' . $e->getMessage());
                $stats = [
                    'users_count' => $sppg->users_count ?? 0,
                    'institutions_count' => $sppg->institutions_count ?? 0,
                    'suppliers_count' => $sppg->suppliers_count ?? 0,
                    'raw_materials_count' => $sppg->raw_materials_count ?? 0,
                    'menus_count' => 0,
                    'purchases_count' => 0,
                    'invoices_count' => 0,
                    'total_beneficiaries' => $totalBeneficiaries,
                    'license_status' => $sppg->license_status ?? 'unknown',
                    'is_license_active' => false,
                    'is_license_expired' => false,
                    'is_user_limit_reached' => false,
                    'last_activity_at' => $sppg->last_activity_at,
                ];
            }

            return $this->successResponse([
                'sppg' => $sppg,
                'statistics' => $stats,
            ], 'SPPG retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching SPPG');
        }
    }

    /**
     * Get financial summary (aggregated)
     */
    public function financialSummary(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user->mitra_id) {
                return $this->handleException(new \Exception('User is not associated with a mitra'), 'Fetching financial summary');
            }

            $sppgIds = Sppg::where('mitra_id', $user->mitra_id)->pluck('id')->toArray();
            
            // Handle empty array case for whereIn queries
            if (empty($sppgIds)) {
                $sppgIds = [0]; // Use non-existent ID to return 0 results instead of all
            }
            
            $startDate = $request->get('start_date', now()->startOfMonth());
            $endDate = $request->get('end_date', now()->endOfMonth());

            // Calculate aggregated financial data
            $totalRevenue = \App\Models\Billing::withoutGlobalScope('sppg')
                ->whereIn('sppg_id', $sppgIds)
                ->where('status', 'paid')
                ->whereBetween('billing_date', [$startDate, $endDate])
                ->sum('total_amount') ?? 0;

            $totalExpenses = \App\Models\Invoice::withoutGlobalScope('sppg')
                ->whereIn('sppg_id', $sppgIds)
                ->where('status', 'paid')
                ->whereBetween('updated_at', [$startDate, $endDate])
                ->sum('total_amount') ?? 0;

            $pendingInvoices = \App\Models\Invoice::withoutGlobalScope('sppg')
                ->whereIn('sppg_id', $sppgIds)
                ->where('status', '!=', 'paid')
                ->sum('total_amount') ?? 0;

            $overdueInvoices = \App\Models\Invoice::withoutGlobalScope('sppg')
                ->whereIn('sppg_id', $sppgIds)
                ->where('status', '!=', 'paid')
                ->where('due_date', '<', now())
                ->sum('total_amount') ?? 0;

            return $this->successResponse([
                'total_revenue' => (float) $totalRevenue,
                'total_expenses' => (float) $totalExpenses,
                'net_balance' => (float) $totalRevenue - (float) $totalExpenses,
                'pending_invoices' => (float) $pendingInvoices,
                'overdue_invoices' => (float) $overdueInvoices,
                'period' => [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ],
            ], 'Financial summary retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching financial summary');
        }
    }
}
