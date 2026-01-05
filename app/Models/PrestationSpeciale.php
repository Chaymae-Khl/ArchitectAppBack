<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Add this import

class PrestationSpeciale extends Model
{
       protected $fillable = [
        'MO_id',
        'Date_Debut_Intervention',
        'Date_Fin_Intervention',
        'Adresse_Intervention',
        'Nature_Intervention',
        'Decriptive',
        'FileAttachement',
        'PaymentMethod',
        'Montant_Prestation',
        'Prestation_Detaille_list' ,
         'Prestaion_Speciale_PDF'
    ];
      protected $casts = [
        'Prestation_Detaille_list' => 'array' 
     ];

     public function getPrestationIdAttribute()
{
    // Check if created_at exists and is not null
    if ($this->created_at && !is_null($this->created_at)) {
        $year = $this->created_at->format('y');
    } else {
        // Use current year or a default value if created_at is null
        $year = date('y');
    }
    
    $paddedId = str_pad($this->id, 3, '0', STR_PAD_LEFT);
    
    return "PS-{$year}-{$paddedId}";
}
    
    // Make sure the attribute is appended to JSON
    protected $appends = ['Prestation_id'];
     public function maitreOuvrage(): BelongsTo
{
    return $this->belongsTo(MaitreOuvrageSection::class, 'MO_id', 'id');
}
}
