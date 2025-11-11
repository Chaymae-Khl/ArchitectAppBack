<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\PrestationServiceInterface;

class PrestationController extends Controller
{
    protected $prestationService;

    public function __construct(PrestationServiceInterface $prestationService)
    {
        $this->prestationService = $prestationService;
    }

    public function index()
    {
        $prestations = $this->prestationService->getAll();
        return response()->json($prestations);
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

        $result = $this->prestationService->createWithCategories($validated);

        return response()->json($result, $result['success'] ? 201 : 500);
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

        $result = $this->prestationService->updateWithCategories($id, $validated);

        return response()->json($result, $result['success'] ? 200 : 500);
    }

    public function destroy($id)
    {
        $deleted = $this->prestationService->deletePrestation($id);
        
        return response()->json([
            'message' => $deleted ? 'Prestation deleted successfully' : 'Prestation not found',
            'deleted' => $deleted
        ], $deleted ? 200 : 404);
    }
}