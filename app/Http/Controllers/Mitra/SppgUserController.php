<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Sppg;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SppgUserController extends Controller
{
    /**
     * Get all users for SPPGs owned by this mitra
     */
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user->mitra_id) {
                return $this->handleException(new \Exception('User is not associated with a mitra'), 'Fetching users');
            }

            // Get all SPPG IDs owned by this mitra
            $sppgIds = Sppg::where('mitra_id', $user->mitra_id)->pluck('id')->toArray();
            
            if (empty($sppgIds)) {
                return $this->successResponse([], 'No SPPGs found');
            }

            $query = User::with(['role', 'sppg'])
                ->whereIn('sppg_id', $sppgIds)
                ->where('is_super_admin', false)
                ->whereNull('mitra_id'); // Exclude mitra platform users

            // Filter by SPPG
            if ($request->has('sppg_id')) {
                $query->where('sppg_id', $request->sppg_id);
            }

            // Filter by role
            if ($request->has('role_id')) {
                $query->where('role_id', $request->role_id);
            }

            // Search
            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            // If no pagination requested, return all users
            if ($request->has('all') && $request->get('all') == 'true') {
                $users = $query->orderBy('name')->get();
                return $this->successResponse($users, 'Users retrieved successfully');
            }

            $users = $query->orderBy('name')->paginate($request->get('per_page', 15));

            return $this->successResponse($users, 'Users retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching users');
        }
    }

    /**
     * Get available roles for SPPG users
     */
    public function getRoles()
    {
        try {
            // Get roles that are relevant for SPPG operations (exclude mitra and super-admin)
            $roles = Role::whereNotIn('slug', ['mitra', 'admin', 'sppi'])
                ->orderBy('name')
                ->get(['id', 'name', 'slug', 'description']);

            return $this->successResponse($roles, 'Roles retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching roles');
        }
    }

    /**
     * Get SPPGs owned by this mitra
     */
    public function getSppgs()
    {
        try {
            $user = Auth::user();
            
            if (!$user->mitra_id) {
                return $this->handleException(new \Exception('User is not associated with a mitra'), 'Fetching SPPGs');
            }

            $sppgs = Sppg::where('mitra_id', $user->mitra_id)
                ->where('code', '!=', 'PLATFORM')
                ->orderBy('name')
                ->get(['id', 'name', 'code']);

            return $this->successResponse($sppgs, 'SPPGs retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching SPPGs');
        }
    }

    /**
     * Create a new user for SPPG
     */
    public function store(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user->mitra_id) {
                return $this->handleException(new \Exception('User is not associated with a mitra'), 'Creating user');
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:8',
                'role_id' => 'required|exists:roles,id',
                'sppg_id' => 'required|exists:sppgs,id',
            ]);

            // Verify that the SPPG belongs to this mitra
            $sppg = Sppg::where('id', $validated['sppg_id'])
                ->where('mitra_id', $user->mitra_id)
                ->first();

            if (!$sppg) {
                return response()->json([
                    'message' => 'SPPG tidak ditemukan atau tidak memiliki akses'
                ], 403);
            }

            // Verify role is allowed (not mitra or super-admin)
            $role = Role::findOrFail($validated['role_id']);
            if (in_array($role->slug, ['mitra', 'admin'])) {
                return response()->json([
                    'message' => 'Role tidak diizinkan untuk SPPG user'
                ], 422);
            }

            $newUser = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role_id' => $validated['role_id'],
                'sppg_id' => $validated['sppg_id'],
                'is_super_admin' => false,
            ]);

            return $this->successResponse($newUser->load(['role', 'sppg']), 'User created successfully', 201);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Creating user');
        }
    }

    /**
     * Update user
     */
    public function update(Request $request, User $user)
    {
        try {
            $currentUser = Auth::user();
            
            if (!$currentUser->mitra_id) {
                return $this->handleException(new \Exception('User is not associated with a mitra'), 'Updating user');
            }

            // Verify that the user belongs to a SPPG owned by this mitra
            if (!$user->sppg_id) {
                return response()->json(['message' => 'User tidak terikat ke SPPG'], 403);
            }

            $sppg = Sppg::where('id', $user->sppg_id)
                ->where('mitra_id', $currentUser->mitra_id)
                ->first();

            if (!$sppg) {
                return response()->json(['message' => 'Tidak memiliki akses untuk mengupdate user ini'], 403);
            }

            // Prevent updating super admin or mitra users
            if ($user->isSuperAdmin() || $user->mitra_id) {
                return response()->json(['message' => 'Tidak dapat mengupdate user ini'], 403);
            }

            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'email' => ['sometimes', 'required', 'email', Rule::unique('users')->ignore($user->id)],
                'password' => 'nullable|string|min:8',
                'role_id' => 'sometimes|required|exists:roles,id',
                'sppg_id' => 'sometimes|required|exists:sppgs,id',
            ]);

            // If changing SPPG, verify it belongs to this mitra
            if (isset($validated['sppg_id']) && $validated['sppg_id'] != $user->sppg_id) {
                $newSppg = Sppg::where('id', $validated['sppg_id'])
                    ->where('mitra_id', $currentUser->mitra_id)
                    ->first();

                if (!$newSppg) {
                    return response()->json(['message' => 'SPPG tidak ditemukan atau tidak memiliki akses'], 403);
                }
            }

            // Verify role is allowed
            if (isset($validated['role_id'])) {
                $role = Role::findOrFail($validated['role_id']);
                if (in_array($role->slug, ['mitra', 'admin'])) {
                    return response()->json(['message' => 'Role tidak diizinkan untuk SPPG user'], 422);
                }
            }

            if (isset($validated['password'])) {
                $validated['password'] = Hash::make($validated['password']);
            } else {
                unset($validated['password']);
            }

            $user->update($validated);

            return $this->successResponse($user->fresh()->load(['role', 'sppg']), 'User updated successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Updating user');
        }
    }

    /**
     * Delete user
     */
    public function destroy(User $user)
    {
        try {
            $currentUser = Auth::user();
            
            if (!$currentUser->mitra_id) {
                return $this->handleException(new \Exception('User is not associated with a mitra'), 'Deleting user');
            }

            // Prevent deleting yourself
            if ($user->id === $currentUser->id) {
                return response()->json(['message' => 'Tidak dapat menghapus akun sendiri'], 422);
            }

            // Verify that the user belongs to a SPPG owned by this mitra
            if (!$user->sppg_id) {
                return response()->json(['message' => 'User tidak terikat ke SPPG'], 403);
            }

            $sppg = Sppg::where('id', $user->sppg_id)
                ->where('mitra_id', $currentUser->mitra_id)
                ->first();

            if (!$sppg) {
                return response()->json(['message' => 'Tidak memiliki akses untuk menghapus user ini'], 403);
            }

            // Prevent deleting super admin or mitra users
            if ($user->isSuperAdmin() || $user->mitra_id) {
                return response()->json(['message' => 'Tidak dapat menghapus user ini'], 403);
            }

            $user->delete();

            return $this->successResponse(null, 'User deleted successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Deleting user');
        }
    }
}
