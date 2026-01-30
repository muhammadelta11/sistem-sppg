<?php

namespace App\Http\Controllers;

use App\Models\RequestBahanDapur;
use App\Models\StockBahanDapur;
use App\Models\MasterBahanGlobal;
use App\Models\AjukanBahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RequestBahanDapurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $currentUser = auth()->user();
        $sppgId = $currentUser->sppg_id;

        $query = RequestBahanDapur::where('sppg_id', $sppgId)
            ->with(['stockBahanDapur.masterBahanGlobal', 'masterBahanGlobal', 'creator', 'processor']);

        // Filter by tipe_request
        if ($request->has('tipe_request')) {
            $query->where('tipe_request', $request->tipe_request);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->has('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $requests = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $requests->items(),
            'meta' => [
                'current_page' => $requests->currentPage(),
                'last_page' => $requests->lastPage(),
                'per_page' => $requests->perPage(),
                'total' => $requests->total(),
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $currentUser = auth()->user();
        
        // Only petugas-dapur, admin-sppg, and admin can create requests
        if (!in_array($currentUser->role?->slug, ['petugas-dapur', 'admin-sppg', 'admin'])) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only Petugas Dapur, Admin SPPG, and Admin can create requests.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'tipe_request' => 'required|in:bahan_lama,bahan_baru',
            'stock_bahan_dapur_id' => 'required_if:tipe_request,bahan_lama|exists:stock_bahan_dapur,id',
            'master_bahan_global_id' => 'required_if:tipe_request,bahan_baru|exists:master_bahan_global,id',
            'kegunaan' => 'required_if:tipe_request,bahan_baru|string|max:500',
            'perkiraan_per_porsi' => 'required_if:tipe_request,bahan_baru|numeric|min:0.0001',
            'satuan_per_porsi' => 'required_if:tipe_request,bahan_baru|string|max:20',
            'catatan' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Validate stock_bahan_dapur_id belongs to same sppg
            if ($request->tipe_request === 'bahan_lama') {
                $stock = StockBahanDapur::where('id', $request->stock_bahan_dapur_id)
                    ->where('sppg_id', $currentUser->sppg_id)
                    ->first();
                
                if (!$stock) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Stock bahan tidak ditemukan atau tidak memiliki akses.',
                    ], 404);
                }
            }

            // Validate master_bahan_global_id belongs to same sppg
            if ($request->tipe_request === 'bahan_baru') {
                $master = MasterBahanGlobal::where('id', $request->master_bahan_global_id)
                    ->where('sppg_id', $currentUser->sppg_id)
                    ->first();
                
                if (!$master) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Master bahan tidak ditemukan atau tidak memiliki akses.',
                    ], 404);
                }
            }

            $requestData = [
                'sppg_id' => $currentUser->sppg_id,
                'tipe_request' => $request->tipe_request,
                'status' => 'pending',
                'created_by' => $currentUser->id,
            ];

            if ($request->tipe_request === 'bahan_lama') {
                $requestData['stock_bahan_dapur_id'] = $request->stock_bahan_dapur_id;
            } else {
                $requestData['master_bahan_global_id'] = $request->master_bahan_global_id;
                $requestData['kegunaan'] = $request->kegunaan;
                $requestData['perkiraan_per_porsi'] = $request->perkiraan_per_porsi;
                $requestData['satuan_per_porsi'] = $request->satuan_per_porsi;
            }

            if ($request->has('catatan')) {
                $requestData['catatan'] = $request->catatan;
            }

            $requestBahan = RequestBahanDapur::create($requestData);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Request bahan berhasil diajukan.',
                'data' => $requestBahan->load(['stockBahanDapur.masterBahanGlobal', 'masterBahanGlobal', 'creator']),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengajukan request: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $currentUser = auth()->user();
        $sppgId = $currentUser->sppg_id;

        $requestBahan = RequestBahanDapur::where('id', $id)
            ->where('sppg_id', $sppgId)
            ->with(['stockBahanDapur.masterBahanGlobal', 'masterBahanGlobal', 'creator', 'processor'])
            ->first();

        if (!$requestBahan) {
            return response()->json([
                'success' => false,
                'message' => 'Request tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $requestBahan,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $currentUser = auth()->user();
        $sppgId = $currentUser->sppg_id;

        $requestBahan = RequestBahanDapur::where('id', $id)
            ->where('sppg_id', $sppgId)
            ->first();

        if (!$requestBahan) {
            return response()->json([
                'success' => false,
                'message' => 'Request tidak ditemukan.',
            ], 404);
        }

        // Only creator can update pending requests, or admin can update status
        if ($requestBahan->status !== 'pending' && $currentUser->id !== $requestBahan->created_by) {
            if (!in_array($currentUser->role?->slug, ['admin-sppg', 'admin'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya dapat mengupdate request yang masih pending atau sebagai admin.',
                ], 403);
            }
        }

        $validator = Validator::make($request->all(), [
            'catatan' => 'nullable|string|max:1000',
            'status' => 'nullable|in:pending,diproses,diterima,ditolak',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            DB::beginTransaction();

            if ($request->has('catatan')) {
                $requestBahan->catatan = $request->catatan;
            }

            // Only admin can change status
            if ($request->has('status') && in_array($currentUser->role?->slug, ['admin-sppg', 'admin'])) {
                $requestBahan->status = $request->status;
                if ($request->status !== 'pending') {
                    $requestBahan->processed_by = $currentUser->id;
                    $requestBahan->processed_at = now();
                }
            }

            $requestBahan->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Request berhasil diupdate.',
                'data' => $requestBahan->load(['stockBahanDapur.masterBahanGlobal', 'masterBahanGlobal', 'creator', 'processor']),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate request: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $currentUser = auth()->user();
        $sppgId = $currentUser->sppg_id;

        $requestBahan = RequestBahanDapur::where('id', $id)
            ->where('sppg_id', $sppgId)
            ->first();

        if (!$requestBahan) {
            return response()->json([
                'success' => false,
                'message' => 'Request tidak ditemukan.',
            ], 404);
        }

        // Only creator can delete pending requests, or admin can delete any
        if ($requestBahan->status !== 'pending' && $currentUser->id !== $requestBahan->created_by) {
            if (!in_array($currentUser->role?->slug, ['admin-sppg', 'admin'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya dapat menghapus request yang masih pending atau sebagai admin.',
                ], 403);
            }
        }

        try {
            $requestBahan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Request berhasil dihapus.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus request: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get requests by date for Admin SPPG
     */
    public function getByDate(Request $request)
    {
        try {
            $currentUser = auth()->user();
            $sppgId = $currentUser->sppg_id;

            // If no date provided, get all dates
            $date = $request->get('date');

            // Get requests from Petugas Dapur (RequestBahanDapur)
            $requestsQuery = RequestBahanDapur::where('sppg_id', $sppgId);
            if ($date) {
                $requestsQuery->whereDate('created_at', $date);
            }
            $requests = $requestsQuery->with([
                    'stockBahanDapur.masterBahanGlobal',
                    'masterBahanGlobal',
                    'creator',
                    'processor'
                ])
                ->orderBy('created_at', 'desc')
                ->get();

            // Get requests from Ahli Gizi (AjukanBahan)
            // Tampilkan yang admin_status = 'pengajuan' atau 'pending' (untuk Admin SPPG)
            // Atau yang admin_status null tapi status = 'pending' (data lama)
            $ajukanQuery = AjukanBahan::where('sppg_id', $sppgId)
                ->where(function($query) {
                    $query->whereIn('admin_status', ['pengajuan', 'pending'])
                          ->orWhere(function($q) {
                              $q->whereNull('admin_status')
                                ->where('status', 'pending');
                          });
                });
            
            if ($date) {
                $ajukanQuery->whereDate('menu_date', $date);
            }
            
            $ajukanBahan = $ajukanQuery->with(['creator', 'processor'])
                ->orderBy('created_at', 'desc')
                ->get();

            // Filter out yang sudah ada di pembelanjaan (sudah diproses)
            // Hanya yang belum ada di pembelanjaan yang ditampilkan
            $pembelanjaanIds = \App\Models\Pembelanjaan::where('sppg_id', $sppgId)
                ->where('status', '!=', 'dibatalkan')
                ->pluck('ajukan_bahan_id')
                ->toArray();
            
            $ajukanBahan = $ajukanBahan->filter(function ($item) use ($pembelanjaanIds) {
                return !in_array($item->id, $pembelanjaanIds);
            });

            // Group by bahan name (from Petugas Dapur)
            $bahanList = [];
            foreach ($requests as $req) {
                $bahanName = null;
                
                if ($req->tipe_request === 'bahan_lama' && $req->stockBahanDapur && $req->stockBahanDapur->masterBahanGlobal) {
                    $bahanName = $req->stockBahanDapur->masterBahanGlobal->nama_bahan;
                } elseif ($req->tipe_request === 'bahan_baru' && $req->masterBahanGlobal) {
                    $bahanName = $req->masterBahanGlobal->nama_bahan;
                }

                if ($bahanName) {
                    if (!isset($bahanList[$bahanName])) {
                        $bahanList[$bahanName] = [
                            'nama_bahan' => $bahanName,
                            'tipe_request' => $req->tipe_request,
                            'status' => $req->status,
                            'count' => 0,
                            'requests' => []
                        ];
                    }
                    $bahanList[$bahanName]['count']++;
                    $bahanList[$bahanName]['requests'][] = [
                        'id' => $req->id,
                        'status' => $req->status,
                        'catatan' => $req->catatan,
                        'created_at' => $req->created_at,
                        'creator' => $req->creator ? $req->creator->name : null,
                    ];
                }
            }

            // Add ajukan from Ahli Gizi
            $ajukanList = [];
            foreach ($ajukanBahan as $ajukan) {
                // Untuk data lama yang admin_status null, set default ke 'pending'
                $adminStatus = $ajukan->admin_status ?? 'pending';
                
                $ajukanList[] = [
                    'id' => $ajukan->id,
                    'type' => 'ajukan_ahli_gizi',
                    'menu_date' => $ajukan->menu_date->format('Y-m-d'),
                    'formatted_date' => $ajukan->menu_date->locale('id')->isoFormat('dddd, D MMMM YYYY'),
                    'total_porsi' => $ajukan->total_porsi,
                    'recipients' => $ajukan->recipients ?? [],
                    'bahan_pokok' => $ajukan->bahan_pokok ?? [],
                    'bahan_masak' => $ajukan->bahan_masak ?? [],
                    'status' => $ajukan->status, // Status untuk Dapur
                    'admin_status' => $adminStatus, // Status untuk Admin SPPG (default 'pending' jika null)
                    'catatan' => $ajukan->catatan,
                    'created_at' => $ajukan->created_at,
                    'creator' => $ajukan->creator ? $ajukan->creator->name : null,
                ];
            }

            $responseData = [
                'bahan' => array_values($bahanList), // From Petugas Dapur
                'ajukan_ahli_gizi' => $ajukanList, // From Ahli Gizi
                'total' => count($bahanList) + count($ajukanList),
            ];

            if ($date) {
                $responseData['date'] = $date;
                $responseData['formatted_date'] = \Carbon\Carbon::parse($date)->locale('id')->isoFormat('dddd, D MMMM YYYY');
            }

            return response()->json([
                'success' => true,
                'data' => $responseData,
                'message' => 'Permintaan bahan retrieved successfully'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error fetching permintaan bahan by date: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $currentUser->id ?? null,
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data permintaan bahan: ' . $e->getMessage(),
            ], 500);
        }
    }
}
