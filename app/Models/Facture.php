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

   public function offer(): BelongsTo
{
    return $this->belongsTo(Offer::class, 'Offer_id', 'id');
}

   public function offerPublic(): BelongsTo
{
    return $this->belongsTo(OfferPublic::class, 'OfferPublic_id', 'id');
}

public function maitreOuvrage(): BelongsTo
{
    return $this->belongsTo(MaitreOuvrageSection::class, 'MO_id', 'id');
}
 
/**
 * Generate invoice number
 *
 * Types:
 * 1 = Facture Sans Devis
 * 2 = Facture Avec Devis (Offre privée)
 * 3 = Facture Offre Public
 */
public static function generateInvoiceNumber(
    int|string $typeFacture,
    ?int $offerId = null,
    ?int $offerPublicId = null
): string {

    $year = date('y');
    $month = date('m');

    /*
    |--------------------------------------------------------------------------
    | Normalisation du type de facture
    |--------------------------------------------------------------------------
    */

    // Si Angular envoie 1, 2 ou 3
    if (is_numeric($typeFacture)) {

        $typeFacture = match ((int) $typeFacture) {
            1 => 'Facture Sans Devis',
            2 => 'Facture Avec Devis',
            3 => 'Facture Offre Public',
            default => throw new \InvalidArgumentException(
                "Type de facture invalide : {$typeFacture}"
            ),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | 1. FACTURE SANS DEVIS
    |--------------------------------------------------------------------------
    */

    if ($typeFacture === 'Facture Sans Devis') {

        $lastInvoice = self::where('type_facture', 'Facture Sans Devis')
            ->whereYear('created_at', date('Y'))
            ->whereMonth('created_at', date('m'))
            ->orderByDesc('id')
            ->first();

        $sequence = $lastInvoice
            ? self::extractInvoiceSequence($lastInvoice->numero_facture) + 1
            : 1;

        return sprintf(
            'FACT-STD-%s-%s-%03d',
            $year,
            $month,
            $sequence
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 2. FACTURE AVEC DEVIS - OFFRE PRIVÉE
    |--------------------------------------------------------------------------
    */

    if ($typeFacture === 'Facture Avec Devis') {

        if (!$offerId) {
            throw new \InvalidArgumentException(
                'Offer_id est obligatoire pour une facture avec devis.'
            );
        }

        $lastInvoice = self::where('type_facture', 'Facture Avec Devis')
            ->where('Offer_id', $offerId)
            ->orderByDesc('id')
            ->first();

        $sequence = $lastInvoice
            ? self::extractInvoiceSequence($lastInvoice->numero_facture) + 1
            : 1;

        return sprintf(
            'FACT-PRIV-O%d-%s-%s-%03d',
            $offerId,
            $year,
            $month,
            $sequence
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 3. FACTURE AVEC OFFRE PUBLIQUE
    |--------------------------------------------------------------------------
    */

    if ($typeFacture === 'Facture Offre Public') {

        if (!$offerPublicId) {
            throw new \InvalidArgumentException(
                'OfferPublic_id est obligatoire pour une facture avec offre publique.'
            );
        }

        $lastInvoice = self::where('type_facture', 'Facture Offre Public')
            ->where('OfferPublic_id', $offerPublicId)
            ->orderByDesc('id')
            ->first();

        $sequence = $lastInvoice
            ? self::extractInvoiceSequence($lastInvoice->numero_facture) + 1
            : 1;

        return sprintf(
            'FACT-PUB-O%d-%s-%s-%03d',
            $offerPublicId,
            $year,
            $month,
            $sequence
        );
    }

    throw new \InvalidArgumentException(
        "Type de facture invalide : {$typeFacture}"
    );
}


/**
 * Extract the sequence from an invoice number.
 *
 * FACT-STD-26-08-001       => 1
 * FACT-PRIV-O12-26-08-003 => 3
 * FACT-PUB-O7-26-08-015   => 15
 */
private static function extractInvoiceSequence(string $invoiceNumber): int
{
    $parts = explode('-', $invoiceNumber);

    $lastPart = end($parts);

    return is_numeric($lastPart)
        ? intval($lastPart)
        : 0;
} 

}
