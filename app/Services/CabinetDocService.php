<?php

namespace App\Services;
 
use Illuminate\Support\Collection;
use App\Interfaces\CabinetDocInterface;
use App\Models\CabinetDoc;
use App\Models\ModeleDocCategorie;
use App\Models\ModeleDocDocuments;

 use Illuminate\Support\Facades\File;


class CabinetDocService implements CabinetDocInterface
{
        public function createcabinetDoc(array $data){
            return CabinetDoc::create($data);
            }
            public function getAllCabinetDocs()
            {
                return CabinetDoc::orderBy('created_at', 'desc')->get();
            }
            public function deleteCabinetDoc($id)
            {
                $cabinetDoc = CabinetDoc::find($id);
                if (!$cabinetDoc) {
                    return false;
                }
                // Delete the file from storage
                if ($cabinetDoc->file_path) {
                    $this->deleteDocumentIfExists($cabinetDoc->file_path);
                }
                return $cabinetDoc->delete();
            }
          public function getCabinetDocById($id)
            {
                return CabinetDoc::find($id);
            }
private function deleteDocumentIfExists($path)
{
    $fullPath = public_path($path);

    if (File::exists($fullPath)) {
        File::delete($fullPath);
    }
}

//ModeleDocCategorie
public function createModeleDocCategorie(array $data){
    return ModeleDocCategorie::create($data);
}
public function createModeleDoc(array $data){
    return ModeleDocDocuments::create($data);
}
public function getAllModeleDocCategories()
{
    return ModeleDocCategorie::with('files')->get();
}
public function deleteModeleDocCategorie($id)
{
    $categorie = ModeleDocCategorie::find($id);
    if (!$categorie) {
        return false;
    }
    return $categorie->delete();

}
public function getModeleDocCategorieById($id)
{
    return ModeleDocCategorie::find($id);
 
}
public function deleteModeleDoc($id)
{
    $doc = ModeleDocDocuments::find($id);
    if (!$doc) {
        return false;
    }
    return $doc->delete();

}
}