<?php

namespace App\Http\Controllers;

use App\Models\MenuRecipe;
use App\Models\RecipeIngredient;
use App\Models\RecipeBahanMasak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MenuRecipeController extends Controller
{
    public function index(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $query = MenuRecipe::with(['ingredients', 'bahanMasak', 'creator'])
                ->where('sppg_id', $currentUser->sppg_id);

            if ($request->filled('category')) {
                $query->where('category', $request->category);
            }

            if ($request->filled('search')) {
                $query->where('recipe_name', 'like', '%' . $request->search . '%');
            }

            $recipes = $query->orderBy('category')->orderBy('recipe_name')->get();

            return $this->successResponse($recipes, 'Recipes retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching recipes');
        }
    }

    public function show(MenuRecipe $menuRecipe)
    {
        try {
            $currentUser = auth()->user();
            if ($menuRecipe->sppg_id !== $currentUser->sppg_id) {
                return $this->errorResponse('Tidak memiliki akses', 403);
            }

            return $this->successResponse(
                $menuRecipe->load(['ingredients', 'bahanMasak', 'creator']),
                'Recipe retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching recipe');
        }
    }

    public function store(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }
            
            if ($currentUser->role?->slug !== 'ahli-gizi') {
                return $this->errorResponse('Hanya Ahli Gizi yang dapat membuat resep', 403);
            }

            $validated = $request->validate([
                'category' => ['required', Rule::in(['main', 'side', 'fruit', 'drink'])],
                'recipe_name' => 'required|string|max:255',
                'description' => 'nullable|string|max:2000',
                'cooking_instructions' => 'nullable|string|max:5000',
                'notes' => 'nullable|string|max:1000',
                'ingredients' => 'required|array|min:1',
                'ingredients.*.ingredient_name' => 'required|string|max:255',
                'ingredients.*.quantity_per_portion' => 'required|numeric|min:0.01',
                'ingredients.*.unit' => 'required|string|max:20',
                'ingredients.*.notes' => 'nullable|string|max:500',
                'ingredients.*.order' => 'nullable|integer|min:0',
                'bahan_masak' => 'nullable|array',
                'bahan_masak.*.ingredient_name' => 'nullable|string|max:255',
                'bahan_masak.*.quantity_per_portion' => 'nullable|numeric|min:0.01',
                'bahan_masak.*.unit' => 'nullable|string|max:20',
                'bahan_masak.*.notes' => 'nullable|string|max:500',
                'bahan_masak.*.order' => 'nullable|integer|min:0',
            ]);

            DB::beginTransaction();

            $recipe = MenuRecipe::create([
                'sppg_id' => $currentUser->sppg_id,
                'category' => $validated['category'],
                'recipe_name' => $validated['recipe_name'],
                'description' => $validated['description'] ?? null,
                'cooking_instructions' => $validated['cooking_instructions'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'created_by' => $currentUser->id,
            ]);

            foreach ($validated['ingredients'] as $index => $ingredient) {
                RecipeIngredient::create([
                    'menu_recipe_id' => $recipe->id,
                    'ingredient_name' => $ingredient['ingredient_name'],
                    'quantity_per_portion' => $ingredient['quantity_per_portion'],
                    'unit' => $ingredient['unit'],
                    'notes' => $ingredient['notes'] ?? null,
                    'order' => $ingredient['order'] ?? $index,
                ]);
            }

            // Create bahan masak (filter out empty entries)
            if (isset($validated['bahan_masak']) && is_array($validated['bahan_masak']) && count($validated['bahan_masak']) > 0) {
                $bahanMasakFiltered = array_values(array_filter($validated['bahan_masak'], function($bahan) {
                    return !empty($bahan['ingredient_name']) 
                        && isset($bahan['quantity_per_portion']) 
                        && is_numeric($bahan['quantity_per_portion'])
                        && (float) $bahan['quantity_per_portion'] > 0
                        && !empty($bahan['unit']);
                }));
                
                foreach ($bahanMasakFiltered as $index => $bahan) {
                    try {
                        RecipeBahanMasak::create([
                            'menu_recipe_id' => $recipe->id,
                            'ingredient_name' => trim((string) $bahan['ingredient_name']),
                            'quantity_per_portion' => (float) $bahan['quantity_per_portion'],
                            'unit' => trim((string) $bahan['unit']),
                            'notes' => !empty($bahan['notes']) ? trim((string) $bahan['notes']) : null,
                            'order' => isset($bahan['order']) ? (int) $bahan['order'] : $index,
                        ]);
                    } catch (\Exception $e) {
                        \Log::error('Error creating bahan masak: ' . $e->getMessage(), [
                            'bahan' => $bahan,
                            'recipe_id' => $recipe->id,
                            'trace' => $e->getTraceAsString()
                        ]);
                        DB::rollBack();
                        return $this->errorResponse('Gagal menyimpan bahan masak: ' . $e->getMessage(), 500);
                    }
                }
            }

            DB::commit();

            return $this->successResponse(
                $recipe->fresh()->load(['ingredients', 'bahanMasak', 'creator']),
                'Resep menu berhasil dibuat',
                201
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->handleException($e, 'Creating recipe');
        }
    }

    public function update(Request $request, MenuRecipe $menuRecipe)
    {
        try {
            $currentUser = auth()->user();
            if ($currentUser->role?->slug !== 'ahli-gizi') {
                return $this->errorResponse('Hanya Ahli Gizi yang dapat mengupdate resep', 403);
            }

            if ($menuRecipe->sppg_id !== $currentUser->sppg_id) {
                return $this->errorResponse('Tidak memiliki akses', 403);
            }

            $validated = $request->validate([
                'category' => ['sometimes', Rule::in(['main', 'side', 'fruit', 'drink'])],
                'recipe_name' => 'sometimes|string|max:255',
                'description' => 'nullable|string|max:2000',
                'cooking_instructions' => 'nullable|string|max:5000',
                'notes' => 'nullable|string|max:1000',
                'ingredients' => 'sometimes|array|min:1',
                'ingredients.*.ingredient_name' => 'required|string|max:255',
                'ingredients.*.quantity_per_portion' => 'required|numeric|min:0.01',
                'ingredients.*.unit' => 'required|string|max:20',
                'ingredients.*.notes' => 'nullable|string|max:500',
                'ingredients.*.order' => 'nullable|integer|min:0',
                'bahan_masak' => 'nullable|array',
                'bahan_masak.*.ingredient_name' => 'nullable|string|max:255',
                'bahan_masak.*.quantity_per_portion' => 'nullable|numeric|min:0.01',
                'bahan_masak.*.unit' => 'nullable|string|max:20',
                'bahan_masak.*.notes' => 'nullable|string|max:500',
                'bahan_masak.*.order' => 'nullable|integer|min:0',
            ]);

            DB::beginTransaction();

            $menuRecipe->fill($validated);
            $menuRecipe->save();

            if (isset($validated['ingredients'])) {
                $menuRecipe->ingredients()->delete();

                foreach ($validated['ingredients'] as $index => $ingredient) {
                    RecipeIngredient::create([
                        'menu_recipe_id' => $menuRecipe->id,
                        'ingredient_name' => $ingredient['ingredient_name'],
                        'quantity_per_portion' => $ingredient['quantity_per_portion'],
                        'unit' => $ingredient['unit'],
                        'notes' => $ingredient['notes'] ?? null,
                        'order' => $ingredient['order'] ?? $index,
                    ]);
                }
            }

            // Update bahan masak
            if (isset($validated['bahan_masak'])) {
                $menuRecipe->bahanMasak()->delete();

                if (is_array($validated['bahan_masak']) && count($validated['bahan_masak']) > 0) {
                    $bahanMasakFiltered = array_values(array_filter($validated['bahan_masak'], function($bahan) {
                        return !empty($bahan['ingredient_name']) 
                            && isset($bahan['quantity_per_portion']) 
                            && is_numeric($bahan['quantity_per_portion'])
                            && (float) $bahan['quantity_per_portion'] > 0
                            && !empty($bahan['unit']);
                    }));
                    
                    foreach ($bahanMasakFiltered as $index => $bahan) {
                        try {
                            RecipeBahanMasak::create([
                                'menu_recipe_id' => $menuRecipe->id,
                                'ingredient_name' => trim((string) $bahan['ingredient_name']),
                                'quantity_per_portion' => (float) $bahan['quantity_per_portion'],
                                'unit' => trim((string) $bahan['unit']),
                                'notes' => !empty($bahan['notes']) ? trim((string) $bahan['notes']) : null,
                                'order' => isset($bahan['order']) ? (int) $bahan['order'] : $index,
                            ]);
                        } catch (\Exception $e) {
                            \Log::error('Error updating bahan masak: ' . $e->getMessage(), [
                                'bahan' => $bahan,
                                'recipe_id' => $menuRecipe->id,
                                'trace' => $e->getTraceAsString()
                            ]);
                            DB::rollBack();
                            return $this->errorResponse('Gagal mengupdate bahan masak: ' . $e->getMessage(), 500);
                        }
                    }
                }
            }

            DB::commit();

            return $this->successResponse(
                $menuRecipe->fresh()->load(['ingredients', 'bahanMasak', 'creator']),
                'Resep menu berhasil diupdate'
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->handleException($e, 'Updating recipe');
        }
    }

    public function destroy(MenuRecipe $menuRecipe)
    {
        try {
            $currentUser = auth()->user();
            if ($currentUser->role?->slug !== 'ahli-gizi') {
                return $this->errorResponse('Hanya Ahli Gizi yang dapat menghapus resep', 403);
            }

            if ($menuRecipe->sppg_id !== $currentUser->sppg_id) {
                return $this->errorResponse('Tidak memiliki akses', 403);
            }

            $menuRecipe->delete();
            return $this->successResponse(null, 'Resep menu berhasil dihapus');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Deleting recipe');
        }
    }

    public function getByCategory(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $category = $request->get('category');
            if (!in_array($category, ['main', 'side', 'fruit', 'drink'])) {
                return $this->errorResponse('Kategori tidak valid', 422);
            }

            $recipes = MenuRecipe::with(['ingredients', 'bahanMasak'])
                ->where('sppg_id', $currentUser->sppg_id)
                ->where('category', $category)
                ->orderBy('recipe_name')
                ->get();

            return $this->successResponse($recipes, 'Recipes retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching recipes by category');
        }
    }

    public function statistics()
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $sppgId = $currentUser->sppg_id;

            $stats = [
                'total' => MenuRecipe::where('sppg_id', $sppgId)->count(),
                'main' => MenuRecipe::where('sppg_id', $sppgId)->where('category', 'main')->count(),
                'fruit' => MenuRecipe::where('sppg_id', $sppgId)->where('category', 'fruit')->count(),
                'side' => MenuRecipe::where('sppg_id', $sppgId)->where('category', 'side')->count(),
                'drink' => MenuRecipe::where('sppg_id', $sppgId)->where('category', 'drink')->count(),
            ];

            return $this->successResponse($stats, 'Menu statistics retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching menu statistics');
        }
    }
}
