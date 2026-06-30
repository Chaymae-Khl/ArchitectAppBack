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
            Log::info('Starting offer creation transaction');
            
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
                    $storedPath = $this->storeOfferDocument($file, $offer);
                    
                    // Get metadata from JSON or create default
                    $metadata = isset($documentMetadata[$index]) ? $documentMetadata[$index] : [];
                    
                    // Extract the document name from the stored path
                    $documentName = $metadata['document_name'] ?? pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    
                    $documentsData[] = [
                        'document_name' => $documentName,
                        'file_path' => $storedPath,
                        'file_url' => asset($storedPath),
                        'file_name' => $file->getClientOriginalName(),
                        'file_size' => $file->getSize(),
                        'file_type' => $file->getMimeType(),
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
            
            // Sync: detach removed sections, attach new ones
            $offer->maitreOuvrageSections()->sync($newSectionIds);
            
            // Clean up orphaned sections (optional)
            $orphanedIds = array_diff($currentSectionIds, $newSectionIds);
            if (!empty($orphanedIds)) {
                MaitreOuvrageSection::whereIn('id', $orphanedIds)->delete();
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
            'StatutJuridique' => $data['StatutJuridique'] ?? null,
            'MaitreOuvrage' => $data['MaitreOuvrage'] ?? null,
            'Denomination' => $data['Denomination'] ?? null,
            'Nom' => $data['Nom'] ?? null,
            'Prenom' => $data['Prenom'] ?? null,
            'CIN' => $data['CIN'] ?? null,
            'nationalite' => $data['nationalite'] ?? null,
            'Tel' => $data['Tel'] ?? null,
            'Watsp' => $data['Watsp'] ?? null,
            'Addresse' => $data['Addresse'] ?? null,
            'Email' => $data['Email'] ?? null,
            'RC' => $data['RC'] ?? null,
            'ICE' => $data['ICE'] ?? null,
            'plan_comptable_id' => $data['plan_comptable_id'] ?? null,
        ];

        // Check if we have an existing section by ID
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
            // Delete existing foncier sections
            $offer->foncierSections()->delete();
        }
        
        // Create new sections
        foreach ($sections as $sectionData) {
            $sectionData['offer_public_id'] = $offer->id;
            
            // Map field names
            $section = new FoncierSection([
                'StatutFancier' => $sectionData['StatutFancier'] ?? null,
                'RegimeFancier' => $sectionData['RegimeFancier'] ?? null,
                'Num_ordre' => $sectionData['Num_ordre'] ?? null,
                'G_Numero' => $sectionData['G_Numero'] ?? null,
                'Indice' => $sectionData['Indice'] ?? null,
                'Num_cahier' => $sectionData['Num_cahier'] ?? null,
                'Num_Journal' => $sectionData['Num_Journal'] ?? null,
                'NI_Numero' => $sectionData['NI_Numero'] ?? null,
                'Region' => $sectionData['Region'] ?? null,
                'Perfecture_Province' => $sectionData['Perfecture_Province'] ?? null,
                'Commune' => $sectionData['Commune'] ?? null,
                'Adresse' => $sectionData['Adresse'] ?? null,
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
}