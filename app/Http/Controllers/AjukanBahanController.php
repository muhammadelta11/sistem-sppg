<?php

namespace App\Http\Controllers;

use App\Models\AjukanBahan;
use Illuminate\Http\Request;

class AjukanBahanController extends Controller
{
    /**
     * Get riwayat pengajuan for Ahli Gizi
     */
    public function riwayat(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $query = AjukanBahan::where('sppg_id', $currentUser->sppg_id)
                ->where('created_by', $currentUser->id)
                ->orderBy('created_at', 'desc');

            // Filter by date if provided
            if ($request->has('date') && $request->get('date')) {
                $query->whereDate('menu_date', $request->get('date'));
            }

            $riwayat = $query->get()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'menu_date' => $item->menu_date->format('Y-m-d'),
                    'formatted_date' => $item->menu_date->locale('id')->isoFormat('dddd, D MMMM YYYY'),
                    'total_porsi' => $item->total_porsi,
                    'recipients' => $item->recipients ?? [],
                    'bahan_pokok' => $item->bahan_pokok ?? [],
                    'bahan_masak' => $item->bahan_masak ?? [],
                    'catatan' => $item->catatan,
                    'status' => $item->status,
                    'created_at' => $item->created_at,
                ];
            });

            return $this->successResponse($riwayat, 'Riwayat pengajuan retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching riwayat pengajuan');
        }
    }

    /**
     * Delete ajukan bahan
     */
    public function destroy($id)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $ajukanBahan = AjukanBahan::where('id', $id)
                ->where('sppg_id', $currentUser->sppg_id)
                ->first();

            if (!$ajukanBahan) {
                return $this->errorResponse('Pengajuan bahan tidak ditemukan', 404);
            }

            // Check if sudah ada di pembelanjaan
            $pembelanjaan = \App\Models\Pembelanjaan::where('ajukan_bahan_id', $id)
                ->where('status', '!=', 'dibatalkan')
                ->first();

            if ($pembelanjaan) {
                return $this->errorResponse('Tidak dapat menghapus pengajuan yang sudah ada di pembelanjaan', 422);
            }

            // Soft delete ajukan bahan
            $ajukanBahan->delete();

            return $this->successResponse(null, 'Pengajuan bahan berhasil dihapus');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Deleting ajukan bahan');
        }
    }
}
