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
        return DemandeDoc::all();
    }

    public function getAllDemandeDocsForAuthUser()
    {
        $user = Auth::user();
        $userId = $user->id;
        return DemandeDoc::where('user_id', $userId)->get();
    }
   
}