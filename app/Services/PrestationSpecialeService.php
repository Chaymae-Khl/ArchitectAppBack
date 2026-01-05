<?php

namespace App\Services;

use App\Interfaces\PrestationSpecialeInterface;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Collection;
use App\Models\PrestationSpeciale;
use Illuminate\Http\UploadedFile;

class PrestationSpecialeService implements PrestationSpecialeInterface
{


      public function getAllPrestationSpeciale(): Collection
    {
        return PrestationSpeciale::with(['maitreOuvrage'])->orderBy('created_at', 'desc')->get();
    }


     public function createPrestationSpeciale(array $data,UploadedFile $FileAttachement = null): PrestationSpeciale
    {
        $prestation= PrestationSpeciale::create($data);
 
    // Store facture file if provided
    if ($FileAttachement) {
        $FileInfo = $this->storeAttachementPdfFile($prestation, $FileAttachement);
        $prestation->update(['FileAttachement' => $FileInfo['filepath']]);
    }
  
    
    return $prestation->fresh(); // Return refreshed instance with file names
}

     private function storeAttachementPdfFile(PrestationSpeciale $prestation, UploadedFile $file): array
{
    $directory = 'documents/PrestationSpecialeFiles/' . $prestation->id;

    // Ensure directory exists
    if (!file_exists(public_path($directory))) {
        mkdir(public_path($directory), 0777, true);
    }

    // Define a single fixed filename
    $filename = 'Prestaion_Spéciale_Attachement-' . $prestation->id . '.' . $file->getClientOriginalExtension();
    $filepath = $directory . '/' . $filename;

    // 🔥 Delete old file if exists
    // Check the same field you're updating
    if (!empty($prestation->FileAttachement)) {
        $oldPath = public_path($prestation->FileAttachement);
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }
    }

    // Move (overwrite)
    $file->move(public_path($directory), $filename);

    return [
        'filepath' => $filepath,
    ];
}
}