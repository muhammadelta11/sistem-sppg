<?php

namespace App\Http\Controllers;

use App\Models\PenggunaanBahan;
use App\Models\StockBahanDapur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PenggunaanBahanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            // Query dasar
            $query = PenggunaanBahan::where('sppg_id', $currentUser->sppg_id);

            if ($request->filled('tanggal')) {
                $query->where('tanggal_penggunaan', $request->tanggal);
            }

            if ($request->filled('stock_bahan_dapur_id')) {
                $query->whereHas('bahanGlobal', function ($q) use ($request) {
                    $q->where('stock_bahan_dapur_id', $request->stock_bahan_dapur_id);
                });
            }

            $penggunaan = $query->orderBy('tanggal_penggunaan', 'desc')
                ->orderBy('created_at', 'desc')
                ->get();

            // Load relasi setelah query selesai
            if ($penggunaan->isNotEmpty()) {
                $penggunaan->load([
                    'creator',
                    'bahanGlobal.masterBahanGlobal'
                ]);
            }

            return $this->successResponse($penggunaan, 'Data penggunaan bahan retrieved successfully');
        } catch (\Exception $e) {
            Log::error('PenggunaanBahanController::index error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'request' => $request->all()
            ]);
            return $this->handleException($e, 'Fetching penggunaan bahan');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $validated = $request->validate([
                'tanggal_penggunaan' => 'required|date',
                'menu_yang_dibuat' => 'nullable|array',
                'menu_yang_dibuat.*' => 'string',
                'bahan_yang_digunakan' => 'nullable|array',
                'bahan_yang_digunakan.*' => 'string',
                'bahan_global' => 'nullable|array',
                'bahan_global.*.stock_bahan_dapur_id' => 'required|exists:stock_bahan_dapur,id',
                'catatan' => 'nullable|string',
            ]);

            DB::beginTransaction();

            $penggunaan = PenggunaanBahan::create([
                'sppg_id' => $currentUser->sppg_id,
                'tanggal_penggunaan' => $validated['tanggal_penggunaan'],
                'menu_yang_dibuat' => $validated['menu_yang_dibuat'] ?? [],
                'bahan_yang_digunakan' => $validated['bahan_yang_digunakan'] ?? [],
                'catatan' => $validated['catatan'] ?? null,
                'created_by' => $currentUser->id,
            ]);

            // Attach bahan global via pivot (no quantity needed)
            if (!empty($validated['bahan_global'])) {
                foreach ($validated['bahan_global'] as $bahan) {
                    $penggunaan->bahanGlobal()->attach($bahan['stock_bahan_dapur_id']);
                }
            }

            DB::commit();

            $penggunaan->load(['creator', 'bahanGlobal.masterBahanGlobal']);

            return $this->successResponse($penggunaan, 'Penggunaan bahan berhasil disimpan');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return $this->errorResponse($e->getMessage(), 422, $e->errors());
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->handleException($e, 'Saving penggunaan bahan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $penggunaan = PenggunaanBahan::with(['creator', 'bahanGlobal.masterBahanGlobal'])
                ->where('sppg_id', $currentUser->sppg_id)
                ->findOrFail($id);

            return $this->successResponse($penggunaan, 'Penggunaan bahan retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching penggunaan bahan');
        }
    }

    /**
     * Get riwayat penggunaan by stock_bahan_dapur_id
     */
    public function getRiwayatByStock(Request $request, $stockBahanDapurId)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            // Verify stock belongs to user's SPPG
            $stock = StockBahanDapur::where('sppg_id', $currentUser->sppg_id)
                ->findOrFail($stockBahanDapurId);

            $penggunaan = PenggunaanBahan::with(['creator'])
                ->where('sppg_id', $currentUser->sppg_id)
                ->whereHas('bahanGlobal', function ($q) use ($stockBahanDapurId) {
                    $q->where('stock_bahan_dapur_id', $stockBahanDapurId);
                })
                ->orderBy('tanggal_penggunaan', 'desc')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($item) use ($stockBahanDapurId) {
                    $bahanGlobal = $item->bahanGlobal->firstWhere('id', $stockBahanDapurId);
                    return [
                        'id' => $item->id,
                        'tanggal_penggunaan' => $item->tanggal_penggunaan,
                        'menu_yang_dibuat' => $item->menu_yang_dibuat,
                        'bahan_yang_digunakan' => $item->bahan_yang_digunakan,
                        'catatan' => $item->catatan,
                        'created_at' => $item->created_at,
                        'creator' => $item->creator,
                    ];
                });

            return $this->successResponse($penggunaan, 'Riwayat penggunaan retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching riwayat penggunaan');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $penggunaan = PenggunaanBahan::where('sppg_id', $currentUser->sppg_id)
                ->findOrFail($id);

            $validated = $request->validate([
                'tanggal_penggunaan' => 'sometimes|required|date',
                'menu_yang_dibuat' => 'nullable|array',
                'menu_yang_dibuat.*' => 'string',
                'bahan_yang_digunakan' => 'nullable|array',
                'bahan_yang_digunakan.*' => 'string',
                'bahan_global' => 'nullable|array',
                'bahan_global.*.stock_bahan_dapur_id' => 'required|exists:stock_bahan_dapur,id',
                'catatan' => 'nullable|string',
            ]);

            DB::beginTransaction();

            // Update main record
            $penggunaan->update([
                'tanggal_penggunaan' => $validated['tanggal_penggunaan'] ?? $penggunaan->tanggal_penggunaan,
                'menu_yang_dibuat' => $validated['menu_yang_dibuat'] ?? $penggunaan->menu_yang_dibuat,
                'bahan_yang_digunakan' => $validated['bahan_yang_digunakan'] ?? $penggunaan->bahan_yang_digunakan,
                'catatan' => $validated['catatan'] ?? $penggunaan->catatan,
            ]);

            // Sync bahan global (no quantity)
            if (isset($validated['bahan_global'])) {
                $penggunaan->bahanGlobal()->detach();
                foreach ($validated['bahan_global'] as $bahan) {
                    $penggunaan->bahanGlobal()->attach($bahan['stock_bahan_dapur_id']);
                }
            }

            DB::commit();

            $penggunaan->load(['creator', 'bahanGlobal.masterBahanGlobal']);

            return $this->successResponse($penggunaan, 'Penggunaan bahan berhasil diupdate');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return $this->errorResponse($e->getMessage(), 422, $e->errors());
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->handleException($e, 'Updating penggunaan bahan');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $penggunaan = PenggunaanBahan::where('sppg_id', $currentUser->sppg_id)
                ->findOrFail($id);

            DB::beginTransaction();

            $penggunaan->delete();

            DB::commit();

            return $this->successResponse(null, 'Penggunaan bahan berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->handleException($e, 'Deleting penggunaan bahan');
        }
    }
}
