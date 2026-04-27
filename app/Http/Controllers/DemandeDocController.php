<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\DemandeDocInterface;
use App\Models\DemandeDoc;
use Illuminate\Support\Facades\File;

use Illuminate\Support\Facades\Auth;

class DemandeDocController extends Controller
{
    protected $DemandeDocService;

    public function __construct(DemandeDocInterface $DemandeDocService)
    {
        $this->DemandeDocService = $DemandeDocService;
    }

    
    public function addNewDemandeDoc(Request $request)
    {
       $validated = $request->validate([
            'type' => 'nullable|string|max:255',
            'autre_type' => 'nullable|string|max:255',
            'raison' => 'nullable|string',    
    ]);
        $result = $this->DemandeDocService->addNewDemandeDoc($validated);
        return response()->json($result);
    }

    public function getAllDemandeDocs()
    {
        $result = $this->DemandeDocService->getAllDemandeDocs();
        return response()->json($result);
    }
      public function GetAllDemandeDocsForAuthUser()
    {
        $result = $this->DemandeDocService->getAllDemandeDocsForAuthUser();
        return response()->json($result);
    }

    public function UpdateStatus(Request $request,$id){
        $validated = $request->validate([
            'status' => 'required|string|max:255',
        ]);
        $result = $this->DemandeDocService->UpdateStatus($validated['status'],$id);
        return response()->json($result);
    }

    public function uploadDocument(Request $request, $id)
{
    $request->validate([
        'file' => 'required|file|mimes:pdf,jpeg,png,jpg|max:5120', // 5MB
    ]);

    $demande = DemandeDoc::findOrFail($id);

    $file = $request->file('file');

    // Folder path
    $targetDir = public_path("documents/demandes/{$demande->id}/");

    if (!File::exists($targetDir)) {
        File::makeDirectory($targetDir, 0755, true);
    }

    // Delete old file if exists
    if ($demande->Document && File::exists(public_path($demande->Document))) {
        File::delete(public_path($demande->Document));
    }

    // Generate unique filename
    $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();

    // Move file
    $file->move($targetDir, $filename);

    // Save relative path
    $relativePath = "documents/demandes/{$demande->id}/{$filename}";

    try {
        $demande->update([
            'Document' => $relativePath
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Document uploaded successfully',
            'filePath' => $relativePath,
            'file_url' => asset($relativePath)
        ]);

    } catch (\Exception $e) {
        \Log::error('DemandeDoc upload failed: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Upload failed'
        ], 500);
    }
}
}