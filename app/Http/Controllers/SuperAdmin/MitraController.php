<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Mitra;
use Illuminate\Http\Request;

class MitraController extends Controller
{
    /**
     * Display a listing of all mitras
     */
    public function index(Request $request)
    {
        try {
            $query = Mitra::withCount('sppgs');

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

            $mitras = $query->orderBy('created_at', 'desc')->paginate($request->get('per_page', 15));

            return $this->successResponse($mitras, 'Mitras retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching mitras');
        }
    }

    /**
     * Store a newly created mitra
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:50|unique:mitras,code',
                'address' => 'nullable|string',
                'phone' => 'nullable|string|max:50',
                'email' => 'nullable|email|max:255',
                'notes' => 'nullable|string',
                'status' => 'sometimes|in:active,suspended,inactive',
                // User mitra creation (optional)
                'create_user' => 'sometimes|boolean',
                'user_name' => 'required_if:create_user,true|string|max:255',
                'user_email' => 'required_if:create_user,true|email|unique:users,email',
                'user_password' => 'required_if:create_user,true|string|min:8',
            ]);

            $mitra = Mitra::create([
                'name' => $validated['name'],
                'code' => $validated['code'],
                'address' => $validated['address'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'status' => $validated['status'] ?? 'active',
            ]);

            // Create mitra user if requested
            if (!empty($validated['create_user']) && $validated['create_user']) {
                $mitraRole = \App\Models\Role::where('slug', 'mitra')->first();
                
                if ($mitraRole) {
                    \App\Models\User::create([
                        'name' => $validated['user_name'],
                        'email' => $validated['user_email'],
                        'password' => \Illuminate\Support\Facades\Hash::make($validated['user_password']),
                        'role_id' => $mitraRole->id,
                        'mitra_id' => $mitra->id,
                        'sppg_id' => null, // Mitra user tidak terikat ke SPPG spesifik
                    ]);
                }
            }

            return $this->successResponse($mitra->loadCount('sppgs'), 'Mitra created successfully', 201);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Creating mitra');
        }
    }

    /**
     * Display the specified mitra with SPPGs
     */
    public function show(Mitra $mitra)
    {
        try {
            $mitra->loadCount('sppgs');
            $mitra->load(['sppgs' => function($query) {
                $query->withCount(['users', 'institutions'])->orderBy('created_at', 'desc');
            }]);
            
            // Load mitra users
            $mitra->load(['users' => function($query) {
                $query->with('role')->whereHas('role', function($q) {
                    $q->where('slug', 'mitra');
                });
            }]);

            return $this->successResponse($mitra, 'Mitra retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching mitra');
        }
    }

    /**
     * Update the specified mitra
     */
    public function update(Request $request, Mitra $mitra)
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'code' => 'sometimes|required|string|max:50|unique:mitras,code,' . $mitra->id,
                'address' => 'nullable|string',
                'phone' => 'nullable|string|max:50',
                'email' => 'nullable|email|max:255',
                'notes' => 'nullable|string',
                'status' => 'sometimes|in:active,suspended,inactive',
            ]);

            $mitra->update($validated);

            return $this->successResponse($mitra->fresh()->loadCount('sppgs'), 'Mitra updated successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Updating mitra');
        }
    }

    /**
     * Remove the specified mitra (soft delete)
     */
    public function destroy(Mitra $mitra)
    {
        try {
            // Check if mitra has SPPGs
            $hasSppgs = $mitra->sppgs()->count() > 0;

            if ($hasSppgs) {
                // Soft delete
                $mitra->delete();
                $message = 'Mitra soft deleted successfully (has SPPGs)';
            } else {
                // Hard delete if no SPPGs
                $mitra->forceDelete();
                $message = 'Mitra deleted successfully';
            }

            return $this->successResponse(null, $message);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Deleting mitra');
        }
    }

    /**
     * Get all mitras (for dropdown/select)
     */
    public function all()
    {
        try {
            $mitras = Mitra::where('status', 'active')
                ->orderBy('name')
                ->get(['id', 'name', 'code']);

            return $this->successResponse($mitras, 'Mitras retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching mitras');
        }
    }

    /**
     * Create mitra user for existing mitra
     */
    public function createUser(Request $request, Mitra $mitra)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:8',
            ]);

            $mitraRole = \App\Models\Role::where('slug', 'mitra')->first();
            
            if (!$mitraRole) {
                return response()->json([
                    'message' => 'Role mitra tidak ditemukan'
                ], 404);
            }

            $user = \App\Models\User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
                'role_id' => $mitraRole->id,
                'mitra_id' => $mitra->id,
                'sppg_id' => null, // Mitra user tidak terikat ke SPPG spesifik
            ]);

            return $this->successResponse($user->load('role'), 'Mitra user created successfully', 201);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Creating mitra user');
        }
    }
}
