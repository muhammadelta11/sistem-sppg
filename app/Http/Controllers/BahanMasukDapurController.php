<?php

namespace App\Http\Controllers;

use App\Models\BahanMasukDapur;
use Illuminate\Http\Request;

class BahanMasukDapurController extends Controller
{
    /**
     * List bahan masuk (dikirim dari admin) untuk SPPG dapur
     */
    public function index(Request $request)
    {
        try {
            $user = auth()->user();
            if (!$user || !$user->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $query = BahanMasukDapur::where('sppg_id', $user->sppg_id)
                ->orderBy('menu_date', 'desc')
                ->orderBy('created_at', 'desc');

            if ($request->filled('date')) {
                $query->whereDate('menu_date', $request->get('date'));
            }

            $list = $query->get()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'menu_date' => $item->menu_date->format('Y-m-d'),
                    'formatted_date' => $item->menu_date->locale('id')->isoFormat('dddd, D MMMM YYYY'),
                    'admin_status' => $item->admin_status,
                    'dapur_status' => $item->dapur_status,
                    'total_porsi' => $item->total_porsi,
                    'recipients_summary' => $this->recipientsSummary($item->recipients),
                    'created_at' => $item->created_at?->toIso8601String(),
                ];
            });

            return $this->successResponse($list, 'Bahan masuk retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching bahan masuk');
        }
    }

    /**
     * Detail satu bahan masuk (untuk modal)
     */
    public function show($id)
    {
        try {
            $user = auth()->user();
            if (!$user || !$user->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $item = BahanMasukDapur::where('id', $id)
                ->where('sppg_id', $user->sppg_id)
                ->first();

            if (!$item) {
                return $this->errorResponse('Data bahan masuk tidak ditemukan', 404);
            }

            $data = [
                'id' => $item->id,
                'menu_date' => $item->menu_date->format('Y-m-d'),
                'formatted_date' => $item->menu_date->locale('id')->isoFormat('dddd, D MMMM YYYY'),
                'admin_status' => $item->admin_status,
                'dapur_status' => $item->dapur_status,
                'total_porsi' => $item->total_porsi,
                'recipients' => $item->recipients ?? [],
                'bahan_pokok_selected' => $item->bahan_pokok_selected ?? [],
                'bahan_masak_selected' => $item->bahan_masak_selected ?? [],
                'confirmed_at' => $item->confirmed_at?->toIso8601String(),
                'created_at' => $item->created_at?->toIso8601String(),
            ];

            return $this->successResponse($data, 'Bahan masuk detail retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching bahan masuk detail');
        }
    }

    /**
     * Konfirmasi bahan masuk (dapur)
     */
    public function konfirmasi($id)
    {
        try {
            $user = auth()->user();
            if (!$user || !$user->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $item = BahanMasukDapur::where('id', $id)
                ->where('sppg_id', $user->sppg_id)
                ->first();

            if (!$item) {
                return $this->errorResponse('Data bahan masuk tidak ditemukan', 404);
            }

            if (in_array($item->dapur_status, ['dikonfirmasi', 'diterima'], true)) {
                return $this->errorResponse('Bahan masuk ini sudah dikonfirmasi', 422);
            }

            $item->update([
                'dapur_status' => 'diterima',
                'confirmed_at' => now(),
                'confirmed_by' => $user->id,
            ]);

            return $this->successResponse([
                'id' => $item->id,
                'dapur_status' => $item->dapur_status,
                'message' => 'Bahan masuk berhasil dikonfirmasi (diterima)',
            ], 'Bahan masuk confirmed');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Confirming bahan masuk');
        }
    }

    private function recipientsSummary(?array $recipients): string
    {
        if (!$recipients || !is_array($recipients)) {
            return '-';
        }
        $names = [];
        foreach ($recipients as $r) {
            $name = $r['category_name'] ?? $r['category_label'] ?? $r['name'] ?? $r['recipient'] ?? null;
            if ($name) {
                $names[] = $name;
            }
        }
        return $names ? implode(', ', array_slice($names, 0, 3)) . (count($names) > 3 ? '...' : '') : '-';
    }
}
