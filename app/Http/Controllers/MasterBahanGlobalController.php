<?php

namespace App\Http\Controllers;

use App\Models\MasterBahanGlobal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MasterBahanGlobalController extends Controller
{
    public function index(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $query = MasterBahanGlobal::with('creator')
                ->where('sppg_id', $currentUser->sppg_id);

            if ($request->filled('search')) {
                $query->where('nama_bahan', 'like', '%' . $request->search . '%');
            }

            $materials = $query->orderBy('nama_bahan')->get();

            return $this->successResponse($materials, 'Master bahan global retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching master bahan global');
        }
    }

    public function show(MasterBahanGlobal $masterBahanGlobal)
    {
        try {
            $currentUser = auth()->user();
            if ($masterBahanGlobal->sppg_id !== $currentUser->sppg_id) {
                return $this->errorResponse('Tidak memiliki akses', 403);
            }

            return $this->successResponse(
                $masterBahanGlobal->load('creator'),
                'Master bahan global retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching master bahan global');
        }
    }

    public function store(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            // Hanya petugas dapur dan admin sppg yang bisa membuat
            $allowedRoles = ['petugas-dapur', 'admin-sppg', 'admin'];
            if (!in_array($currentUser->role?->slug, $allowedRoles)) {
                return $this->errorResponse('Hanya Petugas Dapur dan Admin SPPG yang dapat membuat master bahan global', 403);
            }

            $validated = $request->validate([
                'nama_bahan' => 'required|string|max:255',
                'satuan' => 'required|string|max:20',
                'batas_hampir_habis' => 'nullable|numeric|min:0',
                'batas_habis' => 'nullable|numeric|min:0',
                'notes' => 'nullable|string|max:1000',
            ]);

            DB::beginTransaction();

            $material = MasterBahanGlobal::create([
                'sppg_id' => $currentUser->sppg_id,
                'nama_bahan' => $validated['nama_bahan'],
                'satuan' => $validated['satuan'],
                'batas_hampir_habis' => $validated['batas_hampir_habis'] ?? null,
                'batas_habis' => $validated['batas_habis'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'created_by' => $currentUser->id,
            ]);

            DB::commit();

            return $this->successResponse(
                $material->fresh()->load('creator'),
                'Master bahan global berhasil dibuat',
                201
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->handleException($e, 'Creating master bahan global');
        }
    }

    public function update(Request $request, MasterBahanGlobal $masterBahanGlobal)
    {
        try {
            $currentUser = auth()->user();
            if ($masterBahanGlobal->sppg_id !== $currentUser->sppg_id) {
                return $this->errorResponse('Tidak memiliki akses', 403);
    }

            // Hanya petugas dapur dan admin sppg yang bisa update
            $allowedRoles = ['petugas-dapur', 'admin-sppg', 'admin'];
            if (!in_array($currentUser->role?->slug, $allowedRoles)) {
                return $this->errorResponse('Hanya Petugas Dapur dan Admin SPPG yang dapat mengupdate master bahan global', 403);
            }

            $validated = $request->validate([
                'nama_bahan' => 'required|string|max:255',
                'satuan' => 'required|string|max:20',
                'batas_hampir_habis' => 'nullable|numeric|min:0',
                'batas_habis' => 'nullable|numeric|min:0',
                'notes' => 'nullable|string|max:1000',
            ]);

            $masterBahanGlobal->update($validated);

            return $this->successResponse(
                $masterBahanGlobal->fresh()->load('creator'),
                'Master bahan global berhasil diupdate'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Updating master bahan global');
        }
    }

    public function destroy(MasterBahanGlobal $masterBahanGlobal)
    {
        try {
            $currentUser = auth()->user();
            if ($masterBahanGlobal->sppg_id !== $currentUser->sppg_id) {
                return $this->errorResponse('Tidak memiliki akses', 403);
    }

            // Hanya petugas dapur dan admin sppg yang bisa hapus
            $allowedRoles = ['petugas-dapur', 'admin-sppg', 'admin'];
            if (!in_array($currentUser->role?->slug, $allowedRoles)) {
                return $this->errorResponse('Hanya Petugas Dapur dan Admin SPPG yang dapat menghapus master bahan global', 403);
            }

            $masterBahanGlobal->delete();

            return $this->successResponse(null, 'Master bahan global berhasil dihapus');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Deleting master bahan global');
        }
    }
}
