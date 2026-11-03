<?php

namespace App\Services;

use App\Models\OfferPublic;
use App\Models\MaitreOuvrageSection;
use App\Models\FoncierSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Contracts\Validation\Validator as ValidatorContract;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use App\Interfaces\OfferPublicInterface;
use App\Http\Requests\CreateOfferPublicRequest;
use App\Http\Requests\UpdateOfferPublicRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

class OfferPublicService {
    
    /**
     * Create a new public offer with all related data and files
     */
    public function create(CreateOfferPublicRequest $request): OfferPublic
    {
        return DB::transaction(function () use ($request) {
            Log::info('Starting offer creation transaction', ['request' => $request->all()]);
            
            // 1. Prepare basic data
            $data = $this->prepareOfferData($request);
            
            // 2. Create the offer first to get the ID
            $offer = OfferPublic::create($data);
            Log::info('Offer created with ID: ' . $offer->id);
            
            // 3. Handle ZIP file first (before other files)
            if ($request->hasFile('Docs_appel_offre_zip')) {
                $zipPath = $this->storeOfferDocument($request->file('Docs_appel_offre_zip'), $offer, 'zip');
                $data['Docs_appel_offre_zip'] = $zipPath;
                $offer->update(['Docs_appel_offre_zip' => $zipPath]);
            }
            
            // 4. Handle regular documents
            $documentsData = $this->handleFiles($request, $offer);
            
            // 5. Update the offer with documents data
            if (!empty($documentsData)) {
                $offer->update(['documents' => $documentsData]);
            }
            
            // 6. Handle relationships
            $this->handleMaitreOuvrageSections($offer, $request);
            $this->handleFoncierSections($offer, $request);
            
            // 7. Load relationships for response
            $offer->load(['maitreOuvrageSections', 'foncierSections']);
            
            return $offer;
        });
    }

    /**
     * Update an existing public offer
     */
    public function update(OfferPublic $offer, UpdateOfferPublicRequest $request): OfferPublic
    {
        return DB::transaction(function () use ($offer, $request) {
            // 1. Prepare basic data
            $data = $this->prepareOfferData($request);
            
            // 2. Handle ZIP file
            if ($request->hasFile('Docs_appel_offre_zip')) {
                // Delete old zip file if exists
                if ($offer->Docs_appel_offre_zip) {
                    $this->deleteOfferDocument($offer->Docs_appel_offre_zip);
                }
                $zipPath = $this->storeOfferDocument($request->file('Docs_appel_offre_zip'), $offer, 'zip');
                $data['Docs_appel_offre_zip'] = $zipPath;
            }
            
            // 3. Handle regular documents
            $existingDocuments = $offer->documents ?? [];
            $newDocuments = $this->handleFiles($request, $offer);
            
            // Merge existing documents with new ones
            $mergedDocuments = array_merge($existingDocuments, $newDocuments);
            if (!empty($mergedDocuments)) {
                $data['documents'] = $mergedDocuments;
            }
            
            // 4. Update the offer
            $offer->update($data);
            
            // 5. Handle relationships
            $this->handleMaitreOuvrageSections($offer, $request, true);
            $this->handleFoncierSections($offer, $request, true);
            
            // 6. Load relationships for response
            $offer->load(['maitreOuvrageSections', 'foncierSections']);
            
            return $offer;
        });
    }

    /**
     * Prepare offer data from request
     */
    private function prepareOfferData($request): array
    {
        $data = $request->only([
            'mode_passation',
            'prestation_type',
            'ProjectCategory',
            'ProjectSubCategory',
            
            'project_title_prov',
            'description_projet',
            'surface_prov',
            'budget',
            'budget_TVA',
            'budget_TTC',
            'estimation_Architecte_HT',
            'estimation_Architecte_TVA',
            'estimation_Architecte_TTC',
            'resultat_concours',
            'classement',
            'montant_Prime',
            'honoraires_proposes',
            'RIB',
            'statutOffer',
            'total_frais_divers',
            'totaleDevis',
            'TVA',
            'estimation_TVA',
            'estimation_prov_TTC',
            'totaleDevisTTC',
            'delai_devis',
            'delai_prestation',
            'FraisDiverDisplayInDevis',
            'taux_prestation',
            'cout_prestation',
            'Num_appel_offre',
            'Objet_appel_offre',
            'Date_lancement',
            'Date_ouverture_plis',
            'Docs_appel_offre_zip',
            'tableau_honoraires'
        ]);
if ($request->filled('tableau_honoraires')) {
    $data['tableau_honoraires'] = json_decode(
        $request->input('tableau_honoraires'),
        true
    );
} else {
    $data['tableau_honoraires'] = [];
}
        // Ensure numeric values are properly formatted
        $numericFields = [
             'surface_prov',
            'budget', 'budget_TVA', 'budget_TTC',
            'estimation_Architecte_HT', 'estimation_Architecte_TVA', 'estimation_Architecte_TTC',
            'montant_Prime', 'honoraires_proposes',
            'total_frais_divers', 'totaleDevis', 'TVA',
            'estimation_TVA', 'estimation_prov_TTC', 'totaleDevisTTC',
            'taux_prestation', 'cout_prestation'
        ];

        foreach ($numericFields as $field) {
            if (isset($data[$field]) && $data[$field] !== null) {
                $data[$field] = (float) $data[$field];
            } else {
                $data[$field] = 0;
            }
        }

        return $data;
    }

    /**
     * Handle file uploads with custom directory structure
     */
    private function handleFiles($request, OfferPublic $offer): array
    {
        $documentsData = [];
        $documentsJson = $request->input('documents');
        
        // Parse documents JSON - this contains document names entered by user
        $documentMetadata = [];
        if ($documentsJson) {
            $documentMetadata = json_decode($documentsJson, true) ?? [];
        }

        // Handle file uploads
        if ($request->hasFile('documents_files')) {
            $files = $request->file('documents_files');
            
            // Make sure files is an array
            if (!is_array($files)) {
                $files = [$files];
            }

            foreach ($files as $index => $file) {
                try {
                    if (!$file->isValid()) {
                        Log::warning('Invalid file at index ' . $index);
                        continue;
                    }
                    
                    // Get the document name from metadata (user entered name)
                    // Use the index to match with metadata
                    $documentName = $documentMetadata[$index]['document_name'] ?? 
                                   pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    
                    $fileName = $file->getClientOriginalName();
                    $fileSize = $file->getSize();
                    $fileType = $file->getMimeType();
                    $storedPath = $this->storeOfferDocument($file, $offer);
                    
                    $documentsData[] = [
                        'document_name' => $documentName, // User-entered name
                        'file_path' => $storedPath,
                        'file_url' => asset($storedPath),
                        'original_file_name' => $fileName, // Original filename
                        'file_size' => $fileSize,
                        'file_type' => $fileType,
                        'uploaded_at' => now()->toISOString(),
                    ];
                    
                    Log::info('File uploaded: ' . $fileName . ' as "' . $documentName . '" at path: ' . $storedPath);
                } catch (\Exception $e) {
                    Log::error('File upload failed for index ' . $index . ': ' . $e->getMessage());
                }
            }
        }

        return $documentsData;
    }

    /**
     * Store an offer document in the custom directory structure
     */
    private function storeOfferDocument(UploadedFile $file, OfferPublic $offer, string $type = 'document'): string
    {
        // Get the offer ID and format it for the folder name
        $offerId = $offer->id;
        $offerReference = $offer->offerPublic_id ?? "OFFER-{$offerId}";
        
        // Clean the offer reference for folder name (remove special characters)
        $folderName = preg_replace('/[^A-Za-z0-9\-]/', '_', $offerReference);
        
        // Define the destination path in public directory
        $destination = public_path("documents/public_offers/{$folderName}");
        
        // Create directory if it doesn't exist
        if (!File::exists($destination)) {
            File::makeDirectory($destination, 0755, true, true);
            Log::info('Created directory: ' . $destination);
        }
        
        // Generate unique filename with timestamp and original name
        $timestamp = now()->format('Ymd_His');
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $filename = $timestamp . '_' . uniqid() . '_' . $this->sanitizeFilename($originalName) . '.' . $extension;
        
        // Move the file to the destination
        $file->move($destination, $filename);
        
        // Return the relative path from public directory
        return "documents/public_offers/{$folderName}/{$filename}";
    }

    /**
     * Sanitize filename to remove special characters
     */
    private function sanitizeFilename(string $filename): string
    {
        // Remove special characters and replace spaces with underscores
        $filename = preg_replace('/[^A-Za-z0-9\-_]/', '_', $filename);
        // Remove multiple underscores
        $filename = preg_replace('/_{2,}/', '_', $filename);
        return $filename;
    }

    /**
     * Delete an offer document
     */
    private function deleteOfferDocument(string $filePath): void
    {
        $fullPath = public_path($filePath);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
            Log::info('Deleted file: ' . $fullPath);
        }
    }

    /**
     * Handle Maitre Ouvrage Sections
     */
    private function handleMaitreOuvrageSections(OfferPublic $offer, $request, bool $isUpdate = false): void
    {
        $sectionsJson = $request->input('maitreOuvrageSections');
        if (!$sectionsJson) {
            return;
        }

        $sections = json_decode($sectionsJson, true) ?? [];
        
        if ($isUpdate) {
            // Get current section IDs
            $currentSectionIds = $offer->maitreOuvrageSections->pluck('id')->toArray();
            
            // Process new sections
            $newSectionIds = [];
            foreach ($sections as $sectionData) {
                $section = $this->createOrUpdateMaitreOuvrageSection($sectionData);
                $newSectionIds[] = $section->id;
            }
            
            // Get the IDs of sections that were removed
            $removedSectionIds = array_diff($currentSectionIds, $newSectionIds);
            
            // Detach all sections and attach only the new ones
            $offer->maitreOuvrageSections()->sync($newSectionIds);
            
            // Clean up orphaned sections
            if (!empty($removedSectionIds)) {
                foreach ($removedSectionIds as $id) {
                    $section = MaitreOuvrageSection::find($id);
                    if ($section && $section->offers()->count() === 0) {
                        $section->delete();
                    }
                }
            }
        } else {
            // For create, just attach all sections
            foreach ($sections as $sectionData) {
                $section = $this->createOrUpdateMaitreOuvrageSection($sectionData);
                $offer->maitreOuvrageSections()->attach($section->id);
            }
        }
    }

    /**
     * Create or update a Maitre Ouvrage Section
     */
    private function createOrUpdateMaitreOuvrageSection(array $data): MaitreOuvrageSection
    {
        $sectionData = [
            'statut_juridique' => $data['statut_juridique'] ?? null,
            'maitre_ouvrage' => $data['maitre_ouvrage'] ?? null,
            'denomination' => $data['denomination'] ?? null,
            'nom' => $data['nom'] ?? null,
            'prenom' => $data['prenom'] ?? null,
            'cin' => $data['cin'] ?? null,
            'nationalite' => $data['nationalite'] ?? null,
            'tel' => $data['tel'] ?? null,
            'Watsp' => $data['Watsp'] ?? null,
            'addresse' => $data['addresse'] ?? null,
            'email' => $data['email'] ?? null,
            'rc' => $data['rc'] ?? null,
            'ice' => $data['ice'] ?? null,
            'plan_comptable_id' => $data['plan_comptable_id'] ?? null,
        ];

        if (isset($data['id']) && $data['id']) {
            $section = MaitreOuvrageSection::find($data['id']);
            if ($section) {
                $section->update($sectionData);
                return $section;
            }
        }

        return MaitreOuvrageSection::create($sectionData);
    }

    /**
     * Handle Foncier Sections
     */
    private function handleFoncierSections(OfferPublic $offer, $request, bool $isUpdate = false): void
    {
        $sectionsJson = $request->input('foncierSections');
        if (!$sectionsJson) {
            return;
        }

        $sections = json_decode($sectionsJson, true) ?? [];
        
        if ($isUpdate) {
            $offer->foncierSections()->delete();
        }
        
        foreach ($sections as $sectionData) {
            $sectionData['offer_public_id'] = $offer->id;
            
            $section = new FoncierSection([
                'statut_fancier' => $sectionData['statut_fancier'] ?? null,
                'RegimeFancier' => $sectionData['RegimeFancier'] ?? null,
                'Num_ordre' => $sectionData['Num_ordre'] ?? null,
                'g_numero' => $sectionData['g_numero'] ?? null,
                'indice' => $sectionData['indice'] ?? null,
                'num_cahier' => $sectionData['num_cahier'] ?? null,
                'num_journal' => $sectionData['num_journal'] ?? null,
                'ni_numero' => $sectionData['ni_numero'] ?? null,
                'region' => $sectionData['region'] ?? null,
                'perfecture_province' => $sectionData['perfecture_province'] ?? null,
                'commune' => $sectionData['commune'] ?? null,
                'adresse' => $sectionData['adresse'] ?? null,
                'x'=> $sectionData['x'] ?? null,
                'y'=> $sectionData['y'] ?? null,
                'distance'=> $sectionData['distance'] ?? null,
                'surface'=> $sectionData['surface'] ?? null,
            ]);
            
            $offer->foncierSections()->save($section);
        }
    }

    /**
     * Delete an offer and all its related data including files
     */
    public function delete(OfferPublic $offer): bool
    {
        return DB::transaction(function () use ($offer) {
            // Delete ZIP file
            if ($offer->Docs_appel_offre_zip) {
                $this->deleteOfferDocument($offer->Docs_appel_offre_zip);
            }
            
            // Delete related sections
            $offer->foncierSections()->delete();
            
            // Detach maitre ouvrage sections
            $offer->maitreOuvrageSections()->detach();
            
            // Delete stored files and their directories
            if ($offer->documents) {
                foreach ($offer->documents as $document) {
                    if (isset($document['file_path'])) {
                        $this->deleteOfferDocument($document['file_path']);
                    }
                }
                
                // Try to remove the offer's document directory if empty
                $offerReference = $offer->offerPublic_id ?? "OFFER-{$offer->id}";
                $folderName = preg_replace('/[^A-Za-z0-9\-]/', '_', $offerReference);
                $directoryPath = public_path("documents/public_offers/{$folderName}");
                
                if (File::exists($directoryPath)) {
                    $files = File::files($directoryPath);
                    if (empty($files)) {
                        File::deleteDirectory($directoryPath);
                        Log::info('Removed empty directory: ' . $directoryPath);
                    }
                }
            }
            
            return $offer->delete();
        });
    }

    /**
     * Get the file path for a document
     */
    public function getDocumentPath(string $filePath): string
    {
        return public_path($filePath);
    }

    /**
     * Check if a document exists
     */
    public function documentExists(string $filePath): bool
    {
        return File::exists(public_path($filePath));
    }

    /**
     * Get offer by ID with relations
     */
    public function getOfferPublicById($id)
    {
        return OfferPublic::with([
            'maitreOuvrageSections',
            'foncierSections' 
        ])->findOrFail($id);
    }

  public function updateStatutOfferPub($id, $statut)
    {
        $offer = OfferPublic::findOrFail($id);
        $offer->statutOffer = $statut;
        $offer->save();

        return $offer;
    }

}