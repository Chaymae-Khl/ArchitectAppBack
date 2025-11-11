<?php

namespace App\Services;

use App\Interfaces\PrestationServiceInterface;
use App\Models\Prestation;
use App\Models\CategoProjet;
use App\Models\SousCategoProjet;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PrestationService implements PrestationServiceInterface
{
    public function getAll(): Collection
    {
        return Prestation::with(['categories', 'categories.sousCategories'])->get();
    }

    public function createPrestation(array $data): Prestation
    {
        return Prestation::create($data);
    }

    public function findById(int $id): ?Prestation
    {
        return Prestation::with(['categories', 'categories.sousCategories'])->find($id);
    }

    public function deletePrestation(int $id): bool
    {
        $prestation = Prestation::find($id);
        return $prestation ? $prestation->delete() : false;
    }

    public function createWithCategories(array $data): array
    {
        try {
            DB::beginTransaction();

            // Create the prestation
            $prestation = $this->createPrestation([
                'prestationname' => $data['prestationname']
            ]);

            $createdCategories = [];
            
            foreach ($data['categories'] as $categoryData) {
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

            DB::commit();

            return [
                'success' => true,
                'prestation' => $prestation,
                'categories' => $createdCategories
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Failed to create prestation',
                'error' => $e->getMessage()
            ];
        }
    }

    public function updateWithCategories(int $id, array $data): array
    {
        try {
            DB::beginTransaction();

            $prestation = Prestation::findOrFail($id);
            $prestation->update(['prestationname' => $data['prestationname']]);

            // Get all existing categories and subcategories in one query
            $existingCategories = $prestation->categories()->with('sousCategories')->get();
            $existingCategoryIds = $existingCategories->pluck('id')->toArray();
            
            $submittedCategoryIds = [];

            foreach ($data['categories'] as $categoryData) {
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

            DB::commit();
            
            $prestation->load(['categories.sousCategories']);

            return [
                'success' => true,
                'message' => 'Prestation updated successfully',
                'prestation' => $prestation
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Failed to update prestation',
                'error' => $e->getMessage()
            ];
        }
    }
}