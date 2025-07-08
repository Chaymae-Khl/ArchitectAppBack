<?php
// app/Services/OfferService.php

namespace App\Services;


use App\Interfaces\OfferServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OfferService 
{   private $offerRepository;

    public function __construct(OfferServiceInterface $offerRepository)
    {
        $this->offerRepository = $offerRepository;
    }

    public function validateOfferData(Request $request)
    {
        return Validator::make($request->all(), [
            'PrestationType' => 'nullable|string',
            'ProjectCategory' => 'nullable|string',
            'ProjectSubCategory' => 'nullable|string',
            'X' => 'nullable|numeric',
            'Y' => 'nullable|numeric',
            'distance' => 'nullable|numeric',
            'Surface' => 'nullable|numeric',
            'Project_Title_prov' => 'nullable|string',
            'Description_projet' => 'nullable|string',
            'surface_prov' => 'nullable|numeric',
            'construction_cost_per_m2' => 'nullable|numeric',
            'Estimation_PROV' => 'nullable|numeric',
            'TVA' => 'nullable|numeric',
            'totaleDevisTTC' => 'nullable|numeric',
            'FraisDiverDisplayInDevis' => 'nullable|boolean',
            'baseCalculeEtude' => 'nullable',
            'Honoraires_etude' => 'nullable|numeric',
            'Taux_honoraires_etude' => 'nullable|numeric',
            'Totale_prov_etude' => 'nullable|numeric',
            'Total_honoraire_etude' => 'nullable|numeric',
            'baseCalculeSuivi' => 'nullable',
            'Honoraires_suivis' => 'nullable|numeric',
            'Taux_honoraires_suivis' => 'nullable|numeric',
            'Totale_prov_suivis' => 'nullable|numeric',
            'Total_honoraire_suivis' => 'nullable|numeric',
            'total_Frais_divers' => 'nullable|numeric',
            'Rabais' => 'nullable|boolean',
            'Taux_Rabais' => 'nullable|numeric',
            'Total_Rabais' => 'nullable|numeric',
            'Delai_devis' => 'nullable|integer',
            'Delai_Prestation' => 'nullable|integer',
            'maitreOuvrageSections' => 'nullable|array',
            'maitreOuvrageSections.*.StatutJuridique' => 'nullable|string',
            'maitreOuvrageSections.*.MaitreOuvrage' => 'nullable|string',
            'maitreOuvrageSections.*.Denomination' => 'nullable|string',
            'maitreOuvrageSections.*.Nom' => 'nullable|string',
            'maitreOuvrageSections.*.Prenom' => 'nullable|string',
            'maitreOuvrageSections.*.CIN' => 'nullable|string',
            'maitreOuvrageSections.*.nationalite' => 'nullable|string',
            'maitreOuvrageSections.*.Tel' => 'nullable|string',
            'maitreOuvrageSections.*.Watsp' => 'nullable|string',
            'maitreOuvrageSections.*.Addresse' => 'nullable|string',
            'maitreOuvrageSections.*.Email' => 'nullable|email',
            'maitreOuvrageSections.*.RC' => 'nullable|string',
            'maitreOuvrageSections.*.ICE' => 'nullable|string',
            'foncierSections' => 'nullable|array',
            'foncierSections.*.StatutFancier' => 'nullable|string',
            'foncierSections.*.RegimeFancier' => 'nullable|string',
            'foncierSections.*.Num_ordre' => 'nullable|string',
            'foncierSections.*.G_Numero' => 'nullable|string',
            'foncierSections.*.Indice' => 'nullable|string',
            'foncierSections.*.Num_cahier' => 'nullable|string',
            'foncierSections.*.Num_Journal' => 'nullable|string',
            'foncierSections.*.NI_Numero' => 'nullable|string',
            'foncierSections.*.Region' => 'nullable|string',
            'foncierSections.*.Perfecture_Province' => 'nullable|string',
            'foncierSections.*.Commune' => 'nullable|string',
            'foncierSections.*.Adresse' => 'nullable|string',
            'designations' => 'nullable|array',
            'designations.*.label' => 'nullable|string',
            'designations.*.taux' => 'nullable|numeric',
            'designations.*.cout' => 'nullable|numeric',
            'phase_suivis' => 'nullable|array',
            'phase_suivis.*.label' => 'nullable|string',
            'phase_suivis.*.taux' => 'nullable|numeric',
            'phase_suivis.*.cout' => 'nullable|numeric',
            'phase_suivis.*.sortie' => 'nullable|integer',
            'phase_suivis.*.total' => 'nullable|numeric',
            'divers' => 'nullable|array',
            'divers.*.label' => 'nullable|string',
            'divers.*.valuediv' => 'nullable|numeric',
            'conditions' => 'nullable|array',
            'conditions.*.label' => 'nullable|string',
            'conditions.*.Description' => 'nullable|string',
        ]);
    }

    public function getAllOffers()
    {
        return $this->offerRepository->getAllOffers();
    }

    public function getOfferById($id)
    {
        return $this->offerRepository->getOfferById($id);
    }

    public function createOffer(array $data)
    {
        return $this->offerRepository->createOffer($data);
    }

    public function updateOffer($id, array $data)
    {
        return $this->offerRepository->updateOffer($id, $data);
    }

    public function deleteOffer($id)
    {
        return $this->offerRepository->deleteOffer($id);
    }

    public function updateOfferPdf($id, $file)
    {
        return $this->offerRepository->updateOfferPdf($id, $file);
    }

    public function updateLegalizedPdf($id, $file)
    {
        return $this->offerRepository->updateLegalizedPdf($id, $file);
    }
}