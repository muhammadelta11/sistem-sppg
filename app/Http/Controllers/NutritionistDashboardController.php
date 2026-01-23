<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\MenuNutritionAnalysis;
use App\Models\NutritionStandard;
use App\Models\BeneficiaryCategory;
use App\Models\Beneficiary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NutritionistDashboardController extends Controller
{
    /**
     * Get comprehensive statistics for Nutritionist Dashboard
     */
    public function statistics()
    {
        try {
            $user = Auth::user();
            
            if (!$user->sppg_id) {
                return $this->errorResponse('User is not associated with an SPPG', 403);
            }

            $sppgId = $user->sppg_id;

            // Statistics
            $stats = [
                // Nutrition Standards
                'active_standards' => function() use ($sppgId) {
                    try {
                        // Nutrition standards are global, but we count active ones
                        return NutritionStandard::whereHas('category', function($q) {
                            $q->where('is_active', true);
                        })->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting active standards: " . $e->getMessage());
                        return 0;
                    }
                },
                'total_standards' => function() {
                    try {
                        return NutritionStandard::count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting total standards: " . $e->getMessage());
                        return 0;
                    }
                },

                // Menu Validation Statistics
                'validated_menus' => function() use ($sppgId) {
                    try {
                        return MenuNutritionAnalysis::whereHas('menuItem', function($q) use ($sppgId) {
                            $q->where('sppg_id', $sppgId);
                        })
                        ->whereNotNull('validated_by')
                        ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting validated menus: " . $e->getMessage());
                        return 0;
                    }
                },
                'pending_menus' => function() use ($sppgId) {
                    try {
                        return MenuNutritionAnalysis::whereHas('menuItem', function($q) use ($sppgId) {
                            $q->where('sppg_id', $sppgId);
                        })
                        ->whereNull('validated_by')
                        ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting pending menus: " . $e->getMessage());
                        return 0;
                    }
                },
                'pending_menus_urgent' => function() use ($sppgId) {
                    try {
                        // Urgent: menu items for today or tomorrow that are not validated
                        $today = now()->toDateString();
                        $tomorrow = now()->addDay()->toDateString();
                        
                        return MenuNutritionAnalysis::whereHas('menuItem', function($q) use ($sppgId, $today, $tomorrow) {
                            $q->where('sppg_id', $sppgId)
                              ->whereIn('date', [$today, $tomorrow]);
                        })
                        ->whereNull('validated_by')
                        ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting urgent pending menus: " . $e->getMessage());
                        return 0;
                    }
                },

                // Menu Statistics
                'total_menus' => function() use ($sppgId) {
                    try {
                        return Menu::where('sppg_id', $sppgId)->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting total menus: " . $e->getMessage());
                        return 0;
                    }
                },
                'active_menus' => function() use ($sppgId) {
                    try {
                        return Menu::where('sppg_id', $sppgId)
                            ->where('status', 'active')
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting active menus: " . $e->getMessage());
                        return 0;
                    }
                },
                'menu_items_this_week' => function() use ($sppgId) {
                    try {
                        return MenuItem::where('sppg_id', $sppgId)
                            ->whereBetween('date', [now()->startOfWeek()->toDateString(), now()->endOfWeek()->toDateString()])
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting menu items this week: " . $e->getMessage());
                        return 0;
                    }
                },
                'menu_items_this_month' => function() use ($sppgId) {
                    try {
                        return MenuItem::where('sppg_id', $sppgId)
                            ->whereMonth('date', now()->month)
                            ->whereYear('date', now()->year)
                            ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting menu items this month: " . $e->getMessage());
                        return 0;
                    }
                },

                // Analysis Statistics
                'analyses_today' => function() use ($sppgId) {
                    try {
                        return MenuNutritionAnalysis::whereHas('menuItem', function($q) use ($sppgId) {
                            $q->where('sppg_id', $sppgId);
                        })
                        ->whereDate('created_at', today())
                        ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting analyses today: " . $e->getMessage());
                        return 0;
                    }
                },
                'analyses_this_week' => function() use ($sppgId) {
                    try {
                        return MenuNutritionAnalysis::whereHas('menuItem', function($q) use ($sppgId) {
                            $q->where('sppg_id', $sppgId);
                        })
                        ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                        ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting analyses this week: " . $e->getMessage());
                        return 0;
                    }
                },
                'analyses_this_month' => function() use ($sppgId) {
                    try {
                        return MenuNutritionAnalysis::whereHas('menuItem', function($q) use ($sppgId) {
                            $q->where('sppg_id', $sppgId);
                        })
                        ->whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
                        ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting analyses this month: " . $e->getMessage());
                        return 0;
                    }
                },
                'non_compliant_menus' => function() use ($sppgId) {
                    try {
                        return MenuNutritionAnalysis::whereHas('menuItem', function($q) use ($sppgId) {
                            $q->where('sppg_id', $sppgId);
                        })
                        ->where('compliance_status', 'non_compliant')
                        ->whereNull('validated_by')
                        ->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting non-compliant menus: " . $e->getMessage());
                        return 0;
                    }
                },

                // Beneficiary Statistics
                'total_beneficiaries' => function() use ($sppgId) {
                    try {
                        $institutionIds = \App\Models\Institution::where('sppg_id', $sppgId)->pluck('id')->toArray();
                        if (empty($institutionIds)) return 0;
                        return Beneficiary::whereIn('institution_id', $institutionIds)->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting beneficiaries: " . $e->getMessage());
                        return 0;
                    }
                },
                'total_beneficiary_categories' => function() {
                    try {
                        return BeneficiaryCategory::where('is_active', true)->count();
                    } catch (\Exception $e) {
                        \Log::warning("Error counting beneficiary categories: " . $e->getMessage());
                        return 0;
                    }
                },
            ];

            // Execute closures
            foreach ($stats as $key => $value) {
                if (is_callable($value)) {
                    try {
                        $stats[$key] = $value();
                    } catch (\Exception $e) {
                        \Log::warning("Error calculating stat {$key}: " . $e->getMessage());
                        $stats[$key] = 0;
                    }
                }
            }

            return $this->successResponse($stats, 'Statistics retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching dashboard statistics');
        }
    }

    /**
     * Get pending validations
     */
    public function pendingValidations(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user->sppg_id) {
                return $this->errorResponse('User is not associated with an SPPG', 403);
            }

            $sppgId = $user->sppg_id;
            $limit = $request->get('limit', 10);
            $urgent = $request->get('urgent', false);

            $query = MenuNutritionAnalysis::with([
                'menuItem.menu',
                'category',
                'validator'
            ])
            ->whereHas('menuItem', function($q) use ($sppgId) {
                $q->where('sppg_id', $sppgId);
            })
            ->whereNull('validated_by');

            // If urgent, only show menu items for today or tomorrow
            if ($urgent) {
                $today = now()->toDateString();
                $tomorrow = now()->addDay()->toDateString();
                $query->whereHas('menuItem', function($q) use ($today, $tomorrow) {
                    $q->whereIn('date', [$today, $tomorrow]);
                });
            }

            $validations = $query->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get()
                ->map(function ($analysis) {
                    return [
                        'id' => $analysis->id,
                        'menu_item_id' => $analysis->menu_item_id,
                        'menu_item' => [
                            'id' => $analysis->menuItem->id ?? null,
                            'name' => $analysis->menuItem->dish_name ?? 'N/A',
                            'date' => $analysis->menuItem->date ?? null,
                            'meal_type' => $analysis->menuItem->meal_type ?? null,
                            'menu' => [
                                'id' => $analysis->menuItem->menu->id ?? null,
                                'name' => $analysis->menuItem->menu->name ?? 'N/A',
                            ],
                        ],
                        'beneficiary_category' => [
                            'id' => $analysis->category->id ?? null,
                            'name' => $analysis->category->name ?? 'Semua',
                        ],
                        'nutrition' => [
                            'total_calories' => $analysis->total_calories ?? 0,
                            'total_protein' => $analysis->total_protein ?? 0,
                            'total_carbs' => $analysis->total_carbs ?? 0,
                            'total_fat' => $analysis->total_fat ?? 0,
                            'total_fiber' => $analysis->total_fiber ?? 0,
                            'total_sodium' => $analysis->total_sodium ?? 0,
                            'total_sugar' => $analysis->total_sugar ?? 0,
                        ],
                        'compliance_status' => $analysis->compliance_status ?? 'unknown',
                        'compliance_details' => $analysis->compliance_details ?? [],
                        'contraindications' => $analysis->contraindications ?? [],
                        'created_at' => $analysis->created_at,
                    ];
                });

            return $this->successResponse($validations, 'Pending validations retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching pending validations');
        }
    }

    /**
     * Get recent activities
     */
    public function recentActivities(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user->sppg_id) {
                return $this->errorResponse('User is not associated with an SPPG', 403);
            }

            $sppgId = $user->sppg_id;
            $limit = $request->get('limit', 10);

            $activities = [];

            // Recent Validations
            $validations = MenuNutritionAnalysis::whereHas('menuItem', function($q) use ($sppgId) {
                $q->where('sppg_id', $sppgId);
            })
            ->whereNotNull('validated_by')
            ->orderBy('validated_at', 'desc')
            ->limit($limit)
            ->with(['menuItem.menu', 'category', 'validator'])
            ->get()
            ->map(function ($analysis) {
                return [
                    'id' => 'validation-' . $analysis->id,
                    'type' => 'validation',
                    'title' => 'Menu divalidasi: ' . ($analysis->menuItem->dish_name ?? 'N/A'),
                    'description' => 'Kategori: ' . ($analysis->category->name ?? 'Semua') . ' - ' . ($analysis->menuItem->menu->name ?? 'N/A'),
                    'time' => $analysis->validated_at,
                    'icon' => 'check',
                    'icon_bg' => 'bg-green-100',
                    'icon_color' => 'text-green-600',
                    'link' => '/nutrition/analyses/' . $analysis->id,
                ];
            });

            // Recent Analyses
            $analyses = MenuNutritionAnalysis::whereHas('menuItem', function($q) use ($sppgId) {
                $q->where('sppg_id', $sppgId);
            })
            ->whereNull('validated_by')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->with(['menuItem.menu', 'category'])
            ->get()
            ->map(function ($analysis) {
                $status = $analysis->compliance_status === 'non_compliant' ? '⚠️ ' : '';
                return [
                    'id' => 'analysis-' . $analysis->id,
                    'type' => 'analysis',
                    'title' => $status . 'Analisis baru: ' . ($analysis->menuItem->dish_name ?? 'N/A'),
                    'description' => 'Kategori: ' . ($analysis->category->name ?? 'Semua') . ' - Status: ' . ucfirst($analysis->compliance_status ?? 'unknown'),
                    'time' => $analysis->created_at,
                    'icon' => 'chart',
                    'icon_bg' => $analysis->compliance_status === 'non_compliant' ? 'bg-red-100' : 'bg-blue-100',
                    'icon_color' => $analysis->compliance_status === 'non_compliant' ? 'text-red-600' : 'text-blue-600',
                    'link' => '/nutrition/analyses/' . $analysis->id,
                ];
            });

            // Recent Menu Items Created
            $menuItems = MenuItem::where('sppg_id', $sppgId)
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->with('menu')
                ->get()
                ->map(function ($item) {
                    return [
                        'id' => 'menu-item-' . $item->id,
                        'type' => 'menu_item',
                        'title' => 'Menu baru: ' . ($item->dish_name ?? 'N/A'),
                        'description' => 'Tanggal: ' . ($item->date ? $item->date->format('d M Y') : 'N/A') . ' - ' . ($item->menu->name ?? 'N/A'),
                        'time' => $item->created_at,
                        'icon' => 'menu',
                        'icon_bg' => 'bg-purple-100',
                        'icon_color' => 'text-purple-600',
                        'link' => '/menus/' . $item->menu_id . '/items/' . $item->id,
                    ];
                });

            // Combine and sort by time
            $allActivities = collect()
                ->merge($validations)
                ->merge($analyses)
                ->merge($menuItems)
                ->sortByDesc('time')
                ->take($limit)
                ->values();

            return $this->successResponse($allActivities, 'Recent activities retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching recent activities');
        }
    }

    /**
     * Get alerts and warnings
     */
    public function alerts()
    {
        try {
            $user = Auth::user();
            
            if (!$user->sppg_id) {
                return $this->errorResponse('User is not associated with an SPPG', 403);
            }

            $sppgId = $user->sppg_id;
            $alerts = [];

            // Urgent Pending Validations (for today or tomorrow)
            $today = now()->toDateString();
            $tomorrow = now()->addDay()->toDateString();
            
            $urgentValidations = MenuNutritionAnalysis::whereHas('menuItem', function($q) use ($sppgId, $today, $tomorrow) {
                $q->where('sppg_id', $sppgId)
                  ->whereIn('date', [$today, $tomorrow]);
            })
            ->whereNull('validated_by')
            ->count();

            if ($urgentValidations > 0) {
                $alerts[] = [
                    'id' => 'urgent-validations',
                    'type' => 'validation',
                    'title' => $urgentValidations . ' Menu Perlu Validasi Segera',
                    'message' => 'Menu untuk hari ini atau besok belum divalidasi',
                    'severity' => 'critical',
                    'count' => $urgentValidations,
                    'link' => '/nutritionist-dashboard?tab=validations&urgent=true',
                ];
            }

            // Non-Compliant Menus
            $nonCompliant = MenuNutritionAnalysis::whereHas('menuItem', function($q) use ($sppgId) {
                $q->where('sppg_id', $sppgId);
            })
            ->where('compliance_status', 'non_compliant')
            ->whereNull('validated_by')
            ->count();

            if ($nonCompliant > 0) {
                $alerts[] = [
                    'id' => 'non-compliant-menus',
                    'type' => 'compliance',
                    'title' => $nonCompliant . ' Menu Tidak Sesuai Standar',
                    'message' => 'Menu tidak memenuhi standar gizi yang ditetapkan',
                    'severity' => 'high',
                    'count' => $nonCompliant,
                    'link' => '/nutrition/analyses?status=non_compliant',
                ];
            }

            // Many Pending Validations
            $pendingValidations = MenuNutritionAnalysis::whereHas('menuItem', function($q) use ($sppgId) {
                $q->where('sppg_id', $sppgId);
            })
            ->whereNull('validated_by')
            ->count();

            if ($pendingValidations > 10) {
                $alerts[] = [
                    'id' => 'many-pending-validations',
                    'type' => 'validation',
                    'title' => $pendingValidations . ' Menu Menunggu Validasi',
                    'message' => 'Banyak menu yang perlu divalidasi',
                    'severity' => 'medium',
                    'count' => $pendingValidations,
                    'link' => '/nutritionist-dashboard?tab=validations',
                ];
            }

            // Missing Nutrition Standards
            $categoriesWithoutStandards = BeneficiaryCategory::where('is_active', true)
                ->whereDoesntHave('nutritionStandards')
                ->count();

            if ($categoriesWithoutStandards > 0) {
                $alerts[] = [
                    'id' => 'missing-standards',
                    'type' => 'standard',
                    'title' => $categoriesWithoutStandards . ' Kategori Tanpa Standar Gizi',
                    'message' => 'Beberapa kategori penerima manfaat belum memiliki standar gizi',
                    'severity' => 'medium',
                    'count' => $categoriesWithoutStandards,
                    'link' => '/nutrition/standards',
                ];
            }

            return $this->successResponse($alerts, 'Alerts retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching alerts');
        }
    }
}
