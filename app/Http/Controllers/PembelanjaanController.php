<?php

namespace App\Http\Controllers;

use App\Models\Pembelanjaan;
use App\Models\AjukanBahan;
use App\Models\BahanMasukDapur;
use Illuminate\Http\Request;

class PembelanjaanController extends Controller
{
    /**
     * Store pembelanjaan
     */
    public function store(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $validated = $request->validate([
                'ajukan_bahan_id' => 'required|exists:ajukan_bahan,id',
                'menu_date' => 'required|date',
                'bahan_pokok_selected' => 'nullable|array',
                'bahan_masak_selected' => 'nullable|array',
                'catatan' => 'nullable|string',
            ]);

            // Check if ajukan bahan exists and belongs to same sppg
            $ajukanBahan = AjukanBahan::where('id', $validated['ajukan_bahan_id'])
                ->where('sppg_id', $currentUser->sppg_id)
                ->first();

            if (!$ajukanBahan) {
                return $this->errorResponse('Pengajuan bahan tidak ditemukan', 404);
            }

            // Check if already exists (termasuk yang pending atau draft belanja)
            $existing = Pembelanjaan::where('sppg_id', $currentUser->sppg_id)
                ->where('ajukan_bahan_id', $validated['ajukan_bahan_id'])
                ->whereIn('status', ['pending', 'draft belanja', 'diproses'])
                ->first();

            if ($existing) {
                return $this->errorResponse('Pembelanjaan untuk pengajuan ini sudah ada', 422);
            }

            // Status pembelanjaan selalu "pending" (untuk Dapur)
            // Admin status di ajukan_bahan diupdate menjadi "draft belanja" (untuk Admin SPPG)
            $pembelanjaan = Pembelanjaan::create([
                'sppg_id' => $currentUser->sppg_id,
                'ajukan_bahan_id' => $validated['ajukan_bahan_id'],
                'menu_date' => $validated['menu_date'],
                'bahan_pokok_selected' => $validated['bahan_pokok_selected'] ?? [],
                'bahan_masak_selected' => $validated['bahan_masak_selected'] ?? [],
                'catatan' => $validated['catatan'] ?? null,
                'status' => 'pending', // Status pembelanjaan selalu "pending" (untuk Dapur)
                'created_by' => $currentUser->id,
            ]);

            // Update status ajukan bahan
            // Status dapur tetap "pending" (tidak berubah)
            // Admin status diupdate menjadi "draft belanja" (untuk Admin SPPG)
            $ajukanBahan->update([
                'admin_status' => 'draft belanja', // Status admin berubah menjadi "draft belanja"
                'status' => 'pending', // Status dapur tetap pending
                'processed_by' => $currentUser->id,
                'processed_at' => now(),
            ]);

            return $this->successResponse([
                'id' => $pembelanjaan->id,
                'message' => 'Pembelanjaan berhasil dibuat',
            ], 'Pembelanjaan created successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Creating pembelanjaan');
        }
    }

    /**
     * Get all pembelanjaan
     */
    public function index(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            // Hanya tampilkan yang belum "Proses Semua" (belum po selesai). Yang po selesai pindah ke Riwayat Belanja.
            $query = Pembelanjaan::where('sppg_id', $currentUser->sppg_id)
                ->where('status', '!=', 'po selesai')
                ->with(['ajukanBahan.creator', 'creator'])
                ->orderBy('created_at', 'desc');

            // Filter by status (opsional)
            if ($request->has('status')) {
                $query->where('status', $request->get('status'));
            }

            // Filter by date
            if ($request->has('date')) {
                $query->whereDate('menu_date', $request->get('date'));
            }

            $pembelanjaan = $query->get()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'menu_date' => $item->menu_date->format('Y-m-d'),
                    'formatted_date' => $item->menu_date->locale('id')->isoFormat('dddd, D MMMM YYYY'),
                    'bahan_pokok_selected' => $item->bahan_pokok_selected ?? [],
                    'bahan_masak_selected' => $item->bahan_masak_selected ?? [],
                    'status' => $item->status,
                    'catatan' => $item->catatan,
                    'created_at' => $item->created_at,
                    'creator' => $item->creator ? $item->creator->name : null,
                    'ajukan_bahan' => [
                        'id' => $item->ajukanBahan->id,
                        'total_porsi' => $item->ajukanBahan->total_porsi,
                        'formatted_date' => $item->ajukanBahan->menu_date->locale('id')->isoFormat('dddd, D MMMM YYYY'),
                        'admin_status' => $item->ajukanBahan->admin_status, // Status admin untuk ditampilkan
                    ],
                ];
            });

            return $this->successResponse($pembelanjaan, 'Pembelanjaan retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching pembelanjaan');
        }
    }

    /**
     * Mark pembelanjaan as ready for PO
     */
    public function siapPO($id)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $pembelanjaan = Pembelanjaan::where('id', $id)
                ->where('sppg_id', $currentUser->sppg_id)
                ->with('ajukanBahan')
                ->first();

            if (!$pembelanjaan) {
                return $this->errorResponse('Pembelanjaan tidak ditemukan', 404);
            }

            // Cek admin_status dari ajukan_bahan, bukan status pembelanjaan
            if ($pembelanjaan->ajukanBahan->admin_status !== 'draft belanja') {
                return $this->errorResponse('Hanya pembelanjaan dengan admin status draft belanja yang dapat diubah menjadi Siap PO', 422);
            }

            // Proses Semua: status = po selesai, status_admin = masuk dapur, status_dapur = bahan masuk
            $pembelanjaan->update([
                'status' => 'po selesai',
                'processed_by' => $currentUser->id,
                'processed_at' => now(),
            ]);

            // Admin status ajukan_bahan → "masuk dapur" (bahan dikirim ke dapur)
            $ajukanBahan = $pembelanjaan->ajukanBahan;
            $ajukanBahan->update([
                'admin_status' => 'masuk dapur',
            ]);

            // Kirim data ke Dapur: buat record Bahan Masuk Dapur (tanggal, penerima, menu, bahan)
            BahanMasukDapur::create([
                'sppg_id' => $pembelanjaan->sppg_id,
                'pembelanjaan_id' => $pembelanjaan->id,
                'ajukan_bahan_id' => $ajukanBahan->id,
                'menu_date' => $pembelanjaan->menu_date,
                'admin_status' => 'po selesai',
                'dapur_status' => 'bahan masuk',
                'total_porsi' => $ajukanBahan->total_porsi ?? 0,
                'recipients' => $ajukanBahan->recipients ?? [],
                'bahan_pokok_selected' => $pembelanjaan->bahan_pokok_selected ?? [],
                'bahan_masak_selected' => $pembelanjaan->bahan_masak_selected ?? [],
            ]);

            return $this->successResponse([
                'id' => $pembelanjaan->id,
                'status' => $pembelanjaan->status,
                'message' => 'Proses Semua berhasil. Status PO selesai, data telah dikirim ke Dapur (Bahan Masuk).',
            ], 'Pembelanjaan marked as ready for PO');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Marking pembelanjaan as ready for PO');
        }
    }

    /**
     * Riwayat Belanja: data pembelanjaan (bisa filter by admin_status: draft belanja, masuk dapur)
     */
    public function riwayat(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $query = Pembelanjaan::where('sppg_id', $currentUser->sppg_id)
                ->with('ajukanBahan')
                ->orderBy('menu_date', 'desc')
                ->orderBy('created_at', 'desc');

            if ($request->filled('date')) {
                $query->whereDate('menu_date', $request->get('date'));
            }

            // Filter by admin_status: draft belanja | masuk dapur
            if ($request->filled('admin_status')) {
                $status = $request->get('admin_status');
                if (in_array($status, ['draft belanja', 'masuk dapur'], true)) {
                    $query->whereHas('ajukanBahan', function ($q) use ($status) {
                        $q->where('admin_status', $status);
                    });
                }
            }

            $list = $query->get()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'menu_date' => $item->menu_date->format('Y-m-d'),
                    'formatted_date' => $item->menu_date->locale('id')->isoFormat('dddd, D MMMM YYYY'),
                    'admin_status' => $item->ajukanBahan->admin_status ?? 'masuk dapur',
                ];
            });

            return $this->successResponse($list, 'Riwayat belanja retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching riwayat belanja');
        }
    }

    /**
     * Delete pembelanjaan
     */
    public function destroy($id)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $pembelanjaan = Pembelanjaan::where('id', $id)
                ->where('sppg_id', $currentUser->sppg_id)
                ->with('ajukanBahan')
                ->first();

            if (!$pembelanjaan) {
                return $this->errorResponse('Pembelanjaan tidak ditemukan', 404);
            }

            // Update admin_status ajukan_bahan kembali ke 'pengajuan'
            $ajukanBahan = $pembelanjaan->ajukanBahan;
            if ($ajukanBahan && $ajukanBahan->admin_status === 'draft belanja') {
                $ajukanBahan->update([
                    'admin_status' => 'pengajuan',
                ]);
            }

            // Soft delete pembelanjaan
            $pembelanjaan->delete();

            return $this->successResponse(null, 'Pembelanjaan berhasil dihapus');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Deleting pembelanjaan');
        }
    }
}
