<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = User::with('role');

        // Super admin can see all users
        // Admin SPPG can only see users from their SPPG
        if (!$user->isSuperAdmin()) {
            if ($user->sppg_id) {
                $query->where('sppg_id', $user->sppg_id);
            } else {
                // User without SPPG can only see themselves
                $query->where('id', $user->id);
            }
        }

        // Never show super admin to non-super admin users
        if (!$user->isSuperAdmin()) {
            $query->where('is_super_admin', false);
        }

        if ($request->has('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('email', 'LIKE', "%{$request->search}%");
            });
        }

        $users = $query->orderBy('name')->get();

        return response()->json($users);
    }

    public function store(Request $request)
    {
        $currentUser = auth()->user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role_id' => 'required|exists:roles,id',
            'sppg_id' => 'nullable|exists:sppgs,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'mitra_id' => 'nullable|exists:mitras,id',
        ]);

        // Only super admin can create super admin or set sppg_id manually
        if (!$currentUser->isSuperAdmin()) {
            // Admin SPPG can only create users in their own SPPG
            $validated['sppg_id'] = $currentUser->sppg_id;
            
            // Prevent creating super admin
            if ($request->has('is_super_admin') && $request->is_super_admin) {
                return response()->json([
                    'message' => 'Tidak dapat membuat super admin'
                ], 403);
            }
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => $validated['role_id'],
            'sppg_id' => $validated['sppg_id'] ?? null,
            'supplier_id' => $validated['supplier_id'] ?? null,
            'mitra_id' => $validated['mitra_id'] ?? null,
            'is_super_admin' => $currentUser->isSuperAdmin() && ($request->is_super_admin ?? false),
        ]);

        return response()->json([
            'message' => 'User berhasil dibuat',
            'user' => $user->load('role')
        ], 201);
    }

    public function update(Request $request, User $user)
    {
        $currentUser = auth()->user();

        // Check authorization
        if (!$currentUser->isSuperAdmin()) {
            // Admin SPPG can only update users from their own SPPG
            if ($user->sppg_id !== $currentUser->sppg_id) {
                return response()->json([
                    'message' => 'Tidak memiliki akses untuk mengupdate user ini'
                ], 403);
            }

            // Prevent updating super admin
            if ($user->isSuperAdmin()) {
                return response()->json([
                    'message' => 'Tidak dapat mengupdate super admin'
                ], 403);
            }
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => ['sometimes', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8',
            'role_id' => 'sometimes|exists:roles,id',
            'sppg_id' => 'nullable|exists:sppgs,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
        ]);

        // Only super admin can change sppg_id or is_super_admin
        if (!$currentUser->isSuperAdmin()) {
            unset($validated['sppg_id']);
            unset($validated['is_super_admin']);
        }

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return response()->json([
            'message' => 'User berhasil diupdate',
            'user' => $user->fresh()->load('role')
        ]);
    }

    public function destroy(User $user)
    {
        $currentUser = auth()->user();

        // Prevent deleting yourself
        if ($user->id === $currentUser->id) {
            return response()->json([
                'message' => 'Tidak dapat menghapus akun sendiri'
            ], 422);
        }

        // Check authorization
        if (!$currentUser->isSuperAdmin()) {
            // Admin SPPG can only delete users from their own SPPG
            if ($user->sppg_id !== $currentUser->sppg_id) {
                return response()->json([
                    'message' => 'Tidak memiliki akses untuk menghapus user ini'
                ], 403);
            }

            // Prevent deleting super admin
            if ($user->isSuperAdmin()) {
                return response()->json([
                    'message' => 'Tidak dapat menghapus super admin'
                ], 403);
            }
        }

        $user->delete();

        return response()->json([
            'message' => 'User berhasil dihapus'
        ]);
    }
}
