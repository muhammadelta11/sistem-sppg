<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        try {
            $menus = Menu::with('items')
                ->when($request->status, fn($q) => $q->where('status', $request->status))
                ->orderBy('start_date', 'desc')
                ->get();

            return $this->successResponse($menus, 'Menus retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching menus');
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'type' => 'required|in:daily,weekly,monthly',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'status' => 'required|in:draft,active,completed',
                'notes' => 'nullable|string',
            ]);

            $menu = Menu::create([
                ...$validated,
                'created_by' => auth()->id() ?? 1,
            ]);

            return $this->successResponse($menu->load('items'), 'Menu berhasil dibuat', 201);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Creating menu');
        }
    }

    public function show(Menu $menu)
    {
        try {
            $menu->load(['items.rawMaterials', 'items.nutritionAnalyses']);
            return $this->successResponse($menu, 'Menu retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching menu');
        }
    }

    public function update(Request $request, Menu $menu)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'type' => 'required|in:daily,weekly,monthly',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'status' => 'required|in:draft,active,completed',
                'notes' => 'nullable|string',
            ]);

            $menu->update($validated);

            return $this->successResponse($menu->fresh()->load('items'), 'Menu berhasil diupdate');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Updating menu');
        }
    }

    public function destroy(Menu $menu)
    {
        try {
            $menu->delete();

            return $this->successResponse(null, 'Menu berhasil dihapus');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Deleting menu');
        }
    }
}
