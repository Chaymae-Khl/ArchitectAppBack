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
            'prestationname' => 'required|string|max:255',
            'categories' => 'required|array',
            'categories.*.title' => 'required|string|max:255',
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
    public function destroy($id)
    {
        return response()->json(['deleted' => $this->service->delete($id)]);
    }
}