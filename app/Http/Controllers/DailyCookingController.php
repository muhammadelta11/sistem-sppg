<?php

namespace App\Http\Controllers;

use App\Models\DailyCookingRecord;
use App\Models\MenuItem;
use App\Services\StockService;
use Illuminate\Http\Request;

class DailyCookingController extends Controller
{
    public function __construct(
        private StockService $stockService
    ) {}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cooking_date' => 'required|date',
            'menu_item_id' => 'required|exists:menu_items,id',
            'planned_portions' => 'required|integer|min:1',
            'actual_portions' => 'required|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $menuItem = MenuItem::findOrFail($validated['menu_item_id']);
        $remainingPortions = max(0, $validated['actual_portions'] - $validated['planned_portions']);

        // Create cooking record
        $record = DailyCookingRecord::create([
            'cooking_date' => $validated['cooking_date'],
            'menu_item_id' => $validated['menu_item_id'],
            'planned_portions' => $validated['planned_portions'],
            'actual_portions' => $validated['actual_portions'],
            'remaining_portions' => $remainingPortions,
            'notes' => $validated['notes'] ?? null,
            'created_by' => auth()->id(),
        ]);

        // Update stock (reduce based on actual portions)
        $this->stockService->updateStockFromUsage($menuItem, $validated['actual_portions']);

        return response()->json([
            'message' => 'Cooking record created successfully',
            'record' => $record->load('menuItem'),
        ], 201);
    }

    public function index(Request $request)
    {
        $records = DailyCookingRecord::with('menuItem.menu')
            ->when($request->date_from, fn($q) => $q->where('cooking_date', '>=', $request->date_from))
            ->when($request->date_to, fn($q) => $q->where('cooking_date', '<=', $request->date_to))
            ->orderBy('cooking_date', 'desc')
            ->paginate(20);

        return response()->json($records);
    }

    public function update(Request $request, DailyCookingRecord $dailyCookingRecord)
    {
        $validated = $request->validate([
            'cooking_date' => 'required|date',
            'menu_item_id' => 'required|exists:menu_items,id',
            'planned_portions' => 'required|integer|min:1',
            'actual_portions' => 'required|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $menuItem = MenuItem::findOrFail($validated['menu_item_id']);
        $remainingPortions = max(0, $validated['actual_portions'] - $validated['planned_portions']);

        $dailyCookingRecord->update([
            'cooking_date' => $validated['cooking_date'],
            'menu_item_id' => $validated['menu_item_id'],
            'planned_portions' => $validated['planned_portions'],
            'actual_portions' => $validated['actual_portions'],
            'remaining_portions' => $remainingPortions,
            'notes' => $validated['notes'] ?? null,
        ]);

        // Recalculate stock
        $this->stockService->updateStockFromUsage($menuItem, $validated['actual_portions']);

        return response()->json([
            'message' => 'Cooking record berhasil diupdate',
            'record' => $dailyCookingRecord->fresh()->load('menuItem')
        ]);
    }

    public function destroy(DailyCookingRecord $dailyCookingRecord)
    {
        $dailyCookingRecord->delete();

        return response()->json([
            'message' => 'Cooking record berhasil dihapus'
        ]);
    }
}
