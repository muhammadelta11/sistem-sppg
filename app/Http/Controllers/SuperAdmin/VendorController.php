<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    /**
     * Display a listing of all vendors
     */
    public function index(Request $request)
    {
        try {
            $query = Vendor::withCount('sppgs');

            // Filter by status
            if ($request->has('status')) {
                $query->where('status', $request->status);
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

            $vendors = $query->orderBy('created_at', 'desc')->paginate($request->get('per_page', 15));

            return $this->successResponse($vendors, 'Vendors retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching vendors');
        }
    }

    /**
     * Store a newly created vendor
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:50|unique:vendors,code',
                'address' => 'nullable|string',
                'phone' => 'nullable|string|max:50',
                'email' => 'nullable|email|max:255',
                'notes' => 'nullable|string',
                'status' => 'sometimes|in:active,suspended,inactive',
                // User vendor creation (optional)
                'create_user' => 'sometimes|boolean',
                'user_name' => 'required_if:create_user,true|string|max:255',
                'user_email' => 'required_if:create_user,true|email|unique:users,email',
                'user_password' => 'required_if:create_user,true|string|min:8',
            ]);

            $vendor = Vendor::create([
                'name' => $validated['name'],
                'code' => $validated['code'],
                'address' => $validated['address'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'status' => $validated['status'] ?? 'active',
            ]);

            // Create vendor user if requested
            if (!empty($validated['create_user']) && $validated['create_user']) {
                $vendorRole = \App\Models\Role::where('slug', 'vendor')->first();
                
                if ($vendorRole) {
                    \App\Models\User::create([
                        'name' => $validated['user_name'],
                        'email' => $validated['user_email'],
                        'password' => \Illuminate\Support\Facades\Hash::make($validated['user_password']),
                        'role_id' => $vendorRole->id,
                        'vendor_id' => $vendor->id,
                        'sppg_id' => null, // Vendor user tidak terikat ke SPPG spesifik
                    ]);
                }
            }

            return $this->successResponse($vendor->loadCount('sppgs'), 'Vendor created successfully', 201);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Creating vendor');
        }
    }

    /**
     * Display the specified vendor with SPPGs
     */
    public function show(Vendor $vendor)
    {
        try {
            $vendor->loadCount('sppgs');
            $vendor->load(['sppgs' => function($query) {
                $query->withCount(['users', 'institutions'])->orderBy('created_at', 'desc');
            }]);
            
            // Load vendor users
            $vendor->load(['users' => function($query) {
                $query->with('role')->whereHas('role', function($q) {
                    $q->where('slug', 'vendor');
                });
            }]);

            return $this->successResponse($vendor, 'Vendor retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching vendor');
        }
    }

    /**
     * Update the specified vendor
     */
    public function update(Request $request, Vendor $vendor)
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'code' => 'sometimes|required|string|max:50|unique:vendors,code,' . $vendor->id,
                'address' => 'nullable|string',
                'phone' => 'nullable|string|max:50',
                'email' => 'nullable|email|max:255',
                'notes' => 'nullable|string',
                'status' => 'sometimes|in:active,suspended,inactive',
            ]);

            $vendor->update($validated);

            return $this->successResponse($vendor->fresh()->loadCount('sppgs'), 'Vendor updated successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Updating vendor');
        }
    }

    /**
     * Remove the specified vendor (soft delete)
     */
    public function destroy(Vendor $vendor)
    {
        try {
            // Check if vendor has SPPGs
            $hasSppgs = $vendor->sppgs()->count() > 0;

            if ($hasSppgs) {
                // Soft delete
                $vendor->delete();
                $message = 'Vendor soft deleted successfully (has SPPGs)';
            } else {
                // Hard delete if no SPPGs
                $vendor->forceDelete();
                $message = 'Vendor deleted successfully';
            }

            return $this->successResponse(null, $message);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Deleting vendor');
        }
    }

    /**
     * Get all vendors (for dropdown/select)
     */
    public function all()
    {
        try {
            $vendors = Vendor::where('status', 'active')
                ->orderBy('name')
                ->get(['id', 'name', 'code']);

            return $this->successResponse($vendors, 'Vendors retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching vendors');
        }
    }

    /**
     * Create vendor user for existing vendor
     */
    public function createUser(Request $request, Vendor $vendor)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:8',
            ]);

            $vendorRole = \App\Models\Role::where('slug', 'vendor')->first();
            
            if (!$vendorRole) {
                return response()->json([
                    'message' => 'Role vendor tidak ditemukan'
                ], 404);
            }

            $user = \App\Models\User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
                'role_id' => $vendorRole->id,
                'vendor_id' => $vendor->id,
                'sppg_id' => null, // Vendor user tidak terikat ke SPPG spesifik
            ]);

            return $this->successResponse($user->load('role'), 'Vendor user created successfully', 201);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Creating vendor user');
        }
    }
}
