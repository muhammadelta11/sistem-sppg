<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Sppg;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorDashboardController extends Controller
{
    /**
     * Get vendor dashboard statistics
     */
    public function statistics()
    {
        try {
            $user = Auth::user();
            
            if (!$user->vendor_id) {
                return $this->handleException(new \Exception('User is not associated with a vendor'), 'Fetching statistics');
            }

            $vendor = Vendor::withCount('sppgs')->findOrFail($user->vendor_id);
            
            // Get all SPPGs for this vendor
            $sppgs = Sppg::where('vendor_id', $vendor->id)->get();
            
            // Calculate aggregated statistics
            $stats = [
                'vendor' => [
                    'id' => $vendor->id,
                    'name' => $vendor->name,
                    'code' => $vendor->code,
                    'status' => $vendor->status,
                ],
                'total_sppgs' => $sppgs->count(),
                'active_sppgs' => $sppgs->where('is_active', true)->where('license_status', 'active')->count(),
                'suspended_sppgs' => $sppgs->where('license_status', 'suspended')->count(),
                'expired_sppgs' => $sppgs->where('license_status', 'expired')->count(),
                'trial_sppgs' => $sppgs->where('license_status', 'trial')->count(),
                'total_users' => \App\Models\User::whereIn('sppg_id', $sppgs->pluck('id'))->where('is_super_admin', false)->count(),
                'total_institutions' => \App\Models\Institution::whereIn('sppg_id', $sppgs->pluck('id'))->count(),
                'total_beneficiaries' => \App\Models\Beneficiary::whereIn('sppg_id', $sppgs->pluck('id'))->count(),
                'total_suppliers' => \App\Models\Supplier::whereIn('sppg_id', $sppgs->pluck('id'))->count(),
                'total_raw_materials' => \App\Models\RawMaterial::whereIn('sppg_id', $sppgs->pluck('id'))->count(),
            ];

            return $this->successResponse($stats, 'Statistics retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching statistics');
        }
    }

    /**
     * Get all SPPGs for this vendor (read-only)
     */
    public function sppgs(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user->vendor_id) {
                return $this->handleException(new \Exception('User is not associated with a vendor'), 'Fetching SPPGs');
            }

            $query = Sppg::where('vendor_id', $user->vendor_id)
                ->withCount([
                    'users',
                    'institutions',
                    'suppliers',
                    'rawMaterials',
                ]);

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
            
            if (!$user->vendor_id || $sppg->vendor_id !== $user->vendor_id) {
                return response()->json(['message' => 'Forbidden'], 403);
            }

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
     * Get financial summary (aggregated)
     */
    public function financialSummary(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user->vendor_id) {
                return $this->handleException(new \Exception('User is not associated with a vendor'), 'Fetching financial summary');
            }

            $sppgs = Sppg::where('vendor_id', $user->vendor_id)->pluck('id');
            
            $startDate = $request->get('start_date', now()->startOfMonth());
            $endDate = $request->get('end_date', now()->endOfMonth());

            // Calculate aggregated financial data
            $totalRevenue = \App\Models\Billing::whereIn('sppg_id', $sppgs)
                ->where('status', 'paid')
                ->whereBetween('billing_date', [$startDate, $endDate])
                ->sum('total_amount') ?? 0;

            $totalExpenses = \App\Models\Invoice::whereIn('sppg_id', $sppgs)
                ->where('status', 'paid')
                ->whereBetween('updated_at', [$startDate, $endDate])
                ->sum('total_amount') ?? 0;

            $pendingInvoices = \App\Models\Invoice::whereIn('sppg_id', $sppgs)
                ->where('status', '!=', 'paid')
                ->sum('total_amount') ?? 0;

            $overdueInvoices = \App\Models\Invoice::whereIn('sppg_id', $sppgs)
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
