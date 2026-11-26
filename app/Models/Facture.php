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

        'OfferPublic_id',
         'note_honoraire_id',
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

        'CaisseAccount',

        'date_echeance'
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


    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function offer(): BelongsTo
    {
        return $this->belongsTo(
            Offer::class,
            'Offer_id',
            'id'
        );
    }


    public function offerPublic(): BelongsTo
    {
        return $this->belongsTo(
            OfferPublic::class,
            'OfferPublic_id',
            'id'
        );
    }


    public function maitreOuvrage(): BelongsTo
    {
        return $this->belongsTo(
            MaitreOuvrageSection::class,
            'MO_id',
            'id'
        );
    }
  public function noteHonoraire(): BelongsTo
    {
        return $this->belongsTo(
            NoteHonoraire::class,
            'note_honoraire_id',
            'id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | GENERATE INVOICE NUMBER
    |--------------------------------------------------------------------------
    |
    | Types:
    |
    | 1 = Facture Sans Devis
    | 2 = Facture Avec Devis
    | 3 = Facture Offre Public
    |
    */

   
/**
 * Generate standardized invoice numbers.
 *
 * Format:
 * FACT-{REFERENCE}-{YY}-{MM}-{SEQUENCE}
 *
 * References:
 * SD = Facture Sans Devis
 * DV = Facture Avec Devis
 * OP = Facture Offre Public / Note d'Honoraire
 */

/**
 * Generate invoice number.
 *
 * Format:
 * FACT-{TYPE}-{OFFER_ID}-{SEQUENCE}
 *
 * CP = Commande Privée
 * CB = Commande Publique
 * CS = Commande Spéciale
 */

public static function generateInvoiceNumber(
    string $type,
    ?int $offerId = null,
    ?int $offerPublicId = null
): string {

    $year = now()->format('y');

    $reference = match (strtoupper(trim($type))) {
        'CP' => 'CP',
        'CB' => 'CB',
        'CS' => 'CS',
        default => throw new \InvalidArgumentException(
            "Type de commande invalide : {$type}"
        ),
    };

    // Determine the related order ID
    $orderId = match ($reference) {
        'CP' => $offerId ?? 0,
        'CB' => $offerPublicId,
        'CS' => $offerId,
    };

   

    $prefix = "FACT-{$reference}-{$year}-{$orderId}-";

    // Find the last invoice for this specific order and year
    $lastInvoice = self::where(
        'numero_facture',
        'like',
        $prefix . '%'
    )
        ->orderByDesc('id')
        ->lockForUpdate()
        ->first();

    $lastSequence = 0;

    if ($lastInvoice) {
        $parts = explode('-', $lastInvoice->numero_facture);
        $lastSequence = (int) end($parts);
    }

    $nextSequence = $lastSequence + 1;

    return $prefix . str_pad(
        $nextSequence,
        3,
        '0',
        STR_PAD_LEFT
    );
}



/**
 * Extract sequence from invoice number.
 */
private static function extractInvoiceSequence(
    string $invoiceNumber
): int {

    $parts = explode('-', $invoiceNumber);

    $lastPart = end($parts);

    return is_numeric($lastPart)
        ? (int) $lastPart
        : 0;
}


}