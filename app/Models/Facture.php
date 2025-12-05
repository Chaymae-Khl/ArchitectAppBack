<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Facture extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_facture',
        'Offer_id',
        'type_facture',
        'montant_ht',
        'taux_tva',
        'montant_tva',
        'montant_ttc',
        'reste_a_facturer',
        'date_facturation',
        'statut',
        'phases_selectionnees',
        'chemin_pdf',
        
    ];

    protected $casts = [
        'montant_ht' => 'decimal:2',
        'taux_tva' => 'decimal:2',
        'montant_tva' => 'decimal:2',
        'montant_ttc' => 'decimal:2',
        'reste_a_facturer' => 'decimal:2',
        'date_facturation' => 'date',
        'phases_selectionnees' => 'array'
    ];

    public function Offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
    }

    /**
     * Generate invoice number
     */
    //the invoice should every mounth to start from 1 for each project
   public static function generateInvoiceNumber(int $offerId): string
{
    $year = date('y'); // Two-digit year
    $month = date('m'); // Two-digit month

    // Get the last facture for this specific offer
    $lastInvoice = self::where('Offer_id', $offerId)
        ->orderBy('id', 'desc')
        ->first();

    // Determine the next sequence number for this offer
    if ($lastInvoice && $lastInvoice->numero_facture) {
        // Extract the sequence number (last part after last hyphen)
        $parts = explode('-', $lastInvoice->numero_facture);
        $lastSequence = end($parts);
        $sequence = intval($lastSequence) + 1;
    } else {
        $sequence = 1;
    }

    // Format: FACT-{offerId}-{year}{month}-{sequence with 3 digits}
    // Example: FACT-25-2501-001 for offer 25, January 2025
    return "FACT-{$year}-0{$offerId}-" . str_pad($sequence, 3, '0', STR_PAD_LEFT);
}
}
