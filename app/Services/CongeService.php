<?php

namespace App\Services;

use App\Interfaces\CongeInterface;
 use App\Models\Conge;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;

class CongeService implements CongeInterface
{
    
    public function addNewConge(array $data)
    {
        try {
            $user = Auth::user();
            $userId = $user->id;
             $congeData = [
                'type_conge' => $data['type_conge'],
                'date_debut' => $data['date_debut'] ?? null,
                'nombre_jours' => $data['nombre_jours'] ?? null,
                'date_fin' => $data['date_fin'] ?? null,
                'status' => $data['status'] ?? null,
                'Description' => $data['Description'] ?? null,
                'user_id' => $userId
            ];

            // Handle file uploads
            $fileFields = [
                'JustifMaladie' => 'documents/employees/CongeDocs/JustifMaladie',
             ];

            foreach ($fileFields as $field => $path) {
                if (isset($data[$field]) && $data[$field] instanceof \Illuminate\Http\UploadedFile) {
                    $file = $data[$field];
                    $fileName = $file->getClientOriginalName();
                    $fileUserId = $userId;

                    $file->move(public_path($path . '/' . $fileUserId), $fileName);
                    $congeData[$field] = $path . '/' . $fileUserId . '/' . $fileName;
                }
            }

            $conge = Conge::create($congeData);

            return [
                'success' => true,
                'message' => '✅ conge created successfully',
                'Conge' => $conge
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => '❌ Error creating task',
                'error' => $e->getMessage()
            ];
        }
    }
 public function getAllConges()
{
    return Conge::with('user:id,name')->get();
}

 public function getMyConges()
{
    try {
        $userId = Auth::id(); // cleaner than Auth::user()->id

        $conges = Conge::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return [
            'success' => true,
            'Conge' => $conges
        ];

    } catch (\Exception $e) {
        return [
            'success' => false,
            'message' => '❌ Error fetching congés',
            'error' => $e->getMessage()
        ];
    }
}
 
public function uploadSignedCongeDocument($file, $userId, $congeId)
{
    $path = 'documents/employees/CongeDocs/CongeDocument';
    $fileName = $file->getClientOriginalName();

    $file->move(public_path($path . '/' . $userId), $fileName);

    $conge = Conge::find($congeId);
    if ($conge) {
        $conge->CongeDocument = $path . '/' . $userId . '/' . $fileName;
        $conge->save();
        return [
            'success' => true,
            'file_path' => $conge->CongeDocument
        ];
    }

    return [
        'success' => false,
        'message' => 'Conge not found'
    ];
}

    public function deleteConge(int $congeId)
    {
    $conge = Conge::findOrFail($congeId);
    $conge->delete();
    }

       public function validateConge($congeId,$status)
{
    $conge = Conge::findOrFail($congeId);

    $conge->update([
        'status' => $status
    ]);

    return $conge;
}
  public function AnnulerConge($congeId)
{
    $conge = Conge::findOrFail($congeId);

    $conge->update([
        'status' => 'Annulé'
    ]);

    return $conge;
}

public function getCongesForPlanning()
{
    return Conge::select('id', 'user_id', 'date_debut', 'date_fin')
        ->where('status', 'Validé')
        ->with('user:id,name')
        ->get();
}

public function getCongesForUser(int $userId)
{
    return Conge::select('id', 'user_id', 'date_debut', 'date_fin')
        ->where('user_id', $userId)
        ->where('status', 'Validé')
        ->get();
}
}