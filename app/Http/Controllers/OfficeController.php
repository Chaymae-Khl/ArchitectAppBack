<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\OfficeService;
use Illuminate\Support\Facades\File;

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

    public function store(Request $request)
    {
        $validated = $request->validate([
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

        // Handle logo upload (still using storage)
        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('public/offices/logos');
            $validated['logo'] = str_replace('public/', 'storage/', $validated['logo']);
        }

        // Handle contract upload to public path
        if ($request->hasFile('ContractArchitecte')) {
            $contractFile = $request->file('ContractArchitecte');
            $directory = public_path('documents/offices/Contracts');
            
            // Create directory if it doesn't exist
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true, true);
            }
            
            $filename = time() . '_' . $contractFile->getClientOriginalName();
            $contractFile->move($directory, $filename);
            $validated['ContractArchitecte'] = 'documents/offices/Contracts/' . $filename;
        }

        $office = $this->service->create($validated);
        return response()->json($office, 201);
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


}
