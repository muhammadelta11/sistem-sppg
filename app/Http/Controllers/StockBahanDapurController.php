<?php

namespace App\Http\Controllers;

use App\Models\StockBahanDapur;
use App\Models\MasterBahanGlobal;
use App\Services\StockBahanDapurService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StockBahanDapurController extends Controller
{
    protected StockBahanDapurService $service;

    public function __construct(StockBahanDapurService $service)
    {
        $this->service = $service;
    }
    public function index(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $query = StockBahanDapur::with(['masterBahanGlobal', 'creator'])
                ->where('sppg_id', $currentUser->sppg_id);

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('search')) {
                $query->whereHas('masterBahanGlobal', function ($q) use ($request) {
                    $q->where('nama_bahan', 'like', '%' . $request->search . '%');
                });
            }

            $stocks = $query->orderBy('status')
                ->orderBy('quantity', 'desc')
                ->get();

            return $this->successResponse($stocks, 'Stock bahan dapur retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching stock bahan dapur');
        }
    }

    public function show(StockBahanDapur $stockBahanDapur)
    {
        try {
            $currentUser = auth()->user();
            if ($stockBahanDapur->sppg_id !== $currentUser->sppg_id) {
                return $this->errorResponse('Tidak memiliki akses', 403);
            }

            return $this->successResponse(
                $stockBahanDapur->load(['masterBahanGlobal', 'creator']),
                'Stock bahan dapur retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching stock bahan dapur');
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
                return $this->errorResponse('Hanya Petugas Dapur dan Admin SPPG yang dapat membuat stock bahan dapur', 403);
            }

            $validated = $request->validate([
                'master_bahan_global_id' => [
                    'required',
                    Rule::exists('master_bahan_global', 'id')
                        ->where('sppg_id', $currentUser->sppg_id)
                ],
                'quantity' => 'required|numeric|min:0',
                'status' => ['sometimes', Rule::in(array_keys(StockBahanDapur::STATUSES))],
                'notes' => 'nullable|string|max:1000',
            ]);

            DB::beginTransaction();

            // Check if stock already exists for this bahan
            $existingStock = StockBahanDapur::where('sppg_id', $currentUser->sppg_id)
                ->where('master_bahan_global_id', $validated['master_bahan_global_id'])
                ->first();

            if ($existingStock) {
                // Update existing stock (add quantity)
                $existingStock->quantity += $validated['quantity'];
                $existingStock->status = $validated['status'] ?? $existingStock->status; // Keep existing status or use provided
                $existingStock->notes = $validated['notes'] ?? $existingStock->notes;
                $existingStock->save();

                DB::commit();

                return $this->successResponse(
                    $existingStock->fresh()->load(['masterBahanGlobal', 'creator']),
                    'Stock bahan dapur berhasil diupdate',
                    200
                );
            }

            // Create new stock
            $stock = StockBahanDapur::create([
                'sppg_id' => $currentUser->sppg_id,
                'master_bahan_global_id' => $validated['master_bahan_global_id'],
                'quantity' => $validated['quantity'],
                'status' => $validated['status'] ?? 'ada', // Default status "ada"
                'notes' => $validated['notes'] ?? null,
                'created_by' => $currentUser->id,
            ]);

            DB::commit();

            return $this->successResponse(
                $stock->fresh()->load(['masterBahanGlobal', 'creator']),
                'Stock bahan dapur berhasil dibuat',
                201
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->handleException($e, 'Creating stock bahan dapur');
        }
    }

    public function update(Request $request, StockBahanDapur $stockBahanDapur)
    {
        try {
            $currentUser = auth()->user();
            if ($stockBahanDapur->sppg_id !== $currentUser->sppg_id) {
                return $this->errorResponse('Tidak memiliki akses', 403);
            }

            // Hanya petugas dapur dan admin sppg yang bisa update
            $allowedRoles = ['petugas-dapur', 'admin-sppg', 'admin'];
            if (!in_array($currentUser->role?->slug, $allowedRoles)) {
                return $this->errorResponse('Hanya Petugas Dapur dan Admin SPPG yang dapat mengupdate stock bahan dapur', 403);
            }

            $validated = $request->validate([
                'master_bahan_global_id' => [
                    'sometimes',
                    Rule::exists('master_bahan_global', 'id')
                        ->where('sppg_id', $currentUser->sppg_id)
                ],
                'quantity' => 'sometimes|numeric|min:0',
                'status' => ['sometimes', Rule::in(array_keys(StockBahanDapur::STATUSES))],
                'notes' => 'nullable|string|max:1000',
            ]);

            // If quantity is being updated, it's an addition (stock masuk)
            if (isset($validated['quantity']) && $validated['quantity'] > 0) {
                $stockBahanDapur->quantity += $validated['quantity'];
            }

            // Update status if provided
            if (isset($validated['status'])) {
                $stockBahanDapur->status = $validated['status'];
            }

            if (isset($validated['notes'])) {
                $stockBahanDapur->notes = $validated['notes'];
            }

            $stockBahanDapur->save();

            return $this->successResponse(
                $stockBahanDapur->fresh()->load(['masterBahanGlobal', 'creator']),
                'Stock bahan dapur berhasil diupdate'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Updating stock bahan dapur');
        }
    }

    public function destroy(StockBahanDapur $stockBahanDapur)
    {
        try {
            $currentUser = auth()->user();
            if ($stockBahanDapur->sppg_id !== $currentUser->sppg_id) {
                return $this->errorResponse('Tidak memiliki akses', 403);
            }

            // Hanya petugas dapur dan admin sppg yang bisa hapus
            $allowedRoles = ['petugas-dapur', 'admin-sppg', 'admin'];
            if (!in_array($currentUser->role?->slug, $allowedRoles)) {
                return $this->errorResponse('Hanya Petugas Dapur dan Admin SPPG yang dapat menghapus stock bahan dapur', 403);
            }

            $stockBahanDapur->delete();

            return $this->successResponse(null, 'Stock bahan dapur berhasil dihapus');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Deleting stock bahan dapur');
        }
    }

    public function generateRequest(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $validated = $request->validate([
                'bahan_ids' => 'required|array|min:1',
                'bahan_ids.*' => [
                    'required',
                    Rule::exists('master_bahan_global', 'id')
                        ->where('sppg_id', $currentUser->sppg_id)
                ],
            ]);

            $materials = MasterBahanGlobal::whereIn('id', $validated['bahan_ids'])
                ->where('sppg_id', $currentUser->sppg_id)
                ->get();

            $stocks = StockBahanDapur::whereIn('master_bahan_global_id', $validated['bahan_ids'])
                ->where('sppg_id', $currentUser->sppg_id)
                ->get()
                ->keyBy('master_bahan_global_id');

            $requestItems = [];
            foreach ($materials as $material) {
                $stock = $stocks->get($material->id);
                $status = $this->service->calculateStatus($material, $stock);
                $rekomendasi = $this->service->getRekomendasi($status);

                if ($rekomendasi !== 'AMAN') {
                    $requestItems[] = [
                        'id_bahan' => $material->id,
                        'nama_bahan' => $material->nama_bahan,
                        'satuan' => $material->satuan,
                        'stok_saat_ini' => $stock ? (float) $stock->quantity : 0,
                        'status' => $status,
                        'catatan_default' => "Bahan global di dapur berstatus " . ucfirst(str_replace('_', ' ', $status)) . ", mohon dilakukan pengadaan.",
                    ];
                }
            }

            return $this->successResponse([
                'items' => $requestItems,
                'total' => count($requestItems),
            ], 'Request generated successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Generating request');
        }
    }
}
