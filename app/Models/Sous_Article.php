<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sous_Article extends Model
{
    protected $fillable = [
        'article_id',
        'SousArticleTitle',
        'SousArticleDescription',
    ];
    protected $appends = ['formatted_code'];

    // Relationship
    public function article()
    {
        return $this->belongsTo(Articles::class, 'article_id');
    }
     public function getFormattedCodeAttribute()
    {
        // Get the parent article's formatted code (like 1.1)
        $articleCode = $this->article->formatted_code;
        
        // Find the position of this sub-article within its parent article
        $index = self::where('article_id', $this->article_id)
            ->orderBy('id')
            ->pluck('id')
            ->search($this->id);

        // If found, convert index to alphabetical character (a, b, c, ...)
        if ($index !== false) {
            $subLetter = chr(97 + $index); // 97 is ASCII for 'a'
            return "{$articleCode}.{$subLetter}";
        }

        return "{$articleCode}.a"; // Default fallback
    }
}
