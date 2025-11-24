<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Articles extends Model
{
 protected $fillable = [
        'articleCahierCharge_id',
        'ArticleTitle',
        'ArticleDescription',
    ];

    protected $appends = ['formatted_code'];

    // Relationship
    public function ArticleCahierCharge()
    {
        return $this->belongsTo(ArticleCahierCharge::class, 'articleCahierCharge_id');
    }

    // Accessor for formatted code like 1.1, 1.2, etc.
    public function getFormattedCodeAttribute()
    {
        $parentId = $this->articleCahierCharge_id;

        // Find the position of this article within its category
        $index = self::where('articleCahierCharge_id', $parentId)
            ->orderBy('id')
            ->pluck('id')
            ->search($this->id);

        // If found, index starts at 0, so add 1
        $subNumber = $index !== false ? $index + 1 : 1;

        return "{$parentId}.{$subNumber}";
    }
    public function SousArticles()
    {
        return $this->hasMany(Sous_Article::class, 'article_id');
    }
     
}
