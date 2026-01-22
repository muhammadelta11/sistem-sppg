<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use Illuminate\Http\Request;

class InstitutionController extends Controller
{
    public function index()
    {
        $institutions = Institution::where('is_active', true)
            ->orderBy('name')
            ->get();

        return response()->json($institutions);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:institutions,code',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'contact_person' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $institution = Institution::create([
            ...$validated,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return response()->json([
            'message' => 'Instansi berhasil ditambahkan',
            'institution' => $institution
        ], 201);
    }

    public function show(Institution $institution)
    {
        return response()->json($institution->load('billings'));
    }

    public function update(Request $request, Institution $institution)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:institutions,code,' . $institution->id,
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'contact_person' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $institution->update($validated);

        return response()->json([
            'message' => 'Instansi berhasil diupdate',
            'institution' => $institution->fresh()
        ]);
    }

    public function destroy(Institution $institution)
    {
        $institution->delete();

        return response()->json([
            'message' => 'Instansi berhasil dihapus'
        ]);
    }
}
