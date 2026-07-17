<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class FactureFournisseur extends Model
{
     use HasFactory;

    protected $fillable = [
        'Fournisseur_id',
        'Ref_Facture',
        'Date_Facturation',
        'Montants',
        'Status_paiement',
        'Date_paiement',
        'Justif_paiement',
        'AttachementFacture',
        'montant_Tva',
        'AchatAccount',
        'TVAAccount',
        'Mode_Paiement',
        'Montant_HT',
        'BanqueName',
        'CaisseAccount',
        'NumCheque',
        'TVA_taux'
    ];
    protected $casts = [
    'Date_Facturation' => 'date',
];
     public function Fournisseur()
    {
        return $this->belongsTo(Fournisseur::class, 'Fournisseur_id');
    }
}
