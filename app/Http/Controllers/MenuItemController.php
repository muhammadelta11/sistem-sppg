<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = MenuItem::with(['menu', 'rawMaterials']);

            if ($request->has('menu_id')) {
                $query->where('menu_id', $request->menu_id);
            }

            $items = $query->orderBy('date', 'desc')->get();
            return $this->successResponse($items, 'Menu items retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching menu items');
        }
    }

    public function show(MenuItem $menuItem, Request $request)
    {
        try {
            $menuItem->load(['menu', 'rawMaterials', 'cookingRecords', 'nutritionAnalyses.beneficiaryCategory']);
            
            // Filter analyses by beneficiary_category_id if provided
            if ($request->has('beneficiary_category_id')) {
                $menuItem->setRelation('nutritionAnalyses', 
                    $menuItem->nutritionAnalyses->where('beneficiary_category_id', $request->beneficiary_category_id)
                );
            }
            
            return $this->successResponse($menuItem, 'Menu item retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching menu item');
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'portions' => 'required|integer|min:1',
            'raw_materials' => 'nullable|array',
            'raw_materials.*.raw_material_id' => 'required|exists:raw_materials,id',
            'raw_materials.*.quantity_per_portion' => 'required|numeric|min:0',
        ]);

        $menuItem = MenuItem::create([
            'menu_id' => $validated['menu_id'],
            'dish_name' => $validated['name'],
            'date' => $validated['date'],
            'portions' => $validated['portions'],
        ]);

        // Attach raw materials
        if (!empty($validated['raw_materials'])) {
            $pivotData = [];
            foreach ($validated['raw_materials'] as $rm) {
                $pivotData[$rm['raw_material_id']] = [
                    'quantity_per_portion' => $rm['quantity_per_portion']
                ];
            }
            $menuItem->rawMaterials()->sync($pivotData);
        }

        return response()->json([
            'message' => 'Menu item berhasil dibuat',
            'menu_item' => $menuItem->load(['menu', 'rawMaterials'])
        ], 201);
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'date' => 'sometimes|date',
            'portions' => 'sometimes|integer|min:1',
            'raw_materials' => 'nullable|array',
            'raw_materials.*.raw_material_id' => 'required|exists:raw_materials,id',
            'raw_materials.*.quantity_per_portion' => 'required|numeric|min:0',
        ]);

        $updateData = [];
        if (isset($validated['name'])) {
            $updateData['dish_name'] = $validated['name'];
        }
        if (isset($validated['date'])) {
            $updateData['date'] = $validated['date'];
        }
        if (isset($validated['portions'])) {
            $updateData['portions'] = $validated['portions'];
        }

        if (!empty($updateData)) {
            $menuItem->update($updateData);
        }

        // Update raw materials
        if (isset($validated['raw_materials'])) {
            $pivotData = [];
            foreach ($validated['raw_materials'] as $rm) {
                $pivotData[$rm['raw_material_id']] = [
                    'quantity_per_portion' => $rm['quantity_per_portion']
                ];
            }
            $menuItem->rawMaterials()->sync($pivotData);
        }

        return response()->json([
            'message' => 'Menu item berhasil diupdate',
            'menu_item' => $menuItem->fresh()->load(['menu', 'rawMaterials'])
        ]);
    }

    public function destroy(MenuItem $menuItem)
    {
        $menuItem->delete();

        return response()->json([
            'message' => 'Menu item berhasil dihapus'
        ]);
    }
}
