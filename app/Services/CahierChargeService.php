<?php
namespace App\Services;

use App\Interfaces\CahierChargeServiceInterface;
use App\Models\SousCategorie;
use App\Models\Sous_Article;
use App\Models\Articles;
use App\Models\ArticleCahierCharge;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;


class CahierChargeService implements CahierChargeServiceInterface
{
public function getAllArticleCahierCharge()
{
    return ArticleCahierCharge::with([
        'sousCategories.articles.sousArticles'
    ])->get();
}
   public function createArticleCahierCharge($data)
{
    DB::beginTransaction();

    try {

        $category = ArticleCahierCharge::create([
            'ArticleCategorie' => $data['ArticleCategorie']
        ]);

        // SOUS CATEGORIES
        foreach ($data['sous_categories'] as $sc) {

            $sousCategorie = SousCategorie::create([

                'article_cahier_charge_id' => $category->id,

                'SousCategorieTitle'
                    => $sc['SousCategorieTitle'],

                'SousCategorieDescription'
                    => $sc['SousCategorieDescription'] ?? null,

            ]);

            // ARTICLES
            foreach ($sc['articles'] as $articleData) {

                $article = Articles::create([

                    'sous_categorie_id'
                        => $sousCategorie->id,

                    'ArticleTitle'
                        => $articleData['ArticleTitle'],

                    'ArticleDescription'
                        => $articleData['ArticleDescription'] ?? null,

                ]);

                // SOUS ARTICLES
                foreach (
                    $articleData['sous_articles'] ?? []
                    as $sub
                ) {

                    Sous_Article::create([

                        'article_id' => $article->id,

                        'SousArticleTitle'
                            => $sub['SousArticleTitle'],

                        'SousArticleDescription'
                            => $sub['SousArticleDescription'] ?? null,

                    ]);
                }
            }
        }

        DB::commit();

        return response()->json([
            'message' => 'Créé avec succès'
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'message' => $e->getMessage()
        ], 500);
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
                    $article->update([
                        'ArticleTitle' => $articleData['ArticleTitle'],
                        'ArticleDescription' => $articleData['ArticleDescription'] ?? null,
                    ]);
                    $existingArticleIds[] = $article->id;
                    
                    // Handle sous articles update
                    if (isset($articleData['sous_articles'])) {
                        $existingSousArticleIds = [];
                        foreach ($articleData['sous_articles'] as $sousArticleData) {
                            if (isset($sousArticleData['id'])) {
                                $sousArticle = Sous_Article::find($sousArticleData['id']);
                                $sousArticle->update([
                                    'SousArticleTitle' => $sousArticleData['SousArticleTitle'],
                                    'SousArticleDescription' => $sousArticleData['SousArticleDescription'] ?? null,
                                ]);
                                $existingSousArticleIds[] = $sousArticle->id;
                            } else {
                                $newSousArticle = $article->SousArticles()->create([
                                    'SousArticleTitle' => $sousArticleData['SousArticleTitle'],
                                    'SousArticleDescription' => $sousArticleData['SousArticleDescription'] ?? null,
                                ]);
                                $existingSousArticleIds[] = $newSousArticle->id;
                            }
                        }
                        // Delete removed sous articles
                        $article->SousArticles()->whereNotIn('id', $existingSousArticleIds)->delete();
                    }
                } else {
                    $newArticle = $cahier->Articles()->create([
                        'ArticleTitle' => $articleData['ArticleTitle'],
                        'ArticleDescription' => $articleData['ArticleDescription'] ?? null,
                    ]);
                    $existingArticleIds[] = $newArticle->id;
                    
                    // Handle sous articles for new article
                    if (!empty($articleData['sous_articles'])) {
                        foreach ($articleData['sous_articles'] as $sousArticleData) {
                            $newArticle->SousArticles()->create([
                                'SousArticleTitle' => $sousArticleData['SousArticleTitle'],
                                'SousArticleDescription' => $sousArticleData['SousArticleDescription'] ?? null,
                            ]);
                        }
                    }
                }
            }
            // Delete removed articles
            $cahier->Articles()->whereNotIn('id', $existingArticleIds)->delete();
        }

        DB::commit();
        return response()->json(['message' => 'Updated successfully', 'data' => $cahier->load('Articles.SousArticles')]);
    } catch (\Throwable $e) {
        DB::rollBack();
        return response()->json(['error' => $e->getMessage()], 500);
    }
}
    public function deleteArticleCahierCharge($id){
    DB::beginTransaction();
    try {
        $cahier = ArticleCahierCharge::findOrFail($id);
        
        // This will automatically delete all related articles and sous articles
        // if you set up cascading deletes in your database migration
        $cahier->delete();

        DB::commit();
        return response()->json(['message' => 'Deleted successfully']);
    } catch (\Throwable $e) {
        DB::rollBack();
        return response()->json(['error' => $e->getMessage()], 500);
    }
}
     public function deleteArticle($id){
         $article = Articles::findOrFail($id);
        $article->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
    public function deleteSousArticle($id){
    $sousArticle = Sous_Article::findOrFail($id);
    $sousArticle->delete();

    return response()->json(['message' => 'Sous article deleted successfully']);
}
}