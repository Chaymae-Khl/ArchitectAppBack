<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ArticleCahierCharge;
use App\Models\Articles;
use Illuminate\Support\Facades\DB;
use App\Interfaces\CahierChargeServiceInterface;

class CahierChargeController extends Controller
{


    private $cahierChargeService;

    public function __construct(CahierChargeServiceInterface $cahierChargeService)
    {
        $this->cahierChargeService = $cahierChargeService;
    }

    // Crud of Cahier charge articales
  // ✅ List all cahiers with articles
    public function index()
    {
        
        return $this->cahierChargeService->getAllArticleCahierCharge();
    }

    // ✅ Show one cahier with articles
   public function show($id)
{
    return ArticleCahierCharge::with([
        'sousCategories.articles.sousArticles'
    ])->findOrFail($id);
}

    // ✅ Create cahier + articles
   public function store(Request $request)
{
    $validated = $request->validate([

        'ArticleCategorie' => 'required|string|max:255',

        'sous_categories' => 'nullable|array',

        'sous_categories.*.SousCategorieTitle'
            => 'required|string|max:255',

        'sous_categories.*.SousCategorieDescription'
            => 'nullable|string',

        'sous_categories.*.articles'
            => 'nullable|array',

        'sous_categories.*.articles.*.ArticleTitle'
            => 'required|string|max:255',

        'sous_categories.*.articles.*.ArticleDescription'
            => 'nullable|string',

        'sous_categories.*.articles.*.sous_articles'
            => 'nullable|array',

        'sous_categories.*.articles.*.sous_articles.*.SousArticleTitle'
            => 'required|string|max:255',

        'sous_categories.*.articles.*.sous_articles.*.SousArticleDescription'
            => 'nullable|string',
    ]);

    return $this->cahierChargeService
        ->createArticleCahierCharge($validated);
}

    // ✅ Update cahier + related articles
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'ArticleCategorie' => 'sometimes|required|string|max:255',
            'articles' => 'nullable|array',
            'articles.*.id' => 'nullable|exists:articles,id',
            'articles.*.ArticleTitle' => 'required_with:articles|string|max:255',
            'articles.*.ArticleDescription' => 'required_with:articles|string',
            'articles.*.sous_articles' => 'nullable|array',
            'articles.*.sous_articles.*.id' => 'nullable|exists:sous__articles,id',
            'articles.*.sous_articles.*.SousArticleTitle' => 'required_with:articles.*.sous_articles|string|max:255',
            'articles.*.sous_articles.*.SousArticleDescription' => 'required_with:articles.*.sous_articles|string',
            

        ]);
        return $this->cahierChargeService->updateArticleCahierCharge($id, $validated);

       
    }

    // ✅ Delete cahier + its articles
    public function destroy($id)
    {
        return $this->cahierChargeService->deleteArticleCahierCharge($id);
    }
    public function DeleteArticle($id)
    {
        return $this->cahierChargeService->deleteArticle($id);
    }
}
