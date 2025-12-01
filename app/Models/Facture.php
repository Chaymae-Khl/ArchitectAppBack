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
        'chemin_pdf'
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
        $year = date('Y');
        $month = date('m');

        // Get the last facture for this offer in the current year/month
        $lastInvoice = self::where('Offer_id', $offerId)
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastInvoice ? ($lastInvoice->numero_facture ? intval(substr($lastInvoice->numero_facture, strrpos($lastInvoice->numero_facture, '-') + 1)) + 1 : 1) : 1;

        // Format: FACT-{offerId}{year}{month}-004-{sequence}
        return "FACT-{$month}{$year}-00{$offerId}-" . str_pad($sequence, 1, '0', STR_PAD_LEFT);
    }
}
