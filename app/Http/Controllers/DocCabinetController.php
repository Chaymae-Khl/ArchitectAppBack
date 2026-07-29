<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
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
        'date_debut' => 'nullable|date',
        'date_fin' => 'nullable|date',
    ]);

    try {
        $filePath = null;

        if ($request->hasFile('file')) {
            $filePath = $this->storeCabinetDocument($request->file('file'));
        }

        $cabinetDoc = $this->service->createcabinetDoc([
            'title' => $data['title'],
            'date_debut' => $data['date_debut'],
            'date_fin' => $data['date_fin'],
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
public function deleteCabinetDoc($id)
{
    try {
        $cabinetDoc = $this->service->getCabinetDocById($id);

        if (!$cabinetDoc) {
            return response()->json([
                'status' => 'error',
                'message' => 'Document not found'
            ], 404);
        }

         // Delete the database record
        $this->service->deleteCabinetDoc($id);

        return response()->json([
            'status' => 'success',
            'message' => 'Document deleted successfully'
        ]);
    } catch (\Exception $e) {
        \Log::error('Error deleting cabinet doc: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Failed to delete document',
            'error' => $e->getMessage()
        ], 500);
    }
}

//ModeleDocCategorie
public function createModeleDocCategorie(Request $request)
{
    $data = $request->validate([
        'Name' => 'required|string|max:255',
    ]);

    try {
        $categorie = $this->service->createModeleDocCategorie($data);

        return response()->json([
            'status' => 'success',
            'data' => $categorie
        ], 201);

    } catch (\Exception $e) {
        \Log::error('Error creating modele doc category: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Creation failed',
            'error' => $e->getMessage()
        ], 500);
    }

}
public function getAllModeleDocCategories()
{
    try {
        $categories = $this->service->getAllModeleDocCategories();
        return response()->json([
            'status' => 'success',
            'data' => $categories
        ]);
    } catch (\Exception $e) {
        \Log::error('Error fetching modele doc categories: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Failed to retrieve categories',
            'error' => $e->getMessage()
        ], 500);
    }
}
public function deleteModeleDocCategorie($id)
{
    try {
        $categorie = $this->service->getModeleDocCategorieById($id);

        if (!$categorie) {
            return response()->json([
                'status' => 'error',
                'message' => 'Category not found'
            ], 404);
        }

         // Delete the database record
        $this->service->deleteModeleDocCategorie($id);

        return response()->json([
            'status' => 'success',
            'message' => 'Category deleted successfully'
        ]);
    } catch (\Exception $e) {
        \Log::error('Error deleting modele doc category: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Failed to delete category',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function deleteModeleDoc($id)
{
    try {
        $this->service->deleteModeleDoc($id);

        return response()->json([
            'status' => 'success',
            'message' => 'Document deleted successfully'
        ]);
    } catch (\Exception $e) {
        \Log::error('Error deleting modele doc: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Failed to delete category',
            'error' => $e->getMessage()
        ], 500);
    }
}
public function uploadFile(Request $request)
{
    $data = $request->validate([
        'Name' => 'required|string|max:255',
        'file' => 'required|file|max:10240',
        'category_id' => 'required|exists:modele_doc_categories,id'
    ]);

    try {
        $filePath = null;

        if ($request->hasFile('file')) {
            // SAME LOGIC as cabinetDoc
            $filePath = $this->storeModeleDoc($request->file('file'));
        }

        $doc = $this->service->createModeleDoc([
            'Name' => $data['Name'],
            'file_path' => $filePath,
            'category_id' => $data['category_id']
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $doc
        ]);

    } catch (\Exception $e) {
        \Log::error('Error uploading file: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
}
 private function storeModeleDoc(UploadedFile $file, ?string $oldFilePath = null): string
{
    // Delete old file if exists
    if ($oldFilePath) {
        $this->deleteDocumentIfExists($oldFilePath);
    }

    $destination = public_path("documents/ModeleDoc");

    if (!File::exists($destination)) {
        File::makeDirectory($destination, 0755, true, true);
    }

    $filename = uniqid() . '_' . $file->getClientOriginalName();
    $file->move($destination, $filename);

    return "documents/ModeleDoc/{$filename}";
}


public function getExpirationReminders()
{
    try {
        $docs = $this->service->getAllCabinetDocs();

        $today = Carbon::today();

        $reminders = collect($docs)
            ->filter(function ($doc) {
                return !empty($doc->date_debut) && !empty($doc->date_fin);
            })
            ->map(function ($doc) use ($today) {

                $endDate = Carbon::parse($doc->date_fin);
                $daysLeft = $today->diffInDays($endDate, false);

                // Only show documents that expire within 7 days
                if ($daysLeft > 7 || $daysLeft < 0) {
                    return null;
                }

                if ($daysLeft == 0) {
                    $message = "Le document « {$doc->title} » expire aujourd'hui. Pensez à le renouveler.";
                } elseif ($daysLeft == 1) {
                    $message = "Le document « {$doc->title} » expire demain. Pensez à le renouveler.";
                } else {
                    $message = "Le document « {$doc->title} » expire dans {$daysLeft} jours. Pensez à le renouveler.";
                }

                return [
                    'id' => $doc->id,
                    'title' => $doc->title,
                    'date_fin' => $doc->date_fin,
                    'days_left' => $daysLeft,
                    'message' => $message,
                ];
            })
            ->filter()
            ->values();

        return response()->json([
            'status' => 'success',
            'data' => $reminders
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
}
}
