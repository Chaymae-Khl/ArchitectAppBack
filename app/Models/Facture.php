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
        'MO_id',
        'type_facture',
        'montant_ht',
        'taux_tva',
        'montant_tva',
        'montant_ttc',
        'reste_a_facturer',
        'date_facturation',
        'statut',
        'phases_selectionnees',
        'articles_selectionnees',
        'chemin_pdf',
        'StatusArchitecte',
        'Mode_Paiement',
        'UploadedFile',
        'Remarque',
        'RecuRTva',
        'RecuRas',
        'FactureFile',
        'ExonorationTVA',
        'NumeroExonoration',
        'ModalitePaiement',
        'nmbr_jours',
        'FactureSignedFile',
        'VenteAccount',
        'TVAAccount',
        'BanqueName',
        'CaisseAccount'
    ];

    protected $casts = [
        'montant_ht' => 'decimal:2',
        'taux_tva' => 'decimal:2',
        'montant_tva' => 'decimal:2',
        'montant_ttc' => 'decimal:2',
        'reste_a_facturer' => 'decimal:2',
        'date_facturation' => 'date',
        'articles_selectionnees' => 'array',
        'phases_selectionnees' => 'array'
    ];

   public function offer(): BelongsTo
{
    return $this->belongsTo(Offer::class, 'Offer_id', 'id');
}

public function maitreOuvrage(): BelongsTo
{
    return $this->belongsTo(MaitreOuvrageSection::class, 'MO_id', 'id');
}
    /**
     * Generate invoice number
     */
    //the invoice should every mounth to start from 1 for each project
public static function generateInvoiceNumber(?int $offerId): string
{
    $year = date('y');
    $month = date('m');

    // If no offer ID, generate a standard invoice number
    if (!$offerId) {
        // Get the last invoice for the current month and year with type "standard" or null Offer_id
        $lastInvoice = self::whereNull('Offer_id')
            ->whereYear('created_at', date('Y'))
            ->whereMonth('created_at', date('m'))
            ->orderBy('id', 'desc')
            ->first();

        if ($lastInvoice) {
            // Extract the sequence number from the existing invoice
            $parts = explode('-', $lastInvoice->numero_facture);
            $lastSequence = end($parts);
            $sequence = intval($lastSequence) + 1;
        } else {
            // First invoice of the month
            $sequence = 1;
        }

        return "FACT-STD-{$year}-" . str_pad($sequence, 3, '0', STR_PAD_LEFT);
    }

    // For project invoices (with Offer_id)
    $lastInvoice = self::where('Offer_id', $offerId)
        ->whereYear('created_at', date('Y'))
        ->whereMonth('created_at', date('m'))
        ->orderBy('id', 'desc')
        ->first();

    if ($lastInvoice) {
        $parts = explode('-', $lastInvoice->numero_facture);
        $lastSequence = end($parts);
        $sequence = intval($lastSequence) + 1;
    } else {
        $sequence = 1;
    }

    return "FACT-{$year}-0{$offerId}-" . str_pad($sequence, 3, '0', STR_PAD_LEFT);
}
}
