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
            
            // 3. Handle files with the offer ID
            $documentsData = $this->handleFiles($request, $offer);
            
            // 4. Update the offer with documents data
            if (!empty($documentsData)) {
                $offer->update(['documents' => $documentsData]);
            }
            
            // 5. Handle relationships
            $this->handleMaitreOuvrageSections($offer, $request);
            $this->handleFoncierSections($offer, $request);
            
            // 6. Load relationships for response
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
            
            // 2. Handle files - merge with existing documents
            $existingDocuments = $offer->documents ?? [];
            $newDocuments = $this->handleFiles($request, $offer);
            
            // Merge existing documents with new ones
            $mergedDocuments = array_merge($existingDocuments, $newDocuments);
            if (!empty($mergedDocuments)) {
                $data['documents'] = $mergedDocuments;
            }
            
            // 3. Update the offer
            $offer->update($data);
            
            // 4. Handle relationships (sync or replace)
            $this->handleMaitreOuvrageSections($offer, $request, true);
            $this->handleFoncierSections($offer, $request, true);
            
            // 5. Load relationships for response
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
            'x',
            'y',
            'distance',
            'surface',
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
        ]);

        // Ensure numeric values are properly formatted
        $numericFields = [
            'x', 'y', 'distance', 'surface', 'surface_prov',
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
        
        // Parse documents JSON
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
                    
                    // Store file using the custom method
                   $fileName = $file->getClientOriginalName();
                   $fileSize = $file->getSize();
                   $fileType = $file->getMimeType();
                   $storedPath = $this->storeOfferDocument($file, $offer);

                    // Extract the document name from the stored path
                    $documentName = $metadata['document_name'] ?? pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    
                    $documentsData[] = [
                        'document_name' => $documentName,
                        'file_path' => $storedPath,
                        'file_url' => asset($storedPath),
                        'file_name' => $fileName,
                        'file_size' => $fileSize,
                        'file_type' => $fileType,
                        'uploaded_at' => now()->toISOString(),
                    ];
                    
                    Log::info('File uploaded: ' . $file->getClientOriginalName() . ' at path: ' . $storedPath);
                } catch (\Exception $e) {
                    Log::error('File upload failed for index ' . $index . ': ' . $e->getMessage());
                }
            }
        }

        return $documentsData;
    }

    /**
     * Store an offer document in the custom directory structure
     * 
     * @param UploadedFile $file
     * @param OfferPublic $offer
     * @return string The relative path to the stored file
     */
    private function storeOfferDocument(UploadedFile $file, OfferPublic $offer): string
    {
        // Get the offer ID and format it for the folder name
        $offerId = $offer->id;
        $offerReference = $offer->offerPublic_id ?? "OFFER-{$offerId}";
        
        // Clean the offer reference for folder name (remove special characters)
        $folderName = preg_replace('/[^A-Za-z0-9\-]/', '_', $offerReference);
        
        // Define the destination path in public directory
        $destination = public_path("documents/offers/{$folderName}");
        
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
        return "documents/offers/{$folderName}/{$filename}";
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
        
        // Clean up orphaned sections (optional - be careful with this)
        // You might want to keep orphaned sections for historical data
        if (!empty($removedSectionIds)) {
            // Only delete if they are not associated with any other offer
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
          // Map frontend field names to database column names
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

    // Check if we have an existing section by ID
    if (isset($data['id']) && $data['id']) {
        // Find the existing section
        $section = MaitreOuvrageSection::find($data['id']);
        if ($section) {
            // Update the section (though all fields should be the same)
            $section->update($sectionData);
            return $section;
        }
    }

    // Create a new section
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
            // Delete existing foncier sections
            $offer->foncierSections()->delete();
        }
        
        // Create new sections
        foreach ($sections as $sectionData) {
            $sectionData['offer_public_id'] = $offer->id;
            
            // Map field names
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
            // Delete related sections
            $offer->foncierSections()->delete();
            
            // Detach maitre ouvrage sections (optional: delete orphaned)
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
                $directoryPath = public_path("documents/offers/{$folderName}");
                
                if (File::exists($directoryPath)) {
                    // Check if directory is empty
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
     * Delete a specific document file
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
     public function getOfferPublicById($id)
    {
        return OfferPublic::with([
            'maitreOuvrageSections',
            'foncierSections' 
        ])->findOrFail($id);
    }
}