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

    public static function generateInvoiceNumber(

        int|string $typeFacture,

        ?int $offerId = null,

        ?int $offerPublicId = null

    ): string {


        $year = now()->format('y');

        $month = now()->format('m');


        /*
        |--------------------------------------------------------------------------
        | NORMALIZE TYPE
        |--------------------------------------------------------------------------
        */

        if (is_numeric($typeFacture)) {

            $typeFacture = match ((int) $typeFacture) {

                1 => 'Facture Sans Devis',

                2 => 'Facture Avec Devis',

                3 => 'Facture Offre Public',

                default => throw new \InvalidArgumentException(
                    "Type de facture invalide : {$typeFacture}"
                )

            };

        }


        /*
        |--------------------------------------------------------------------------
        | 1. FACTURE SANS DEVIS
        |--------------------------------------------------------------------------
        */

        if ($typeFacture === 'Facture Sans Devis') {


            $prefix = "FACT-STD-{$year}-{$month}-";


            $lastInvoice = self::where(
                'numero_facture',
                'like',
                $prefix . '%'
            )
            ->orderByDesc('id')
            ->lockForUpdate()
            ->first();


            $sequence = $lastInvoice

                ? self::extractInvoiceSequence(
                    $lastInvoice->numero_facture
                ) + 1

                : 1;


            return $prefix . str_pad(

                $sequence,

                3,

                '0',

                STR_PAD_LEFT

            );

        }


        /*
        |--------------------------------------------------------------------------
        | 2. FACTURE OFFRE PRIVÉE
        |--------------------------------------------------------------------------
        */

        if ($typeFacture === 'Facture Avec Devis') {


            if (!$offerId) {

                throw new \InvalidArgumentException(
                    'Offer_id est obligatoire pour une facture avec devis.'
                );

            }


            $prefix =
                "FACT-PRIV-O{$offerId}-{$year}-{$month}-";


            $lastInvoice = self::where(

                'Offer_id',

                $offerId

            )
            ->where(

                'numero_facture',

                'like',

                $prefix . '%'

            )
            ->orderByDesc('id')
            ->lockForUpdate()
            ->first();


            $sequence = $lastInvoice

                ? self::extractInvoiceSequence(
                    $lastInvoice->numero_facture
                ) + 1

                : 1;


            return $prefix . str_pad(

                $sequence,

                3,

                '0',

                STR_PAD_LEFT

            );

        }


        /*
        |--------------------------------------------------------------------------
        | 3. FACTURE OFFRE PUBLIQUE
        |--------------------------------------------------------------------------
        */

        if ($typeFacture === 'Facture Offre Public') {


            if (!$offerPublicId) {

                throw new \InvalidArgumentException(
                    'OfferPublic_id est obligatoire pour une facture avec offre publique.'
                );

            }


            /*
            |--------------------------------------------------------------------------
            | IMPORTANT
            |--------------------------------------------------------------------------
            |
            | We search ALL invoices belonging to this OfferPublic.
            |
            | We DO NOT search by type_facture because:
            |
            | Facture Offre Public - DP 1
            | Facture Offre Public - DP 2
            | Facture Offre Public - DP 3
            |
            | are all valid invoice types.
            |
            */


            $prefix =
                "FACT-PUB-OF{$offerPublicId}-{$year}-{$month}-";


            $lastInvoice = self::where(

                'OfferPublic_id',

                $offerPublicId

            )
            ->where(

                'numero_facture',

                'like',

                $prefix . '%'

            )
            ->orderByDesc('id')
            ->lockForUpdate()
            ->first();


            $sequence = $lastInvoice

                ? self::extractInvoiceSequence(
                    $lastInvoice->numero_facture
                ) + 1

                : 1;


            return $prefix . str_pad(

                $sequence,

                3,

                '0',

                STR_PAD_LEFT

            );

        }


        throw new \InvalidArgumentException(

            "Type de facture invalide : {$typeFacture}"

        );

    }


    /*
    |--------------------------------------------------------------------------
    | EXTRACT SEQUENCE
    |--------------------------------------------------------------------------
    */

    private static function extractInvoiceSequence(

        string $invoiceNumber

    ): int {


        $parts = explode(
            '-',
            $invoiceNumber
        );


        $lastPart = end($parts);


        return is_numeric($lastPart)

            ? (int) $lastPart

            : 0;

    }

}