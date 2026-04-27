<?php

namespace App\Services;

use App\Models\DemandeDoc;
use App\Interfaces\DemandeDocInterface;
use Illuminate\Support\Facades\Auth;

 

class DemandeDocService implements DemandeDocInterface
{
    public function addNewDemandeDoc($data)
    {
        $user = Auth::user();
        $userId = $user->id;
        $data['user_id'] = $userId;
        $data['status'] = 'En attente';
        DemandeDoc::create($data);
        return ['success' => true, 'message' => 'DemandeDoc created successfully'];
    }

    public function getAllDemandeDocs()
    {
        return DemandeDoc::with('user')->get();
    }

    public function getAllDemandeDocsForAuthUser()
    {
        $user = Auth::user();
        $userId = $user->id;
        return DemandeDoc::where('user_id', $userId)->get();
    }
   public function UpdateStatus($status,$id){
        $demandeDoc = DemandeDoc::find($id);
        if (!$demandeDoc) {
            return ['success' => false, 'message' => 'DemandeDoc not found'];
        }
        $demandeDoc->status = $status;
        $demandeDoc->save();
        return ['success' => true, 'message' => 'Status updated successfully'];
   }

}