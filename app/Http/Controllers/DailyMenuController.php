<?php

namespace App\Http\Controllers;

use App\Models\DailyMenu;
use App\Models\DailyMenuRawMaterial;
use App\Models\MitraRecipientRequirement;
use App\Models\RawMaterial;
use App\Models\Sppg;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DailyMenuController extends Controller
{
    /**
     * Get available recipient categories (only those with count > 0)
     */
    public function getAvailableCategories(Request $request)
    {
        try {
            $currentUser = auth()->user();
            
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $sppg = Sppg::find($currentUser->sppg_id);
            if (!$sppg || !$sppg->mitra_id) {
                return $this->successResponse([], 'SPPG tidak memiliki mitra');
            }

            // Get recipient requirements from MITRA
            $requirements = MitraRecipientRequirement::where('mitra_id', $sppg->mitra_id)
                ->where('total_count', '>', 0)
                ->get();

            $categories = [];
            foreach (DailyMenu::CATEGORIES as $key => $label) {
                $requirement = $requirements->firstWhere('recipient_category', $key);
                if ($requirement && $requirement->total_count > 0) {
                    $categories[] = [
                        'category' => $key,
                        'label' => $label,
                        'total_count' => $requirement->total_count,
                    ];
                }
            }

            return $this->successResponse($categories, 'Available categories retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching available categories');
        }
    }

    /**
     * List daily menus
     */
    public function index(Request $request)
    {
        try {
            $currentUser = auth()->user();
            
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $query = DailyMenu::with(['rawMaterials.rawMaterial', 'creator'])
                ->where('sppg_id', $currentUser->sppg_id);

            // Filter by date
            if ($request->has('date')) {
                $query->whereDate('menu_date', $request->date);
            }

            // Filter by date range
            if ($request->has('start_date') && $request->has('end_date')) {
                $query->whereBetween('menu_date', [$request->start_date, $request->end_date]);
            }

            // Filter by category
            if ($request->has('recipient_category')) {
                $query->where('recipient_category', $request->recipient_category);
            }

            $menus = $query->orderBy('menu_date', 'desc')
                ->orderBy('recipient_category')
                ->get();

            return $this->successResponse($menus, 'Daily menus retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching daily menus');
        }
    }

    /**
     * Get daily menu detail
     */
    public function show(DailyMenu $dailyMenu)
    {
        try {
            $currentUser = auth()->user();
            
            // Check authorization
            if ($dailyMenu->sppg_id !== $currentUser->sppg_id) {
                return $this->errorResponse('Tidak memiliki akses untuk melihat menu ini', 403);
            }

            return $this->successResponse(
                $dailyMenu->load(['rawMaterials.rawMaterial', 'creator']),
                'Daily menu retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching daily menu');
        }
    }

    /**
     * Create daily menu (Ahli Gizi only)
     */
    public function store(Request $request)
    {
        try {
            $currentUser = auth()->user();
            
            // Only Ahli Gizi can create
            if ($currentUser->role?->slug !== 'ahli-gizi') {
                return $this->errorResponse('Hanya Ahli Gizi yang dapat membuat menu harian', 403);
            }

            if (!$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $sppg = Sppg::find($currentUser->sppg_id);
            if (!$sppg || !$sppg->mitra_id) {
                return $this->errorResponse('SPPG tidak memiliki mitra', 404);
            }

            $validated = $request->validate([
                'menu_date' => 'required|date',
                'recipient_category' => [
                    'required',
                    Rule::in(array_keys(DailyMenu::CATEGORIES))
                ],
                'menu_name' => 'required|string|max:255',
                'notes' => 'nullable|string|max:1000',
                'raw_materials' => 'required|array|min:1',
                'raw_materials.*.raw_material_id' => 'required|exists:raw_materials,id',
                'raw_materials.*.quantity_per_portion' => 'required|numeric|min:0',
                'raw_materials.*.unit' => 'required|string|max:20',
            ]);

            // Validate category has recipients > 0
            $requirement = MitraRecipientRequirement::where('mitra_id', $sppg->mitra_id)
                ->where('recipient_category', $validated['recipient_category'])
                ->first();

            if (!$requirement || $requirement->total_count <= 0) {
                return $this->errorResponse(
                    'Kategori penerima manfaat ini belum memiliki jumlah penerima atau jumlahnya 0',
                    422
                );
            }

            $recipientCount = $requirement->total_count;

            DB::beginTransaction();

            // Create daily menu
            $dailyMenu = DailyMenu::create([
                'sppg_id' => $currentUser->sppg_id,
                'menu_date' => $validated['menu_date'],
                'recipient_category' => $validated['recipient_category'],
                'menu_name' => $validated['menu_name'],
                'notes' => $validated['notes'] ?? null,
                'created_by' => $currentUser->id,
            ]);

            // Create raw materials and calculate total
            foreach ($validated['raw_materials'] as $rm) {
                $totalQuantity = $rm['quantity_per_portion'] * $recipientCount;

                DailyMenuRawMaterial::create([
                    'daily_menu_id' => $dailyMenu->id,
                    'raw_material_id' => $rm['raw_material_id'],
                    'quantity_per_portion' => $rm['quantity_per_portion'],
                    'unit' => $rm['unit'],
                    'total_quantity' => $totalQuantity,
                ]);
            }

            DB::commit();

            return $this->successResponse(
                $dailyMenu->fresh()->load(['rawMaterials.rawMaterial', 'creator']),
                'Menu harian berhasil dibuat',
                201
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->handleException($e, 'Creating daily menu');
        }
    }

    /**
     * Update daily menu (Ahli Gizi only)
     */
    public function update(Request $request, DailyMenu $dailyMenu)
    {
        try {
            $currentUser = auth()->user();
            
            // Only Ahli Gizi can update
            if ($currentUser->role?->slug !== 'ahli-gizi') {
                return $this->errorResponse('Hanya Ahli Gizi yang dapat mengupdate menu harian', 403);
            }

            // Check authorization
            if ($dailyMenu->sppg_id !== $currentUser->sppg_id) {
                return $this->errorResponse('Tidak memiliki akses untuk mengupdate menu ini', 403);
            }

            $sppg = Sppg::find($currentUser->sppg_id);
            if (!$sppg || !$sppg->mitra_id) {
                return $this->errorResponse('SPPG tidak memiliki mitra', 404);
            }

            $validated = $request->validate([
                'menu_name' => 'sometimes|string|max:255',
                'notes' => 'nullable|string|max:1000',
                'raw_materials' => 'sometimes|array|min:1',
                'raw_materials.*.raw_material_id' => 'required|exists:raw_materials,id',
                'raw_materials.*.quantity_per_portion' => 'required|numeric|min:0',
                'raw_materials.*.unit' => 'required|string|max:20',
            ]);

            // Get recipient count
            $requirement = MitraRecipientRequirement::where('mitra_id', $sppg->mitra_id)
                ->where('recipient_category', $dailyMenu->recipient_category)
                ->first();

            if (!$requirement || $requirement->total_count <= 0) {
                return $this->errorResponse(
                    'Kategori penerima manfaat ini tidak memiliki jumlah penerima yang valid',
                    422
                );
            }

            $recipientCount = $requirement->total_count;

            DB::beginTransaction();

            // Update menu
            if (isset($validated['menu_name'])) {
                $dailyMenu->menu_name = $validated['menu_name'];
            }
            if (isset($validated['notes'])) {
                $dailyMenu->notes = $validated['notes'];
            }
            $dailyMenu->save();

            // Update raw materials if provided
            if (isset($validated['raw_materials'])) {
                // Delete existing raw materials
                $dailyMenu->rawMaterials()->delete();

                // Create new raw materials
                foreach ($validated['raw_materials'] as $rm) {
                    $totalQuantity = $rm['quantity_per_portion'] * $recipientCount;

                    DailyMenuRawMaterial::create([
                        'daily_menu_id' => $dailyMenu->id,
                        'raw_material_id' => $rm['raw_material_id'],
                        'quantity_per_portion' => $rm['quantity_per_portion'],
                        'unit' => $rm['unit'],
                        'total_quantity' => $totalQuantity,
                    ]);
                }
            }

            DB::commit();

            return $this->successResponse(
                $dailyMenu->fresh()->load(['rawMaterials.rawMaterial', 'creator']),
                'Menu harian berhasil diupdate'
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->handleException($e, 'Updating daily menu');
        }
    }

    /**
     * Delete daily menu (Ahli Gizi only)
     */
    public function destroy(DailyMenu $dailyMenu)
    {
        try {
            $currentUser = auth()->user();
            
            // Only Ahli Gizi can delete
            if ($currentUser->role?->slug !== 'ahli-gizi') {
                return $this->errorResponse('Hanya Ahli Gizi yang dapat menghapus menu harian', 403);
            }

            // Check authorization
            if ($dailyMenu->sppg_id !== $currentUser->sppg_id) {
                return $this->errorResponse('Tidak memiliki akses untuk menghapus menu ini', 403);
            }

            $dailyMenu->delete();

            return $this->successResponse(null, 'Menu harian berhasil dihapus');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Deleting daily menu');
        }
    }

    /**
     * Get raw materials summary (total per category, per day, per week)
     */
    public function rawMaterialsSummary(Request $request)
    {
        try {
            $currentUser = auth()->user();
            
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $query = DailyMenuRawMaterial::with(['dailyMenu', 'rawMaterial'])
                ->whereHas('dailyMenu', function ($q) use ($currentUser) {
                    $q->where('sppg_id', $currentUser->sppg_id);
                });

            // Filter by date
            if ($request->has('date')) {
                $query->whereHas('dailyMenu', function ($q) use ($request) {
                    $q->whereDate('menu_date', $request->date);
                });
            }

            // Filter by date range
            if ($request->has('start_date') && $request->has('end_date')) {
                $query->whereHas('dailyMenu', function ($q) use ($request) {
                    $q->whereBetween('menu_date', [$request->start_date, $request->end_date]);
                });
            }

            // Filter by category
            if ($request->has('recipient_category')) {
                $query->whereHas('dailyMenu', function ($q) use ($request) {
                    $q->where('recipient_category', $request->recipient_category);
                });
            }

            $rawMaterials = $query->get();

            // Group by raw material and calculate totals
            $summary = [];
            foreach ($rawMaterials as $rm) {
                $materialId = $rm->raw_material_id;
                $materialName = $rm->rawMaterial->name ?? 'Unknown';
                $unit = $rm->unit;

                if (!isset($summary[$materialId])) {
                    $summary[$materialId] = [
                        'raw_material_id' => $materialId,
                        'raw_material_name' => $materialName,
                        'unit' => $unit,
                        'total_quantity' => 0,
                        'categories' => [],
                    ];
                }

                $summary[$materialId]['total_quantity'] += $rm->total_quantity;
                
                $category = $rm->dailyMenu->recipient_category;
                if (!isset($summary[$materialId]['categories'][$category])) {
                    $summary[$materialId]['categories'][$category] = 0;
                }
                $summary[$materialId]['categories'][$category] += $rm->total_quantity;
            }

            return $this->successResponse(array_values($summary), 'Raw materials summary retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching raw materials summary');
        }
    }
}
