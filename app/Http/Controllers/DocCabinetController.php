<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\CabinetDocInterface;
use Illuminate\Support\Facades\File;
use Illuminate\Http\UploadedFile;
class DocCabinetController extends Controller
{
        protected $service;
    
        public function __construct(CabinetDocInterface $service)
        {
            $this->service = $service;
        }

      public function createcabinetDoc(Request $request)
{
    $data = $request->validate([
        'title' => 'required|string|max:255',
        'file' => 'required|file|mimes:pdf,doc,docx,jpg,png|max:2048',
    ]);

    try {
        $filePath = null;

        if ($request->hasFile('file')) {
            $filePath = $this->storeCabinetDocument($request->file('file'));
        }

        $cabinetDoc = $this->service->createcabinetDoc([
            'title' => $data['title'],
            'file_path' => $filePath,
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $cabinetDoc
        ], 201);

    } catch (\Exception $e) {
        \Log::error('Error uploading cabinet doc: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Upload failed',
            'error' => $e->getMessage()
        ], 500);
    }
}
 private function storeCabinetDocument(UploadedFile $file, ?string $oldFilePath = null): string
{
    // Delete old file if exists
    if ($oldFilePath) {
        $this->deleteDocumentIfExists($oldFilePath);
    }

    $destination = public_path("documents/cabinet");

    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    $filename = uniqid() . '_' . $file->getClientOriginalName();
    $file->move($destination, $filename);

    return "documents/cabinet/{$filename}";
}
private function deleteDocumentIfExists($path)
{
    $fullPath = public_path($path);

    if (File::exists($fullPath)) {
        File::delete($fullPath);
    }
}

public function getAllCabinetDocs()
{
    try {
        $cabinetDocs = $this->service->getAllCabinetDocs();
        return response()->json([
            'status' => 'success',
            'data' => $cabinetDocs
        ]);
    } catch (\Exception $e) {
        \Log::error('Error fetching cabinet docs: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Failed to retrieve documents',
            'error' => $e->getMessage()
        ], 500);
    }
}
}
