<?php
namespace App\Services;

use App\Interfaces\CahierChargeServiceInterface;
use App\Models\ArticleCahierCharge;
use App\Models\Articles;
 
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;


class CahierChargeService implements CahierChargeServiceInterface
{

    public function getAllArticleCahierCharge(){

     $data = ArticleCahierCharge::with('Articles')->get();
        return response()->json($data);
    }
    public function createArticleCahierCharge(array $data){
        DB::beginTransaction();
        try {
            $cahier = ArticleCahierCharge::create([
                'ArticleCategorie' => $data['ArticleCategorie'],
            ]);

            if (!empty($data['articles'])) {
                foreach ($data['articles'] as $article) {
                    $cahier->Articles()->create($article);
                }
            }

            DB::commit();
            return response()->json(['message' => 'Created successfully', 'data' => $cahier->load('Articles')], 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
        
    }
    public function updateArticleCahierCharge($id, array $data){
        DB::beginTransaction();
        try {
            $cahier = ArticleCahierCharge::findOrFail($id);
            if (isset($data['ArticleCategorie'])) {
                $cahier->update(['ArticleCategorie' => $data['ArticleCategorie']]);
            }

            if (isset($data['articles'])) {
                $existingArticleIds = [];
                foreach ($data['articles'] as $articleData) {
                    if (isset($articleData['id'])) {
                        $article = Articles::find($articleData['id']);
                        $article->update($articleData);
                        $existingArticleIds[] = $article->id;
                    } else {
                        $new = $cahier->Articles()->create($articleData);
                        $existingArticleIds[] = $new->id;
                    }
                }
                // Optional: delete removed articles
                $cahier->Articles()->whereNotIn('id', $existingArticleIds)->delete();
            }

            DB::commit();
            return response()->json(['message' => 'Updated successfully', 'data' => $cahier->load('Articles')]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
 
    }
    public function deleteArticleCahierCharge($id){
         $cahier = ArticleCahierCharge::findOrFail($id);
        $cahier->Articles()->delete();
        $cahier->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
     public function deleteArticle($id){
         $article = Articles::findOrFail($id);
        $article->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}