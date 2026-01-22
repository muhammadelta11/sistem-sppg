<?php

namespace App\Http\Controllers;

use App\Services\StockService;
use App\Models\RawMaterial;
use App\Models\Purchase;
use App\Models\Menu;
use Illuminate\Http\Request;
use Carbon\Carbon;

class StockController extends Controller
{
    public function __construct(
        private StockService $stockService
    ) {}

    public function index()
    {
        try {
            $materials = RawMaterial::with('stockMovements')
                ->orderBy('name')
                ->get();

            return $this->successResponse($materials, 'Stocks retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching stocks');
        }
    }

    public function show(RawMaterial $rawMaterial, Request $request)
    {
        try {
            $startDate = $request->date_from ? Carbon::parse($request->date_from) : Carbon::now()->startOfMonth();
            $endDate = $request->date_to ? Carbon::parse($request->date_to) : Carbon::now()->endOfMonth();

            // Load basic relationships one by one with error handling
            try {
                $rawMaterial->load(['stockMovements' => function($q) {
                    $q->orderBy('created_at', 'desc')->limit(20);
                }]);
            } catch (\Exception $e) {
                \Log::warning('Failed to load stockMovements: ' . $e->getMessage());
            }

            try {
                $rawMaterial->load(['purchaseItems' => function($q) {
                    $q->orderBy('created_at', 'desc')->limit(10);
                }]);
                
                // Load purchase relationship separately if purchaseItems exist
                if ($rawMaterial->purchaseItems && $rawMaterial->purchaseItems->count() > 0) {
                    $purchaseIds = $rawMaterial->purchaseItems->pluck('purchase_id')->filter()->unique();
                    if ($purchaseIds->isNotEmpty()) {
                        $purchases = Purchase::whereIn('id', $purchaseIds)
                            ->select('id', 'purchase_number', 'purchase_date')
                            ->get()
                            ->keyBy('id');
                        
                        $rawMaterial->purchaseItems->each(function($item) use ($purchases) {
                            if ($item->purchase_id && isset($purchases[$item->purchase_id])) {
                                $item->setRelation('purchase', $purchases[$item->purchase_id]);
                            }
                        });
                    }
                }
            } catch (\Exception $e) {
                \Log::warning('Failed to load purchaseItems: ' . $e->getMessage());
            }

            try {
                $rawMaterial->load(['menuItems' => function($q) {
                    $q->limit(10);
                }]);
                
                // Load menu relationship separately if menuItems exist
                if ($rawMaterial->menuItems && $rawMaterial->menuItems->count() > 0) {
                    $menuIds = $rawMaterial->menuItems->pluck('menu_id')->filter()->unique();
                    if ($menuIds->isNotEmpty()) {
                        $menus = Menu::whereIn('id', $menuIds)
                            ->select('id', 'name')
                            ->get()
                            ->keyBy('id');
                        
                        $rawMaterial->menuItems->each(function($item) use ($menus) {
                            if ($item->menu_id && isset($menus[$item->menu_id])) {
                                $item->setRelation('menu', $menus[$item->menu_id]);
                            }
                        });
                    }
                }
            } catch (\Exception $e) {
                \Log::warning('Failed to load menuItems: ' . $e->getMessage());
            }

            try {
                $rawMaterial->load(['foundationStocks' => function($q) {
                    $q->orderBy('purchase_date', 'desc')->limit(10);
                }]);
            } catch (\Exception $e) {
                \Log::warning('Failed to load foundationStocks: ' . $e->getMessage());
            }

            try {
                $rawMaterial->load(['breakLossRecords' => function($q) {
                    $q->orderBy('date', 'desc')->limit(10);
                }]);
            } catch (\Exception $e) {
                \Log::warning('Failed to load breakLossRecords: ' . $e->getMessage());
            }

            // Calculate stock info and foundation stock
            $stockInfo = null;
            $foundationStock = null;

            try {
                $stockInfo = $this->stockService->calculateRemainingStock($rawMaterial->id, $startDate, $endDate);
            } catch (\Exception $e) {
                \Log::warning('Failed to calculate remaining stock: ' . $e->getMessage());
            }

            try {
                $foundationStock = $this->stockService->calculateFoundationStock($rawMaterial->id);
            } catch (\Exception $e) {
                \Log::warning('Failed to calculate foundation stock: ' . $e->getMessage());
                $foundationStock = [
                    'total_quantity' => 0,
                    'total_value' => 0,
                    'count' => 0,
                ];
            }

            return $this->successResponse([
                'raw_material' => $rawMaterial,
                'stock_info' => $stockInfo,
                'foundation_stock' => $foundationStock,
            ], 'Stock detail retrieved successfully');
        } catch (\Exception $e) {
            \Log::error('StockController::show error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'raw_material_id' => $rawMaterial->id ?? null,
            ]);
            return $this->handleException($e, 'Fetching stock detail');
        }
    }

    public function addFoundationStock(Request $request)
    {
        $validated = $request->validate([
            'raw_material_id' => 'required|exists:raw_materials,id',
            'quantity' => 'required|numeric|min:0.01',
            'unit' => 'required|string',
            'unit_price' => 'nullable|numeric|min:0',
        ]);

        $foundationStock = $this->stockService->addFoundationStock(
            $validated['raw_material_id'],
            $validated['quantity'],
            $validated['unit'],
            $validated['unit_price'] ?? null
        );

        return response()->json([
            'message' => 'Foundation stock added successfully',
            'foundation_stock' => $foundationStock,
        ], 201);
    }
}
