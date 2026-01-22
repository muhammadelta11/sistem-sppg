<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use Illuminate\Http\Request;

class RawMaterialController extends Controller
{
    public function index()
    {
        $materials = RawMaterial::orderBy('name')->get();
        return response()->json($materials);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:raw_materials,code',
            'unit' => 'required|string|max:50',
            'description' => 'nullable|string',
            'min_stock' => 'nullable|numeric|min:0',
            'current_stock' => 'nullable|numeric|min:0',
        ]);

        $material = RawMaterial::create($validated);

        return response()->json([
            'message' => 'Bahan baku berhasil ditambahkan',
            'material' => $material
        ], 201);
    }

    public function show(RawMaterial $rawMaterial)
    {
        return response()->json($rawMaterial->load('stockMovements'));
    }

    public function update(Request $request, RawMaterial $rawMaterial)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:raw_materials,code,' . $rawMaterial->id,
            'unit' => 'required|string|max:50',
            'description' => 'nullable|string',
            'min_stock' => 'nullable|numeric|min:0',
            'current_stock' => 'nullable|numeric|min:0',
        ]);

        $rawMaterial->update($validated);

        return response()->json([
            'message' => 'Bahan baku berhasil diupdate',
            'material' => $rawMaterial->fresh()
        ]);
    }

    public function destroy(RawMaterial $rawMaterial)
    {
        $rawMaterial->delete();

        return response()->json([
            'message' => 'Bahan baku berhasil dihapus'
        ]);
    }
}
