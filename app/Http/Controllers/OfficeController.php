<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\OfficeService;
use Illuminate\Support\Facades\File;
use App\Models\Office;
class OfficeController extends Controller
{
    protected $service;

    public function __construct(OfficeService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return response()->json($this->service->getAll()
    );
    }

    public function storeOrUpdate(Request $request)
{
    $validated = $request->validate([
        'id' => 'nullable|integer|exists:offices,id',
        'OfficeName' => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'ArchitecteName' => 'nullable|string|max:255',
        'Adress' => 'nullable|string|max:255',
        'logo' => 'nullable|file|image|max:2048',
        'ContractArchitecte' => 'nullable|file|mimes:doc,docx|max:5120',
        'numAutorisation' => 'nullable|string|max:255',
        'DATEautorisation' => 'nullable|date',
        'Conseil_Regional' => 'nullable|string|max:255',
        'Patente_Num' => 'nullable|string|max:255',
        'TVA_Num' => 'nullable|string|max:255',
        'CnssNum' => 'nullable|string|max:255',
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:15',
    ]);

    // Determine if we're updating or creating
    $office = isset($validated['id'])
        ? $this->service->FindById($validated['id'])
        : null;

    if ($office) {
        // Updating existing record
        $data = $validated;
    } else {
        // Creating new record
        $data = $validated;
    }

    // Handle logo upload
    if ($request->hasFile('logo')) {
        // Delete old logo if exists
        if ($office && $office->logo && file_exists(public_path($office->logo))) {
             File::delete(public_path($office->logo));
        }

        $path = $request->file('logo');
                $directory = public_path('documents/offices/logo');

       if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true, true);
        }
         $filename = $path->getClientOriginalName();
        $path->move($directory, $filename);
        $data['logo'] = 'documents/offices/logo/' . $filename;
    }

    // Handle contract upload
    if ($request->hasFile('ContractArchitecte')) {
        // Delete old file if exists
        if ($office && $office->ContractArchitecte && file_exists(public_path($office->ContractArchitecte))) {
             File::delete(public_path($office->ContractArchitecte));
        }

        $contractFile = $request->file('ContractArchitecte');
        $directory = public_path('documents/offices/Contracts');
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true, true);
        }

        $filename =$contractFile->getClientOriginalName();
        $contractFile->move($directory, $filename);
        $data['ContractArchitecte'] = 'documents/offices/Contracts/' . $filename;
    }

    // Save or update
    if ($office) {
        $office->update($data);
    } else {
        $office = $this->service->create($data);
    }

    return response()->json($office, $office->wasRecentlyCreated ? 201 : 200);
}

    public function destroy($id)
    {
        return response()->json(['deleted' => $this->service->delete($id)]);
    }
public function getContract()
{
    try {
        $office = $this->service->getFirstOffice(); 
        if (!$office || !isset($office['ContractArchitecte'])) {
            return response()->json(['error' => 'Contract not found'], 404);
        }
        
        $contractPath = public_path($office['ContractArchitecte']);
        if (!file_exists($contractPath)) {
            return response()->json(['error' => 'Contract file not found'], 404);
        }
        
        return response()->json([
            'contractUrl' => asset($office['ContractArchitecte']),
            'office' => $office
        ]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}
 public function getLogo()
    {
        try {
            $office = $this->service->getFirstOffice(); 
            if (!$office || !isset($office['logo'])) {
                return response()->json(['error' => 'Logo not found'], 404);
            }
            
            $logoPath = public_path($office['logo']);
            if (!file_exists($logoPath)) {
                return response()->json(['error' => 'Logo file not found'], 404);
            }
            
            return response()->json([
                'logoUrl' => $office['logo'] 
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

}
