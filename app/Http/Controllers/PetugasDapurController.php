<?php

namespace App\Http\Controllers;

use App\Models\DailyCookingRecord;
use App\Models\BreakLossRecord;
use App\Models\StockMovement;
use App\Models\RawMaterial;
use App\Models\Purchase;
use App\Models\DailyMenuDetail;
use App\Models\MitraRecipientRequirement;
use App\Models\Sppg;
use App\Models\AjukanBahan;
use App\Models\BahanMasukDapur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PetugasDapurController extends Controller
{
    /**
     * Get dashboard statistics for petugas dapur
     */
    public function statistics(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user->sppg_id) {
                return $this->errorResponse('User is not associated with an SPPG', 403);
            }

            $sppgId = $user->sppg_id;
            $period = $request->get('period', 'week'); // week, month
            $startDate = $this->getStartDate($period);
            $endDate = Carbon::now();

            $stats = [
                // Today's cooking records
                'today_cooking' => function() use ($sppgId) {
                    try {
                        $today = Carbon::today()->toDateString();
                        return [
                            'total_records' => DailyCookingRecord::where('sppg_id', $sppgId)
                                ->whereDate('cooking_date', $today)
                                ->count(),
                            'total_portions' => (int) (DailyCookingRecord::where('sppg_id', $sppgId)
                                ->whereDate('cooking_date', $today)
                                ->sum('actual_portions') ?? 0),
                            'planned_portions' => (int) (DailyCookingRecord::where('sppg_id', $sppgId)
                                ->whereDate('cooking_date', $today)
                                ->sum('planned_portions') ?? 0),
                        ];
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating today cooking: " . $e->getMessage());
                        return ['total_records' => 0, 'total_portions' => 0, 'planned_portions' => 0];
                    }
                },

                // Stock status
                'stock' => function() use ($sppgId) {
                    try {
                        $lowStockItems = RawMaterial::where('sppg_id', $sppgId)
                            ->whereNotNull('min_stock')
                            ->where('min_stock', '>', 0)
                            ->where(function($query) {
                                $query->whereColumn('current_stock', '<=', 'min_stock')
                                      ->orWhereNull('current_stock')
                                      ->orWhere('current_stock', '<=', 0);
                            })
                            ->select('id', 'name', 'code', 'current_stock', 'min_stock', 'unit')
                            ->get();

                        return [
                            'total_materials' => RawMaterial::where('sppg_id', $sppgId)->count(),
                            'low_stock' => $lowStockItems->count(),
                            'out_of_stock' => RawMaterial::where('sppg_id', $sppgId)
                                ->where(function($query) {
                                    $query->where('current_stock', '<=', 0)
                                          ->orWhereNull('current_stock');
                                })
                                ->count(),
                            'low_stock_items' => $lowStockItems->map(function ($item) {
                                return [
                                    'id' => $item->id,
                                    'name' => $item->name,
                                    'code' => $item->code,
                                    'current_stock' => (float) ($item->current_stock ?? 0),
                                    'min_stock' => (float) ($item->min_stock ?? 0),
                                    'unit' => $item->unit ?? '',
                                ];
                            }),
                        ];
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating stock status: " . $e->getMessage());
                        return [
                            'total_materials' => 0,
                            'low_stock' => 0,
                            'out_of_stock' => 0,
                            'low_stock_items' => [],
                        ];
                    }
                },

                // Recent stock movements
                'recent_movements' => function() use ($sppgId, $startDate, $endDate) {
                    try {
                        return StockMovement::where('sppg_id', $sppgId)
                            ->whereBetween('created_at', [$startDate, $endDate])
                            ->orderBy('created_at', 'desc')
                            ->limit(10)
                            ->with('rawMaterial:id,name,code,unit')
                            ->get()
                            ->map(function ($movement) {
                                return [
                                    'id' => $movement->id,
                                    'type' => $movement->type === 'in' ? 'in' : ($movement->type === 'out' ? 'out' : 'adjustment'),
                                    'quantity' => (float) ($movement->quantity ?? 0),
                                    'unit' => $movement->unit ?? ($movement->rawMaterial ? $movement->rawMaterial->unit : ''),
                                    'source' => $movement->source ?? 'unknown',
                                    'created_at' => $movement->created_at,
                                    'raw_material' => $movement->rawMaterial ? [
                                        'id' => $movement->rawMaterial->id,
                                        'name' => $movement->rawMaterial->name,
                                        'code' => $movement->rawMaterial->code,
                                        'unit' => $movement->rawMaterial->unit,
                                    ] : null,
                                ];
                            });
                    } catch (\Exception $e) {
                        \Log::warning("Error fetching recent movements: " . $e->getMessage());
                        return [];
                    }
                },

                // Break/Loss records
                'break_loss' => function() use ($sppgId, $startDate, $endDate) {
                    try {
                        $today = Carbon::today()->toDateString();
                        return [
                            'today' => BreakLossRecord::where('sppg_id', $sppgId)
                                ->whereDate('record_date', $today)
                                ->count(),
                            'this_week' => BreakLossRecord::where('sppg_id', $sppgId)
                                ->whereBetween('record_date', [$startDate->toDateString(), $endDate->toDateString()])
                                ->count(),
                            'total_value' => (float) (BreakLossRecord::where('sppg_id', $sppgId)
                                ->whereBetween('record_date', [$startDate->toDateString(), $endDate->toDateString()])
                                ->sum('estimated_value') ?? 0),
                        ];
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating break loss: " . $e->getMessage());
                        return ['today' => 0, 'this_week' => 0, 'total_value' => 0];
                    }
                },

                // Recent purchases (for receiving)
                'recent_purchases' => function() use ($sppgId, $startDate, $endDate) {
                    try {
                        return Purchase::where('sppg_id', $sppgId)
                            ->whereBetween('purchase_date', [$startDate->toDateString(), $endDate->toDateString()])
                            ->where('status', '!=', 'cancelled')
                            ->orderBy('purchase_date', 'desc')
                            ->limit(5)
                            ->with('supplier:id,name')
                            ->get()
                            ->map(function ($purchase) {
                                return [
                                    'id' => $purchase->id,
                                    'purchase_number' => $purchase->purchase_number ?? 'N/A',
                                    'purchase_date' => $purchase->purchase_date ? $purchase->purchase_date->format('Y-m-d') : null,
                                    'status' => $purchase->status ?? 'unknown',
                                    'total_amount' => (float) ($purchase->total_amount ?? 0),
                                    'supplier' => $purchase->supplier ? [
                                        'id' => $purchase->supplier->id,
                                        'name' => $purchase->supplier->name,
                                    ] : null,
                                ];
                            });
                    } catch (\Exception $e) {
                        \Log::warning("Error fetching recent purchases: " . $e->getMessage());
                        return [];
                    }
                },

                // Period info
                'period' => [
                    'type' => $period,
                    'start' => $startDate->format('Y-m-d'),
                    'end' => $endDate->format('Y-m-d'),
                ],
            ];

            // Execute closures
            foreach ($stats as $key => $value) {
                if (is_callable($value)) {
                    try {
                        $stats[$key] = $value();
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating stat {$key}: " . $e->getMessage());
                        $stats[$key] = is_array($value()) ? [] : 0;
                    }
                }
            }

            return $this->successResponse($stats, 'Dashboard statistics retrieved successfully');
        } catch (\Exception $e) {
            \Log::error('Error fetching petugas dapur dashboard: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id(),
            ]);
            return $this->handleException($e, 'Fetching dashboard statistics');
        }
    }

    /**
     * Get start date based on period
     */
    private function getStartDate(string $period): Carbon
    {
        return match($period) {
            'week' => Carbon::now()->startOfWeek(),
            'month' => Carbon::now()->startOfMonth(),
            default => Carbon::now()->startOfWeek(),
        };
    }

    /**
     * Get portions data by date from ajukan_bahan (Ahli Gizi submissions)
     */
    public function getPortionsByDate(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user->sppg_id) {
                return $this->errorResponse('User is not associated with an SPPG', 403);
            }

            $date = $request->get('date', Carbon::today()->toDateString());

            // Get ajukan_bahan data for the date (from Ahli Gizi submissions)
            $ajukanBahan = AjukanBahan::where('sppg_id', $user->sppg_id)
                ->whereDate('menu_date', $date)
                ->whereIn('status', ['pending', 'pengajuan', 'diproses'])
                ->first();

            if (!$ajukanBahan) {
                return $this->successResponse([
                    'date' => $date,
                    'formatted_date' => Carbon::parse($date)->locale('id')->isoFormat('dddd, D MMMM YYYY'),
                    'total_porsi' => 0,
                    'recipients' => [],
                ], 'No ajukan bahan data for this date');
            }

            // Get recipients data from ajukan_bahan
            $recipients = [];
            $totalPorsi = (int) ($ajukanBahan->total_porsi ?? 0);

            if ($ajukanBahan->recipients && is_array($ajukanBahan->recipients)) {
                foreach ($ajukanBahan->recipients as $recipient) {
                    if (isset($recipient['category']) && isset($recipient['porsi'])) {
                        $recipients[] = [
                            'category' => $recipient['category'],
                            'category_label' => $recipient['category_label'] ?? ($recipient['category'] ?? 'Unknown'),
                            'count' => (int) $recipient['porsi'],
                        ];
                    }
                }
            }

            return $this->successResponse([
                'date' => $date,
                'formatted_date' => Carbon::parse($date)->locale('id')->isoFormat('dddd, D MMMM YYYY'),
                'total_porsi' => $totalPorsi,
                'recipients' => $recipients,
            ], 'Portions data retrieved successfully');
        } catch (\Exception $e) {
            \Log::error('Error fetching portions by date: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id(),
            ]);
            return $this->handleException($e, 'Fetching portions by date');
        }
    }

    /**
     * Get menu detail for specific recipient category on a date
     */
    public function getRecipientMenuDetail(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user->sppg_id) {
                return $this->errorResponse('User is not associated with an SPPG', 403);
            }

            $sppg = Sppg::find($user->sppg_id);
            if (!$sppg || !$sppg->mitra_id) {
                return $this->errorResponse('No mitra associated with SPPG', 404);
            }

            $date = $request->get('date', Carbon::today()->toDateString());
            $category = $request->get('category');

            if (!$category) {
                return $this->errorResponse('Category is required', 422);
            }

            // Try to get data from ajukan_bahan first (from Ahli Gizi submission)
            $ajukanBahan = AjukanBahan::where('sppg_id', $user->sppg_id)
                ->whereDate('menu_date', $date)
                ->whereIn('status', ['pending', 'pengajuan', 'diproses'])
                ->first();

            // If data exists in ajukan_bahan, extract data for this category
            if ($ajukanBahan && $ajukanBahan->recipients && is_array($ajukanBahan->recipients)) {
                $recipientData = collect($ajukanBahan->recipients)->firstWhere('category', $category);
                
                if ($recipientData && isset($recipientData['menus'])) {
                    // Extract menu data from recipients
                    $menus = [
                        'main' => isset($recipientData['menus']['main']) ? [
                            'id' => $recipientData['menus']['main']['id'] ?? null,
                            'name' => $recipientData['menus']['main']['name'] ?? null,
                            'description' => $recipientData['menus']['main']['description'] ?? null,
                        ] : null,
                        'side' => isset($recipientData['menus']['side']) ? [
                            'id' => $recipientData['menus']['side']['id'] ?? null,
                            'name' => $recipientData['menus']['side']['name'] ?? null,
                            'description' => $recipientData['menus']['side']['description'] ?? null,
                        ] : null,
                        'fruit' => isset($recipientData['menus']['fruit']) ? [
                            'id' => $recipientData['menus']['fruit']['id'] ?? null,
                            'name' => $recipientData['menus']['fruit']['name'] ?? null,
                            'description' => $recipientData['menus']['fruit']['description'] ?? null,
                        ] : null,
                        'drink' => isset($recipientData['menus']['drink']) ? [
                            'id' => $recipientData['menus']['drink']['id'] ?? null,
                            'name' => $recipientData['menus']['drink']['name'] ?? null,
                            'description' => $recipientData['menus']['drink']['description'] ?? null,
                        ] : null,
                    ];

                    // Extract bahan pokok and bahan masak from menu data
                    $bahanPokok = [];
                    $bahanMasak = [];

                    // Main Recipe
                    if (isset($recipientData['menus']['main'])) {
                        $mainMenu = $recipientData['menus']['main'];
                        if (isset($mainMenu['bahan_pokok']) && is_array($mainMenu['bahan_pokok'])) {
                            foreach ($mainMenu['bahan_pokok'] as $bahan) {
                                $bahanPokok[] = [
                                    'name' => $bahan['name'] ?? 'N/A',
                                    'quantity_per_portion' => (float) ($bahan['quantity_per_portion'] ?? 0),
                                    'unit' => $bahan['unit'] ?? '',
                                    'notes' => $bahan['notes'] ?? null,
                                    'recipe_type' => 'Menu Utama',
                                    'recipe_name' => $mainMenu['name'] ?? '',
                                ];
                            }
                        }
                        if (isset($mainMenu['bahan_masak']) && is_array($mainMenu['bahan_masak'])) {
                            foreach ($mainMenu['bahan_masak'] as $bahan) {
                                $bahanMasak[] = [
                                    'name' => $bahan['name'] ?? 'N/A',
                                    'quantity_per_portion' => (float) ($bahan['quantity_per_portion'] ?? 0),
                                    'unit' => $bahan['unit'] ?? '',
                                    'notes' => $bahan['notes'] ?? null,
                                    'recipe_type' => 'Menu Utama',
                                    'recipe_name' => $mainMenu['name'] ?? '',
                                ];
                            }
                        }
                    }

                    // Side Recipe
                    if (isset($recipientData['menus']['side'])) {
                        $sideMenu = $recipientData['menus']['side'];
                        if (isset($sideMenu['bahan_pokok']) && is_array($sideMenu['bahan_pokok'])) {
                            foreach ($sideMenu['bahan_pokok'] as $bahan) {
                                $bahanPokok[] = [
                                    'name' => $bahan['name'] ?? 'N/A',
                                    'quantity_per_portion' => (float) ($bahan['quantity_per_portion'] ?? 0),
                                    'unit' => $bahan['unit'] ?? '',
                                    'notes' => $bahan['notes'] ?? null,
                                    'recipe_type' => 'Sayur/Pelengkap',
                                    'recipe_name' => $sideMenu['name'] ?? '',
                                ];
                            }
                        }
                        if (isset($sideMenu['bahan_masak']) && is_array($sideMenu['bahan_masak'])) {
                            foreach ($sideMenu['bahan_masak'] as $bahan) {
                                $bahanMasak[] = [
                                    'name' => $bahan['name'] ?? 'N/A',
                                    'quantity_per_portion' => (float) ($bahan['quantity_per_portion'] ?? 0),
                                    'unit' => $bahan['unit'] ?? '',
                                    'notes' => $bahan['notes'] ?? null,
                                    'recipe_type' => 'Sayur/Pelengkap',
                                    'recipe_name' => $sideMenu['name'] ?? '',
                                ];
                            }
                        }
                    }

                    // Fruit Recipe
                    if (isset($recipientData['menus']['fruit'])) {
                        $fruitMenu = $recipientData['menus']['fruit'];
                        if (isset($fruitMenu['bahan_pokok']) && is_array($fruitMenu['bahan_pokok'])) {
                            foreach ($fruitMenu['bahan_pokok'] as $bahan) {
                                $bahanPokok[] = [
                                    'name' => $bahan['name'] ?? 'N/A',
                                    'quantity_per_portion' => (float) ($bahan['quantity_per_portion'] ?? 0),
                                    'unit' => $bahan['unit'] ?? '',
                                    'notes' => $bahan['notes'] ?? null,
                                    'recipe_type' => 'Buah/Pelengkap',
                                    'recipe_name' => $fruitMenu['name'] ?? '',
                                ];
                            }
                        }
                        if (isset($fruitMenu['bahan_masak']) && is_array($fruitMenu['bahan_masak'])) {
                            foreach ($fruitMenu['bahan_masak'] as $bahan) {
                                $bahanMasak[] = [
                                    'name' => $bahan['name'] ?? 'N/A',
                                    'quantity_per_portion' => (float) ($bahan['quantity_per_portion'] ?? 0),
                                    'unit' => $bahan['unit'] ?? '',
                                    'notes' => $bahan['notes'] ?? null,
                                    'recipe_type' => 'Buah/Pelengkap',
                                    'recipe_name' => $fruitMenu['name'] ?? '',
                                ];
                            }
                        }
                    }

                    // Drink Recipe
                    if (isset($recipientData['menus']['drink'])) {
                        $drinkMenu = $recipientData['menus']['drink'];
                        if (isset($drinkMenu['bahan_pokok']) && is_array($drinkMenu['bahan_pokok'])) {
                            foreach ($drinkMenu['bahan_pokok'] as $bahan) {
                                $bahanPokok[] = [
                                    'name' => $bahan['name'] ?? 'N/A',
                                    'quantity_per_portion' => (float) ($bahan['quantity_per_portion'] ?? 0),
                                    'unit' => $bahan['unit'] ?? '',
                                    'notes' => $bahan['notes'] ?? null,
                                    'recipe_type' => 'Minuman',
                                    'recipe_name' => $drinkMenu['name'] ?? '',
                                ];
                            }
                        }
                        if (isset($drinkMenu['bahan_masak']) && is_array($drinkMenu['bahan_masak'])) {
                            foreach ($drinkMenu['bahan_masak'] as $bahan) {
                                $bahanMasak[] = [
                                    'name' => $bahan['name'] ?? 'N/A',
                                    'quantity_per_portion' => (float) ($bahan['quantity_per_portion'] ?? 0),
                                    'unit' => $bahan['unit'] ?? '',
                                    'notes' => $bahan['notes'] ?? null,
                                    'recipe_type' => 'Minuman',
                                    'recipe_name' => $drinkMenu['name'] ?? '',
                                ];
                            }
                        }
                    }

                    return $this->successResponse([
                        'date' => $date,
                        'formatted_date' => Carbon::parse($date)->locale('id')->isoFormat('dddd, D MMMM YYYY'),
                        'category' => $category,
                        'category_label' => $recipientData['category_label'] ?? DailyMenuDetail::CATEGORIES[$category] ?? $category,
                        'porsi' => (int) ($recipientData['porsi'] ?? 0),
                        'menus' => $menus,
                        'bahan_pokok' => $bahanPokok,
                        'bahan_masak' => $bahanMasak,
                        'notes' => $ajukanBahan->catatan ?? null,
                    ], 'Recipient menu detail retrieved successfully');
                }
            }

            // Fallback to DailyMenuDetail if ajukan_bahan data not found
            $menuDetail = DailyMenuDetail::where('sppg_id', $user->sppg_id)
                ->whereDate('menu_date', $date)
                ->where('recipient_category', $category)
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
                ->first();

            if (!$menuDetail) {
                return $this->errorResponse('Menu detail not found for this category and date', 404);
            }

            // Get recipient count
            $requirement = MitraRecipientRequirement::where('mitra_id', $sppg->mitra_id)
                ->where('recipient_category', $category)
                ->first();

            $recipientCount = $requirement ? (int) $requirement->total_count : 0;

            // Collect all ingredients (bahan pokok)
            $bahanPokok = [];
            $bahanMasak = [];

            // Main Recipe
            if ($menuDetail->mainRecipe) {
                $recipe = $menuDetail->mainRecipe;
                foreach ($recipe->ingredients as $ingredient) {
                    $bahanPokok[] = [
                        'name' => $ingredient->ingredient_name,
                        'quantity_per_portion' => (float) $ingredient->quantity_per_portion,
                        'unit' => $ingredient->unit,
                        'notes' => $ingredient->notes,
                        'recipe_type' => 'Menu Utama',
                        'recipe_name' => $recipe->recipe_name,
                    ];
                }
                foreach ($recipe->bahanMasak as $bahan) {
                    $bahanMasak[] = [
                        'name' => $bahan->ingredient_name,
                        'quantity_per_portion' => (float) $bahan->quantity_per_portion,
                        'unit' => $bahan->unit,
                        'notes' => $bahan->notes,
                        'recipe_type' => 'Menu Utama',
                        'recipe_name' => $recipe->recipe_name,
                    ];
                }
            }

            // Side Recipe
            if ($menuDetail->sideRecipe) {
                $recipe = $menuDetail->sideRecipe;
                foreach ($recipe->ingredients as $ingredient) {
                    $bahanPokok[] = [
                        'name' => $ingredient->ingredient_name,
                        'quantity_per_portion' => (float) $ingredient->quantity_per_portion,
                        'unit' => $ingredient->unit,
                        'notes' => $ingredient->notes,
                        'recipe_type' => 'Sayur/Pelengkap',
                        'recipe_name' => $recipe->recipe_name,
                    ];
                }
                foreach ($recipe->bahanMasak as $bahan) {
                    $bahanMasak[] = [
                        'name' => $bahan->ingredient_name,
                        'quantity_per_portion' => (float) $bahan->quantity_per_portion,
                        'unit' => $bahan->unit,
                        'notes' => $bahan->notes,
                        'recipe_type' => 'Sayur/Pelengkap',
                        'recipe_name' => $recipe->recipe_name,
                    ];
                }
            }

            // Fruit Recipe
            if ($menuDetail->fruitRecipe) {
                $recipe = $menuDetail->fruitRecipe;
                foreach ($recipe->ingredients as $ingredient) {
                    $bahanPokok[] = [
                        'name' => $ingredient->ingredient_name,
                        'quantity_per_portion' => (float) $ingredient->quantity_per_portion,
                        'unit' => $ingredient->unit,
                        'notes' => $ingredient->notes,
                        'recipe_type' => 'Buah/Pelengkap',
                        'recipe_name' => $recipe->recipe_name,
                    ];
                }
                foreach ($recipe->bahanMasak as $bahan) {
                    $bahanMasak[] = [
                        'name' => $bahan->ingredient_name,
                        'quantity_per_portion' => (float) $bahan->quantity_per_portion,
                        'unit' => $bahan->unit,
                        'notes' => $bahan->notes,
                        'recipe_type' => 'Buah/Pelengkap',
                        'recipe_name' => $recipe->recipe_name,
                    ];
                }
            }

            // Drink Recipe
            if ($menuDetail->drinkRecipe) {
                $recipe = $menuDetail->drinkRecipe;
                foreach ($recipe->ingredients as $ingredient) {
                    $bahanPokok[] = [
                        'name' => $ingredient->ingredient_name,
                        'quantity_per_portion' => (float) $ingredient->quantity_per_portion,
                        'unit' => $ingredient->unit,
                        'notes' => $ingredient->notes,
                        'recipe_type' => 'Minuman',
                        'recipe_name' => $recipe->recipe_name,
                    ];
                }
                foreach ($recipe->bahanMasak as $bahan) {
                    $bahanMasak[] = [
                        'name' => $bahan->ingredient_name,
                        'quantity_per_portion' => (float) $bahan->quantity_per_portion,
                        'unit' => $bahan->unit,
                        'notes' => $bahan->notes,
                        'recipe_type' => 'Minuman',
                        'recipe_name' => $recipe->recipe_name,
                    ];
                }
            }

            return $this->successResponse([
                'date' => $date,
                'formatted_date' => Carbon::parse($date)->locale('id')->isoFormat('dddd, D MMMM YYYY'),
                'category' => $category,
                'category_label' => DailyMenuDetail::CATEGORIES[$category] ?? $category,
                'porsi' => $recipientCount,
                'menus' => [
                    'main' => $menuDetail->mainRecipe ? [
                        'id' => $menuDetail->mainRecipe->id,
                        'name' => $menuDetail->mainRecipe->recipe_name,
                        'description' => $menuDetail->mainRecipe->description,
                    ] : null,
                    'side' => $menuDetail->sideRecipe ? [
                        'id' => $menuDetail->sideRecipe->id,
                        'name' => $menuDetail->sideRecipe->recipe_name,
                        'description' => $menuDetail->sideRecipe->description,
                    ] : null,
                    'fruit' => $menuDetail->fruitRecipe ? [
                        'id' => $menuDetail->fruitRecipe->id,
                        'name' => $menuDetail->fruitRecipe->recipe_name,
                        'description' => $menuDetail->fruitRecipe->description,
                    ] : null,
                    'drink' => $menuDetail->drinkRecipe ? [
                        'id' => $menuDetail->drinkRecipe->id,
                        'name' => $menuDetail->drinkRecipe->recipe_name,
                        'description' => $menuDetail->drinkRecipe->description,
                    ] : null,
                ],
                'bahan_pokok' => $bahanPokok,
                'bahan_masak' => $bahanMasak,
                'notes' => $menuDetail->notes,
            ], 'Recipient menu detail retrieved successfully');
        } catch (\Exception $e) {
            \Log::error('Error fetching recipient menu detail: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id(),
            ]);
            return $this->handleException($e, 'Fetching recipient menu detail');
        }
    }

    /**
     * Get bahan dapur (cooking ingredients) by date.
     * Data diambil dari BahanMasukDapur yang sudah diterima (dapur_status = diterima).
     */
    public function getBahanDapurByDate(Request $request)
    {
        try {
            $user = Auth::user();
            if (!$user->sppg_id) {
                return $this->errorResponse('User is not associated with an SPPG', 403);
            }
            $date = $request->get('date', Carbon::today()->toDateString());

            $items = BahanMasukDapur::where('sppg_id', $user->sppg_id)
                ->whereDate('menu_date', $date)
                ->where('dapur_status', 'diterima')
                ->get();

            $aggregated = [];
            foreach ($items as $item) {
                $list = $item->bahan_masak_selected ?? [];
                if (!is_array($list)) {
                    continue;
                }
                foreach ($list as $b) {
                    $name = $b['name'] ?? $b['nama'] ?? 'N/A';
                    $unit = $b['unit'] ?? $b['satuan'] ?? '';
                    $qty = (float) ($b['total_quantity'] ?? $b['quantity'] ?? 0);
                    $key = $name . '|' . $unit;
                    if (!isset($aggregated[$key])) {
                        $aggregated[$key] = ['name' => $name, 'unit' => $unit, 'total_quantity' => 0];
                    }
                    $aggregated[$key]['total_quantity'] += $qty;
                }
            }
            $bahan_dapur = array_values($aggregated);

            return $this->successResponse([
                'date' => $date,
                'formatted_date' => Carbon::parse($date)->locale('id')->isoFormat('dddd, D MMMM YYYY'),
                'bahan_dapur' => $bahan_dapur,
                'total' => count($bahan_dapur),
            ], 'Bahan dapur retrieved successfully');
        } catch (\Exception $e) {
            \Log::error('Error fetching bahan dapur by date: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id(),
            ]);
            return $this->handleException($e, 'Fetching bahan dapur by date');
        }
    }

    /**
     * Get bahan pokok (main ingredients) by date.
     * Data diambil dari BahanMasukDapur yang sudah diterima (dapur_status = diterima).
     */
    public function getBahanPokokByDate(Request $request)
    {
        try {
            $user = Auth::user();
            if (!$user->sppg_id) {
                return $this->errorResponse('User is not associated with an SPPG', 403);
            }
            $date = $request->get('date', Carbon::today()->toDateString());

            $items = BahanMasukDapur::where('sppg_id', $user->sppg_id)
                ->whereDate('menu_date', $date)
                ->where('dapur_status', 'diterima')
                ->get();

            $aggregated = [];
            foreach ($items as $item) {
                $list = $item->bahan_pokok_selected ?? [];
                if (!is_array($list)) {
                    continue;
                }
                foreach ($list as $b) {
                    $name = $b['name'] ?? $b['nama'] ?? 'N/A';
                    $unit = $b['unit'] ?? $b['satuan'] ?? '';
                    $qty = (float) ($b['total_quantity'] ?? $b['quantity'] ?? 0);
                    $key = $name . '|' . $unit;
                    if (!isset($aggregated[$key])) {
                        $aggregated[$key] = ['name' => $name, 'unit' => $unit, 'total_quantity' => 0];
                    }
                    $aggregated[$key]['total_quantity'] += $qty;
                }
            }
            $bahan_pokok = array_values($aggregated);

            return $this->successResponse([
                'date' => $date,
                'formatted_date' => Carbon::parse($date)->locale('id')->isoFormat('dddd, D MMMM YYYY'),
                'bahan_pokok' => $bahan_pokok,
                'total' => count($bahan_pokok),
            ], 'Bahan pokok retrieved successfully');
        } catch (\Exception $e) {
            \Log::error('Error fetching bahan pokok by date: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id(),
            ]);
            return $this->handleException($e, 'Fetching bahan pokok by date');
        }
    }
}
