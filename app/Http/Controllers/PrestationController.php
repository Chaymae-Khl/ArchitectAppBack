<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\PrestationService;
use App\Models\Prestation;
use App\Models\CategoProjet;
use App\Models\SousCategoProjet;

class PrestationController extends Controller
{
    protected $service;

    public function __construct(PrestationService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return response()->json($this->service->getAll()
    );
    }

  public function store(Request $request)
    {
        $validated = $request->validate([
            'prestationname' => 'nullable|string|max:255',
            'categories' => 'nullable|array',
            'categories.*.title' => 'nullable|string|max:255',
            'categories.*.subcategories' => 'nullable|array',
            'categories.*.subcategories.*.title' => 'required_with:categories.*.subcategories|string|max:255',
            'categories.*.subcategories.*.description' => 'nullable|string',
            'categories.*.subcategories.*.cost' => 'nullable|numeric'
        ]);

        try {
            // Create the prestation
            $prestation = Prestation::create([
                'prestationname' => $validated['prestationname']
            ]);

            $createdCategories = [];
            
            foreach ($validated['categories'] as $categoryData) {
                // Create category for this prestation
                $category = $prestation->categories()->create([
                    'Catego_title' => $categoryData['title']
                ]);

                // Create subcategories if provided
                $subcategories = [];
                if (!empty($categoryData['subcategories'])) {
                    foreach ($categoryData['subcategories'] as $subcatData) {
                        $subcategories[] = $category->sousCategories()->create([
                            'Sous_catego_title' => $subcatData['title'],
                            'Description' => $subcatData['description'] ?? null,
                            'Cost_Sous_Catego' => $subcatData['cost'] ?? null
                        ]);
                    }
                }

                $createdCategories[] = [
                    'category' => $category,
                    'subcategories' => $subcategories
                ];
            }

            return response()->json([
                'prestation' => $prestation,
                'categories' => $createdCategories
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create prestation',
                'error' => $e->getMessage()
            ], 500);
        }
    }


public function update(Request $request, $id)
{
    $validated = $request->validate([
        'prestationname' => 'nullable|string|max:255',
        'categories' => 'nullable|array',
        'categories.*.id' => 'nullable|integer',
        'categories.*.title' => 'required|string|max:255',
        'categories.*.subcategories' => 'nullable|array',
        'categories.*.subcategories.*.id' => 'nullable|integer',
        'categories.*.subcategories.*.title' => 'nullable|string|max:255',
        'categories.*.subcategories.*.description' => 'nullable|string',
        'categories.*.subcategories.*.cost' => 'nullable|numeric'
    ]);

    try {
        \DB::beginTransaction();

        $prestation = Prestation::findOrFail($id);
        $prestation->update(['prestationname' => $validated['prestationname']]);

        // Get all existing categories and subcategories in one query
        $existingCategories = $prestation->categories()->with('sousCategories')->get();
        $existingCategoryIds = $existingCategories->pluck('id')->toArray();
        
        $submittedCategoryIds = [];

        foreach ($validated['categories'] as $categoryData) {
            $category = $prestation->categories()->updateOrCreate(
                ['id' => $categoryData['id'] ?? null],
                ['Catego_title' => $categoryData['title']]
            );

            $submittedCategoryIds[] = $category->id;

            // Get existing subcategories for this category
            $existingSubcategoryIds = $category->sousCategories()->pluck('id')->toArray();
            $submittedSubcategoryIds = [];

            if (!empty($categoryData['subcategories'])) {
                foreach ($categoryData['subcategories'] as $subcatData) {
                    $subcategory = $category->sousCategories()->updateOrCreate(
                        ['id' => $subcatData['id'] ?? null],
                        [
                            'Sous_catego_title' => $subcatData['title'],
                            'Description' => $subcatData['description'] ?? null,
                            'Cost_Sous_Catego' => $subcatData['cost'] ?? null
                        ]
                    );

                    $submittedSubcategoryIds[] = $subcategory->id;
                }
            }

            // Delete removed subcategories
            $subcategoriesToDelete = array_diff($existingSubcategoryIds, $submittedSubcategoryIds);
            if (!empty($subcategoriesToDelete)) {
                $category->sousCategories()->whereIn('id', $subcategoriesToDelete)->delete();
            }
        }

        // Delete removed categories
        $categoriesToDelete = array_diff($existingCategoryIds, $submittedCategoryIds);
        if (!empty($categoriesToDelete)) {
            $prestation->categories()->whereIn('id', $categoriesToDelete)->delete();
        }

        \DB::commit();
        $prestation->load(['categories.sousCategories']);

        return response()->json([
            'message' => 'Prestation updated successfully',
            'prestation' => $prestation
        ], 200);

    } catch (\Exception $e) {
        \DB::rollBack();
        return response()->json([
            'message' => 'Failed to update prestation',
            'error' => $e->getMessage()
        ], 500);
    }
}

    public function destroy($id)
    {
        return response()->json(['deleted' => $this->service->delete($id)]);
    }
}