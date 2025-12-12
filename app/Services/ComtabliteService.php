<?php
namespace App\Services;

use App\Interfaces\ComptabiliteInterface;
use App\Models\Project;
 use App\Models\Facture;
 use App\Models\Offer;

 use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ComtabliteService implements ComptabiliteInterface
{
   public function getProjectDetails($projectId)
    {
        $project = Project::with([
            'offer.maitreOuvrageSections',
            'offer.designations',
            'offer.phaseSuivis',
            'offer.divers'  
        ])->findOrFail($projectId);

        return $this->formatProjectDetails($project);
    }

    private function formatProjectDetails($project)
    {
        $offer = $project->offer;
        
        return [
            'maitre_ouvrages' => $this->getMaitreOuvrages($offer),
            'numero_offre' => $offer->offer_id ?? null,
            'offre_id' => $offer->id ?? null,
            'TVA' => $offer->TVA ?? null,
            'totale_devis_ttc' => $offer->totaleDevisTTC ?? null,
            'taux_rabais' => $offer->taux_rabais ?? null,
            'rabais'=> $offer->rabais ?? null,
            'total_rabais' => $offer->total_rabais ?? null,
            'numero_projet' => $project->project_id_format ?? null,
            'designations' => $this->getDesignations($offer),
            'phase_suivis' => $this->getPhaseSuivis($offer),
            'Divers' => $this->getDivers($offer)
        ];
    }

    private function getMaitreOuvrages($offer)
    {
        if (!$offer->maitreOuvrageSections || $offer->maitreOuvrageSections->isEmpty()) {
            return null;
        }

        return $offer->maitreOuvrageSections->map(function ($maitreOuvrage) {
            return [
              
                'maitre_ouvrage' => $maitreOuvrage->maitre_ouvrage,
                'cin' => $maitreOuvrage->cin,
                'rc' => $maitreOuvrage->rc,
                'ice' => $maitreOuvrage->ice,
                'denomination' => $maitreOuvrage->denomination,
                'nom' => $maitreOuvrage->nom,
                'prenom' => $maitreOuvrage->prenom,
            
            ];
        });
    }

    private function getDesignations($offer)
    {
        if (!$offer->designations || $offer->designations->isEmpty()) {
            return [];
        }

        return $offer->designations->map(function ($designation) {
            return [
                'label' => $designation->label,
                'taux' => $designation->taux,
                'cout' => $designation->cout,
                'CoutAfterRabais' => $designation->CoutAfterRabais,
            ];
        });
    }
 private function getDivers($offer)
    {
        if (!$offer->divers || $offer->divers->isEmpty()) {
            return [];
        }

        return $offer->divers->map(function ($divers) {
            return [
                'label' => $divers->label,
                'valuediv' => $divers->valuediv,
                'CoutAfterRabais' => $divers->CoutAfterRabais,
                 
            ];
        });
    }

       
   
    private function getPhaseSuivis($offer)
    {
        if (!$offer->phaseSuivis || $offer->phaseSuivis->isEmpty()) {
            return [];
        }

        return $offer->phaseSuivis->map(function ($phaseSuivi) {
            return [
                'label' => $phaseSuivi->label,
                'sortie' => $phaseSuivi->sortie,
                'taux' => $phaseSuivi->taux,
                'cout' => $phaseSuivi->cout,
                'total' => $phaseSuivi->total,
                'CoutAfterRabais' => $phaseSuivi->CoutAfterRabais,

            ];
        });
    }

    private function getPhaseEtude($offer)
    {
        // Since designations represent the "phase étude", we return them here
        if (!$offer->designations || $offer->designations->isEmpty()) {
            return [];
        }

        return $offer->designations->map(function ($designation) {
            return [
                'label' => $designation->label,
                'taux' => $designation->taux,
                'cout' => $designation->cout,
                'CoutAfterRabais' => $designation->CoutAfterRabais,

            ];
        });
    }
    


    //Factures methods

     public function createFacture(array $data): Facture
    {
        return DB::transaction(function () use ($data) {
            // Generate invoice number
          $offerId = $data['Offer_id'] ?? null;
$numeroFacture = Facture::generateInvoiceNumber($offerId);

            
            $facture = Facture::create([
                'numero_facture' => $numeroFacture,
                'Offer_id' => $data['Offer_id'] ?? null,
                'MO_id' => $data['MO_id'] ?? null,
                'type_facture' => $data['type_facture'],
                'montant_ht' => $data['montant_ht'],
                'taux_tva' => $data['taux_tva'],
                'montant_tva' => $data['montant_tva'],
                'montant_ttc' => $data['montant_ttc'],
                'reste_a_facturer' => $data['reste_a_facturer'],
                'date_facturation' => now(),
                'statut' => $data['statut'],
                'phases_selectionnees' => $data['phases_selectionnees']?? null,
                'articles_selectionnees' => $data['articles_selectionnees'] ?? null,
                'StatusArchitecte' => $data['StatusArchitecte'] ?? null,
                'Mode_Paiement' => $data['Mode_Paiement'] ?? null,  
                'UploadedFile' => $data['UploadedFile'] ?? null,
                'Remarque' => $data['Remarque'] ?? null,
            ]);

            

            return $facture;
        });
    }

    /**
     * Save PDF path for invoice
     */
     public function saveFacturePDF(int $factureId, string $pdfBase64, string $fileName): bool
    {
        try {
            $facture = Facture::findOrFail($factureId);
            
            // Decode base64 PDF
            $pdfContent = base64_decode($pdfBase64);
            
            // Create directory path
            $directory = "factures/{$facture->numero_facture}";
            
            // Ensure directory exists
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory, 0755, true);
            }
            
            // Generate unique filename
            $uniqueFileName = 'facture_' . $facture->numero_facture . '_' . time() . '.pdf';
            $filePath = "{$directory}/{$uniqueFileName}";
            
            // Save PDF to storage
            Storage::disk('public')->put($filePath, $pdfContent);
            
            // Update facture with PDF path
            $facture->chemin_pdf = $filePath;
            $facture->save();
            
            return true;
            
        } catch (\Exception $e) {
            \Log::error('Error saving facture PDF: ' . $e->getMessage());
            return false;
        }
    }

    

    /**
     * Get invoice by ID with offer relationship
     */
    public function getFactureWithOffer(int $id): ?Facture
    {
        return Facture::with('offer')->find($id);
    }

    /**
     * Get all invoices for a project
     */
    public function getFacturesByOffer(int $offerId)
    {
        return Facture::where('Offer_id', $offerId)
            ->orderBy('created_at', 'desc')
            ->get();
    }
public function getFactures()
{
    return Facture::orderBy('created_at', 'desc')->get();
}
    public function getFacturesById(int $id): ?Facture
    {
        return Facture::find($id);
    }
public function getFactureNotPaid()
{
    return Facture::where('statut', 'Impayée')
        ->get([
            'id',
            'numero_facture',
            'montant_ht',
            'montant_tva',
            'montant_ttc',
            'reste_a_facturer',
            'date_facturation',
            'statut'
        ]);
}
}