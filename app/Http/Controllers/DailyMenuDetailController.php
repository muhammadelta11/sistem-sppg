<?php

namespace App\Http\Controllers;

use App\Models\DailyMenuDetail;
use App\Models\MitraRecipientRequirement;
use App\Models\Sppg;
use App\Models\AjukanBahan;
use App\Services\DailyMenuCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DailyMenuDetailController extends Controller
{
    protected DailyMenuCalculationService $calculationService;

    public function __construct(DailyMenuCalculationService $calculationService)
    {
        $this->calculationService = $calculationService;
    }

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

            $requirements = MitraRecipientRequirement::where('mitra_id', $sppg->mitra_id)
                ->where('total_count', '>', 0)
                ->get();

            $categories = [];
            foreach (DailyMenuDetail::CATEGORIES as $key => $label) {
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

    public function index(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $query = DailyMenuDetail::with([
                'mainRecipe',
                'sideRecipe',
                'fruitRecipe',
                'drinkRecipe',
                'creator'
            ])->where('sppg_id', $currentUser->sppg_id);

            if ($request->filled('date')) {
                $query->whereDate('menu_date', $request->date);
            }

            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('menu_date', [$request->start_date, $request->end_date]);
            }

            if ($request->filled('recipient_category')) {
                $query->where('recipient_category', $request->recipient_category);
            }

            // Exclude dates that have been submitted (ajukan)
            $submittedDates = AjukanBahan::where('sppg_id', $currentUser->sppg_id)
                ->where('created_by', $currentUser->id)
                ->selectRaw('DATE(menu_date) as date')
                ->distinct()
                ->pluck('date')
                ->toArray();

            if (!empty($submittedDates)) {
                $query->whereNotIn(DB::raw('DATE(menu_date)'), $submittedDates);
            }

            $menus = $query->orderBy('menu_date', 'desc')
                ->orderBy('recipient_category')
                ->get();

            return $this->successResponse($menus, 'Daily menu details retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching daily menu details');
        }
    }

    public function show(DailyMenuDetail $dailyMenuDetail)
    {
        try {
            $currentUser = auth()->user();
            if ($dailyMenuDetail->sppg_id !== $currentUser->sppg_id) {
                return $this->errorResponse('Tidak memiliki akses', 403);
            }

            return $this->successResponse(
                $dailyMenuDetail->load(['mainRecipe', 'sideRecipe', 'fruitRecipe', 'drinkRecipe', 'creator']),
                'Daily menu detail retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching daily menu detail');
        }
    }

    public function store(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if ($currentUser->role?->slug !== 'ahli-gizi') {
                return $this->errorResponse('Hanya Ahli Gizi yang dapat membuat menu harian', 403);
            }

            $validated = $request->validate([
                'menu_date' => 'required|date',
                'recipient_category' => ['required', Rule::in(array_keys(DailyMenuDetail::CATEGORIES))],
                'main_recipe_id' => [
                    'required',
                    Rule::exists('menu_recipes', 'id')
                        ->where('sppg_id', $currentUser->sppg_id)
                        ->where('category', 'main')
                ],
                'side_recipe_id' => [
                    'nullable',
                    Rule::exists('menu_recipes', 'id')
                        ->where('sppg_id', $currentUser->sppg_id)
                        ->where('category', 'side')
                ],
                'fruit_recipe_id' => [
                    'nullable',
                    Rule::exists('menu_recipes', 'id')
                        ->where('sppg_id', $currentUser->sppg_id)
                        ->where('category', 'fruit')
                ],
                'drink_recipe_id' => [
                    'nullable',
                    Rule::exists('menu_recipes', 'id')
                        ->where('sppg_id', $currentUser->sppg_id)
                        ->where('category', 'drink')
                ],
                'notes' => 'nullable|string|max:1000',
            ]);

            // Satu tanggal hanya satu menu per kategori penerima
            $exists = DailyMenuDetail::where('sppg_id', $currentUser->sppg_id)
                ->whereDate('menu_date', $validated['menu_date'])
                ->where('recipient_category', $validated['recipient_category'])
                ->exists();
            if ($exists) {
                return $this->errorResponse('Kategori penerima ini sudah memiliki menu untuk tanggal tersebut. Satu tanggal hanya boleh satu input per penerima.', 422);
            }

            // Validate recipients > 0
            $sppg = Sppg::find($currentUser->sppg_id);
            $requirement = $sppg && $sppg->mitra_id
                ? MitraRecipientRequirement::where('mitra_id', $sppg->mitra_id)
                    ->where('recipient_category', $validated['recipient_category'])
                    ->first()
                : null;

            if (!$requirement || $requirement->total_count <= 0) {
                return $this->errorResponse('Kategori penerima manfaat ini belum memiliki jumlah penerima', 422);
            }

            DB::beginTransaction();

            $menu = DailyMenuDetail::create([
                'sppg_id' => $currentUser->sppg_id,
                'menu_date' => $validated['menu_date'],
                'recipient_category' => $validated['recipient_category'],
                'main_recipe_id' => $validated['main_recipe_id'],
                'side_recipe_id' => $validated['side_recipe_id'] ?? null,
                'fruit_recipe_id' => $validated['fruit_recipe_id'] ?? null,
                'drink_recipe_id' => $validated['drink_recipe_id'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'created_by' => $currentUser->id,
            ]);

            DB::commit();

            return $this->successResponse(
                $menu->fresh()->load(['mainRecipe', 'sideRecipe', 'fruitRecipe', 'drinkRecipe', 'creator']),
                'Menu harian berhasil dibuat',
                201
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->handleException($e, 'Creating daily menu detail');
        }
    }

    public function update(Request $request, DailyMenuDetail $dailyMenuDetail)
    {
        try {
            $currentUser = auth()->user();
            if ($currentUser->role?->slug !== 'ahli-gizi') {
                return $this->errorResponse('Hanya Ahli Gizi yang dapat mengupdate menu harian', 403);
            }

            if ($dailyMenuDetail->sppg_id !== $currentUser->sppg_id) {
                return $this->errorResponse('Tidak memiliki akses', 403);
            }

            $validated = $request->validate([
                'main_recipe_id' => [
                    'sometimes',
                    Rule::exists('menu_recipes', 'id')
                        ->where('sppg_id', $currentUser->sppg_id)
                        ->where('category', 'main')
                ],
                'side_recipe_id' => [
                    'nullable',
                    Rule::exists('menu_recipes', 'id')
                        ->where('sppg_id', $currentUser->sppg_id)
                        ->where('category', 'side')
                ],
                'fruit_recipe_id' => [
                    'nullable',
                    Rule::exists('menu_recipes', 'id')
                        ->where('sppg_id', $currentUser->sppg_id)
                        ->where('category', 'fruit')
                ],
                'drink_recipe_id' => [
                    'nullable',
                    Rule::exists('menu_recipes', 'id')
                        ->where('sppg_id', $currentUser->sppg_id)
                        ->where('category', 'drink')
                ],
                'notes' => 'nullable|string|max:1000',
            ]);

            $dailyMenuDetail->fill($validated);
            $dailyMenuDetail->save();

            return $this->successResponse(
                $dailyMenuDetail->fresh()->load(['mainRecipe', 'sideRecipe', 'fruitRecipe', 'drinkRecipe', 'creator']),
                'Menu harian berhasil diupdate'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Updating daily menu detail');
        }
    }

    public function destroy(DailyMenuDetail $dailyMenuDetail)
    {
        try {
            $currentUser = auth()->user();
            if ($currentUser->role?->slug !== 'ahli-gizi') {
                return $this->errorResponse('Hanya Ahli Gizi yang dapat menghapus menu harian', 403);
            }

            if ($dailyMenuDetail->sppg_id !== $currentUser->sppg_id) {
                return $this->errorResponse('Tidak memiliki akses', 403);
            }

            $dailyMenuDetail->delete();
            return $this->successResponse(null, 'Menu harian berhasil dihapus');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Deleting daily menu detail');
        }
    }

    public function getMaterialsSummary(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $date = $request->get('date', now()->format('Y-m-d'));

            // Check if date has been submitted (ajukan)
            $submitted = AjukanBahan::where('sppg_id', $currentUser->sppg_id)
                ->where('created_by', $currentUser->id)
                ->whereDate('menu_date', $date)
                ->exists();

            if ($submitted) {
                // Return empty summary if date has been submitted
                return $this->successResponse([
                    'bahan_pokok' => [],
                    'bahan_masak' => [],
                ], 'Materials summary retrieved successfully');
            }

            $summary = $this->calculationService->getTotalMaterialsByDate($currentUser->sppg_id, $date);

            return $this->successResponse($summary, 'Materials summary retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching materials summary');
        }
    }

    public function getMenuSummary(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $date = $request->get('date', now()->format('Y-m-d'));

            // Check if date has been submitted (ajukan)
            $submitted = AjukanBahan::where('sppg_id', $currentUser->sppg_id)
                ->where('created_by', $currentUser->id)
                ->whereDate('menu_date', $date)
                ->exists();

            if ($submitted) {
                // Return empty summary if date has been submitted
                return $this->successResponse([], 'Menu summary retrieved successfully');
            }

            $summary = $this->calculationService->getMenuSummaryByDate($currentUser->sppg_id, $date);

            return $this->successResponse($summary, 'Menu summary retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching menu summary');
        }
    }

    public function getTotalPorsi(Request $request)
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

            // Get date range or single date
            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date');
            $date = $request->get('date');

            $query = DailyMenuDetail::where('sppg_id', $currentUser->sppg_id);

            if ($date) {
                $query->whereDate('menu_date', $date);
            } elseif ($startDate && $endDate) {
                $query->whereBetween('menu_date', [$startDate, $endDate]);
            }

            // Exclude dates that have been submitted (ajukan)
            $submittedDates = AjukanBahan::where('sppg_id', $currentUser->sppg_id)
                ->where('created_by', $currentUser->id)
                ->selectRaw('DATE(menu_date) as date')
                ->distinct()
                ->pluck('date')
                ->toArray();

            if (!empty($submittedDates)) {
                $query->whereNotIn(DB::raw('DATE(menu_date)'), $submittedDates);
            }

            // Get all menu details grouped by date
            $menuDetails = $query->orderBy('menu_date', 'desc')
                ->orderBy('recipient_category')
                ->get()
                ->groupBy(function ($item) {
                    return $item->menu_date;
                });

            $result = [];

            foreach ($menuDetails as $menuDate => $menus) {
                $totalPorsi = 0;
                $categories = [];

                // Group by recipient_category to avoid duplicate counting
                $uniqueCategories = $menus->pluck('recipient_category')->unique();

                foreach ($uniqueCategories as $category) {
                    $requirement = MitraRecipientRequirement::where('mitra_id', $sppg->mitra_id)
                        ->where('recipient_category', $category)
                        ->first();

                    $recipientCount = $requirement ? (int) $requirement->total_count : 0;
                    
                    if ($recipientCount > 0) {
                        $totalPorsi += $recipientCount;
                        
                        $categories[$category] = [
                            'category' => $category,
                            'category_label' => DailyMenuDetail::CATEGORIES[$category] ?? $category,
                            'count' => $recipientCount,
                        ];
                    }
                }

                $result[] = [
                    'date' => $menuDate,
                    'formatted_date' => \Carbon\Carbon::parse($menuDate)->format('d F Y'),
                    'day_name' => \Carbon\Carbon::parse($menuDate)->locale('id')->dayName,
                    'total_porsi' => $totalPorsi,
                    'categories' => array_values($categories),
                ];
            }

            return $this->successResponse($result, 'Total porsi retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching total porsi');
        }
    }

    /**
     * Get available dates (dates that have menu details)
     */
    public function getAvailableDates(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            // Get all dates with menu details
            $allDates = DailyMenuDetail::where('sppg_id', $currentUser->sppg_id)
                ->selectRaw('DATE(menu_date) as date')
                ->distinct()
                ->pluck('date')
                ->toArray();

            // Get dates that have been submitted (ajukan)
            $submittedDates = AjukanBahan::where('sppg_id', $currentUser->sppg_id)
                ->where('created_by', $currentUser->id)
                ->selectRaw('DATE(menu_date) as date')
                ->distinct()
                ->pluck('date')
                ->toArray();

            // Filter out submitted dates
            $availableDates = array_diff($allDates, $submittedDates);

            $dates = collect($availableDates)
                ->map(function ($date) {
                    $dateObj = \Carbon\Carbon::parse($date);
                    return [
                        'date' => $date,
                        'formatted_date' => $dateObj->locale('id')->isoFormat('dddd, D MMMM YYYY'),
                        'day_name' => $dateObj->locale('id')->dayName,
                        'is_today' => $dateObj->isToday(),
                    ];
                })
                ->sortByDesc('date')
                ->values();

            return $this->successResponse($dates, 'Available dates retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching available dates');
        }
    }

    /**
     * Get detail data for ajukan (penerima, bahan, porsi, menu) per tanggal
     */
    public function getAjukanDetail(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $date = $request->get('date');
            if (!$date) {
                return $this->errorResponse('Date is required', 422);
            }

            $sppg = Sppg::find($currentUser->sppg_id);
            if (!$sppg || !$sppg->mitra_id) {
                return $this->errorResponse('SPPG tidak memiliki mitra', 404);
            }

            // Get menu details for this date
            $menuDetails = DailyMenuDetail::where('sppg_id', $currentUser->sppg_id)
                ->whereDate('menu_date', $date)
                ->with([
                    'mainRecipe.ingredients',
                    'mainRecipe.bahanMasak',
                    'sideRecipe.ingredients',
                    'sideRecipe.bahanMasak',
                    'fruitRecipe.ingredients',
                    'fruitRecipe.bahanMasak',
                    'drinkRecipe.ingredients',
                    'drinkRecipe.bahanMasak',
                ])
                ->orderBy('recipient_category')
                ->get();

            // Get recipients and calculate total porsi
            $recipients = [];
            $totalPorsi = 0;
            $uniqueCategories = $menuDetails->pluck('recipient_category')->unique();

            foreach ($uniqueCategories as $category) {
                $requirement = MitraRecipientRequirement::where('mitra_id', $sppg->mitra_id)
                    ->where('recipient_category', $category)
                    ->first();

                $recipientCount = $requirement ? (int) $requirement->total_count : 0;
                
                if ($recipientCount > 0) {
                    $totalPorsi += $recipientCount;
                    
                    // Get menu for this category
                    $menuDetail = $menuDetails->firstWhere('recipient_category', $category);
                    
                    // Prepare menu data with ingredients per portion
                    $menus = [];
                    
                    // Main Recipe
                    if ($menuDetail && $menuDetail->mainRecipe) {
                        $bahanPokok = [];
                        $bahanMasak = [];
                        
                        foreach ($menuDetail->mainRecipe->ingredients as $ingredient) {
                            $bahanPokok[] = [
                                'name' => trim($ingredient->ingredient_name),
                                'quantity_per_portion' => (float) $ingredient->quantity_per_portion,
                                'unit' => trim($ingredient->unit),
                            ];
                        }
                        
                        foreach ($menuDetail->mainRecipe->bahanMasak as $bahan) {
                            $bahanMasak[] = [
                                'name' => trim($bahan->ingredient_name),
                                'quantity_per_portion' => (float) $bahan->quantity_per_portion,
                                'unit' => trim($bahan->unit),
                            ];
                        }
                        
                        $menus['main'] = [
                            'id' => $menuDetail->mainRecipe->id,
                            'name' => $menuDetail->mainRecipe->recipe_name,
                            'bahan_pokok' => $bahanPokok,
                            'bahan_masak' => $bahanMasak,
                        ];
                    } else {
                        $menus['main'] = null;
                    }
                    
                    // Side Recipe
                    if ($menuDetail && $menuDetail->sideRecipe) {
                        $bahanPokok = [];
                        $bahanMasak = [];
                        
                        foreach ($menuDetail->sideRecipe->ingredients as $ingredient) {
                            $bahanPokok[] = [
                                'name' => trim($ingredient->ingredient_name),
                                'quantity_per_portion' => (float) $ingredient->quantity_per_portion,
                                'unit' => trim($ingredient->unit),
                            ];
                        }
                        
                        foreach ($menuDetail->sideRecipe->bahanMasak as $bahan) {
                            $bahanMasak[] = [
                                'name' => trim($bahan->ingredient_name),
                                'quantity_per_portion' => (float) $bahan->quantity_per_portion,
                                'unit' => trim($bahan->unit),
                            ];
                        }
                        
                        $menus['side'] = [
                            'id' => $menuDetail->sideRecipe->id,
                            'name' => $menuDetail->sideRecipe->recipe_name,
                            'bahan_pokok' => $bahanPokok,
                            'bahan_masak' => $bahanMasak,
                        ];
                    } else {
                        $menus['side'] = null;
                    }
                    
                    // Fruit Recipe
                    if ($menuDetail && $menuDetail->fruitRecipe) {
                        $bahanPokok = [];
                        $bahanMasak = [];
                        
                        foreach ($menuDetail->fruitRecipe->ingredients as $ingredient) {
                            $bahanPokok[] = [
                                'name' => trim($ingredient->ingredient_name),
                                'quantity_per_portion' => (float) $ingredient->quantity_per_portion,
                                'unit' => trim($ingredient->unit),
                            ];
                        }
                        
                        foreach ($menuDetail->fruitRecipe->bahanMasak as $bahan) {
                            $bahanMasak[] = [
                                'name' => trim($bahan->ingredient_name),
                                'quantity_per_portion' => (float) $bahan->quantity_per_portion,
                                'unit' => trim($bahan->unit),
                            ];
                        }
                        
                        $menus['fruit'] = [
                            'id' => $menuDetail->fruitRecipe->id,
                            'name' => $menuDetail->fruitRecipe->recipe_name,
                            'bahan_pokok' => $bahanPokok,
                            'bahan_masak' => $bahanMasak,
                        ];
                    } else {
                        $menus['fruit'] = null;
                    }
                    
                    // Drink Recipe
                    if ($menuDetail && $menuDetail->drinkRecipe) {
                        $bahanPokok = [];
                        $bahanMasak = [];
                        
                        foreach ($menuDetail->drinkRecipe->ingredients as $ingredient) {
                            $bahanPokok[] = [
                                'name' => trim($ingredient->ingredient_name),
                                'quantity_per_portion' => (float) $ingredient->quantity_per_portion,
                                'unit' => trim($ingredient->unit),
                            ];
                        }
                        
                        foreach ($menuDetail->drinkRecipe->bahanMasak as $bahan) {
                            $bahanMasak[] = [
                                'name' => trim($bahan->ingredient_name),
                                'quantity_per_portion' => (float) $bahan->quantity_per_portion,
                                'unit' => trim($bahan->unit),
                            ];
                        }
                        
                        $menus['drink'] = [
                            'id' => $menuDetail->drinkRecipe->id,
                            'name' => $menuDetail->drinkRecipe->recipe_name,
                            'bahan_pokok' => $bahanPokok,
                            'bahan_masak' => $bahanMasak,
                        ];
                    } else {
                        $menus['drink'] = null;
                    }
                    
                    $recipients[] = [
                        'category' => $category,
                        'category_label' => DailyMenuDetail::CATEGORIES[$category] ?? $category,
                        'porsi' => $recipientCount,
                        'menus' => $menus,
                    ];
                }
            }

            // Collect all bahan pokok and bahan masak with quantities
            $bahanPokokMap = [];
            $bahanMasakMap = [];

            // Group menu details by category to get unique recipes per category
            $menuDetailsByCategory = $menuDetails->groupBy('recipient_category');

            foreach ($menuDetailsByCategory as $category => $categoryMenuDetails) {
                // Get recipient count for this category
                $requirement = MitraRecipientRequirement::where('mitra_id', $sppg->mitra_id)
                    ->where('recipient_category', $category)
                    ->first();
                $recipientCount = $requirement ? (int) $requirement->total_count : 0;

                // Get the first menu detail for this category (all should have same recipes)
                $menuDetail = $categoryMenuDetails->first();

                // Main Recipe
                if ($menuDetail && $menuDetail->mainRecipe) {
                    foreach ($menuDetail->mainRecipe->ingredients as $ingredient) {
                        $name = trim($ingredient->ingredient_name);
                        $unit = trim($ingredient->unit);
                        if (!empty($name)) {
                            $key = $name . '|' . $unit;
                            if (!isset($bahanPokokMap[$key])) {
                                $bahanPokokMap[$key] = [
                                    'name' => $name,
                                    'unit' => $unit,
                                    'total_quantity' => 0,
                                ];
                            }
                            $bahanPokokMap[$key]['total_quantity'] += $ingredient->quantity_per_portion * $recipientCount;
                        }
                    }
                    foreach ($menuDetail->mainRecipe->bahanMasak as $bahan) {
                        $name = trim($bahan->ingredient_name);
                        $unit = trim($bahan->unit);
                        if (!empty($name)) {
                            $key = $name . '|' . $unit;
                            if (!isset($bahanMasakMap[$key])) {
                                $bahanMasakMap[$key] = [
                                    'name' => $name,
                                    'unit' => $unit,
                                    'total_quantity' => 0,
                                ];
                            }
                            $bahanMasakMap[$key]['total_quantity'] += $bahan->quantity_per_portion * $recipientCount;
                        }
                    }
                }

                // Side Recipe
                if ($menuDetail && $menuDetail->sideRecipe) {
                    foreach ($menuDetail->sideRecipe->ingredients as $ingredient) {
                        $name = trim($ingredient->ingredient_name);
                        $unit = trim($ingredient->unit);
                        if (!empty($name)) {
                            $key = $name . '|' . $unit;
                            if (!isset($bahanPokokMap[$key])) {
                                $bahanPokokMap[$key] = [
                                    'name' => $name,
                                    'unit' => $unit,
                                    'total_quantity' => 0,
                                ];
                            }
                            $bahanPokokMap[$key]['total_quantity'] += $ingredient->quantity_per_portion * $recipientCount;
                        }
                    }
                    foreach ($menuDetail->sideRecipe->bahanMasak as $bahan) {
                        $name = trim($bahan->ingredient_name);
                        $unit = trim($bahan->unit);
                        if (!empty($name)) {
                            $key = $name . '|' . $unit;
                            if (!isset($bahanMasakMap[$key])) {
                                $bahanMasakMap[$key] = [
                                    'name' => $name,
                                    'unit' => $unit,
                                    'total_quantity' => 0,
                                ];
                            }
                            $bahanMasakMap[$key]['total_quantity'] += $bahan->quantity_per_portion * $recipientCount;
                        }
                    }
                }

                // Fruit Recipe
                if ($menuDetail && $menuDetail->fruitRecipe) {
                    foreach ($menuDetail->fruitRecipe->ingredients as $ingredient) {
                        $name = trim($ingredient->ingredient_name);
                        $unit = trim($ingredient->unit);
                        if (!empty($name)) {
                            $key = $name . '|' . $unit;
                            if (!isset($bahanPokokMap[$key])) {
                                $bahanPokokMap[$key] = [
                                    'name' => $name,
                                    'unit' => $unit,
                                    'total_quantity' => 0,
                                ];
                            }
                            $bahanPokokMap[$key]['total_quantity'] += $ingredient->quantity_per_portion * $recipientCount;
                        }
                    }
                    foreach ($menuDetail->fruitRecipe->bahanMasak as $bahan) {
                        $name = trim($bahan->ingredient_name);
                        $unit = trim($bahan->unit);
                        if (!empty($name)) {
                            $key = $name . '|' . $unit;
                            if (!isset($bahanMasakMap[$key])) {
                                $bahanMasakMap[$key] = [
                                    'name' => $name,
                                    'unit' => $unit,
                                    'total_quantity' => 0,
                                ];
                            }
                            $bahanMasakMap[$key]['total_quantity'] += $bahan->quantity_per_portion * $recipientCount;
                        }
                    }
                }

                // Drink Recipe
                if ($menuDetail && $menuDetail->drinkRecipe) {
                    foreach ($menuDetail->drinkRecipe->ingredients as $ingredient) {
                        $name = trim($ingredient->ingredient_name);
                        $unit = trim($ingredient->unit);
                        if (!empty($name)) {
                            $key = $name . '|' . $unit;
                            if (!isset($bahanPokokMap[$key])) {
                                $bahanPokokMap[$key] = [
                                    'name' => $name,
                                    'unit' => $unit,
                                    'total_quantity' => 0,
                                ];
                            }
                            $bahanPokokMap[$key]['total_quantity'] += $ingredient->quantity_per_portion * $recipientCount;
                        }
                    }
                    foreach ($menuDetail->drinkRecipe->bahanMasak as $bahan) {
                        $name = trim($bahan->ingredient_name);
                        $unit = trim($bahan->unit);
                        if (!empty($name)) {
                            $key = $name . '|' . $unit;
                            if (!isset($bahanMasakMap[$key])) {
                                $bahanMasakMap[$key] = [
                                    'name' => $name,
                                    'unit' => $unit,
                                    'total_quantity' => 0,
                                ];
                            }
                            $bahanMasakMap[$key]['total_quantity'] += $bahan->quantity_per_portion * $recipientCount;
                        }
                    }
                }
            }

            // Convert maps to arrays and sort
            $bahanPokok = array_values($bahanPokokMap);
            $bahanMasak = array_values($bahanMasakMap);
            
            usort($bahanPokok, function($a, $b) {
                return strcmp($a['name'], $b['name']);
            });
            usort($bahanMasak, function($a, $b) {
                return strcmp($a['name'], $b['name']);
            });

            return $this->successResponse([
                'date' => $date,
                'formatted_date' => \Carbon\Carbon::parse($date)->locale('id')->isoFormat('dddd, D MMMM YYYY'),
                'total_porsi' => $totalPorsi,
                'recipients' => $recipients,
                'bahan_pokok' => $bahanPokok,
                'bahan_masak' => $bahanMasak,
            ], 'Ajukan detail retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching ajukan detail');
        }
    }

    /**
     * Submit ajukan ke admin
     */
    public function submitAjukan(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if ($currentUser->role?->slug !== 'ahli-gizi') {
                return $this->errorResponse('Hanya Ahli Gizi yang dapat mengajukan', 403);
            }

            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $date = $request->get('date');
            if (!$date) {
                return $this->errorResponse('Date is required', 422);
            }

            // Check if already submitted for this date
            // Cek berdasarkan admin_status (untuk Admin SPPG)
            $existing = \App\Models\AjukanBahan::where('sppg_id', $currentUser->sppg_id)
                ->whereDate('menu_date', $date)
                ->whereIn('admin_status', ['pengajuan', 'pending', 'draft belanja', 'diproses'])
                ->first();

            if ($existing) {
                return $this->errorResponse('Permintaan untuk tanggal ini sudah pernah diajukan', 422);
            }

            // Get detail data
            $detailResponse = $this->getAjukanDetail($request);
            if ($detailResponse->getStatusCode() !== 200) {
                return $detailResponse;
            }

            $detailData = json_decode($detailResponse->getContent(), true);
            $data = $detailData['data'] ?? [];
            
            // Validate data structure
            if (empty($data) || !isset($data['total_porsi'])) {
                \Log::error('Invalid data structure from getAjukanDetail', [
                    'detailData' => $detailData,
                    'data' => $data
                ]);
                return $this->errorResponse('Data detail tidak valid', 500);
            }

            // Create ajukan bahan record
            // Status untuk Dapur: pending
            // Status untuk Admin SPPG: pengajuan
            $ajukanBahan = \App\Models\AjukanBahan::create([
                'sppg_id' => $currentUser->sppg_id,
                'menu_date' => $date,
                'total_porsi' => $data['total_porsi'] ?? 0,
                'recipients' => $data['recipients'] ?? [],
                'bahan_pokok' => $data['bahan_pokok'] ?? [],
                'bahan_masak' => $data['bahan_masak'] ?? [],
                'catatan' => $request->get('catatan'),
                'status' => 'pending', // Status untuk Dapur
                'admin_status' => 'pengajuan', // Status untuk Admin SPPG
                'created_by' => $currentUser->id,
            ]);

            return $this->successResponse([
                'date' => $date,
                'id' => $ajukanBahan->id,
                'message' => 'Permintaan bahan berhasil diajukan ke Admin',
            ], 'Ajukan berhasil dikirim ke Admin');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Submitting ajukan');
        }
    }
}
