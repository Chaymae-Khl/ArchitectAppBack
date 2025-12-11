<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\OfficeInterface;
use Illuminate\Support\Facades\File;

class OfficeController extends Controller
{
    protected $officeInterface;

    public function __construct(OfficeInterface $officeInterface)
    {
        $this->officeInterface = $officeInterface;
    }

    public function index()
    {
        $offices = $this->officeInterface->getAll();
        return response()->json($offices);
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
            'ContractArchitecte' => 'nullable|file|mimes:doc,docx,pdf|max:5120',
            'numAutorisation' => 'nullable|string|max:255',
            'DATEautorisation' => 'nullable|date',
            'Conseil_Regional' => 'nullable|string|max:255',
            'Patente_Num' => 'nullable|string|max:255',
            'TVA_Num' => 'nullable|string|max:255',
            'CnssNum' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:15',
            'ras_PersoMorale'=> 'nullable|string|max:15',
            'Rtva_PersoMorale'=> 'nullable|string|max:15',
            'ras_PersoPhysiq'=> 'nullable|string|max:15',
            'Rtva_PersoPhysiq'=> 'nullable|string|max:15',
        ]);

        // Prepare files for service
        $files = [];
        if ($request->hasFile('logo')) {
            $files['logo'] = $request->file('logo');
        }
        if ($request->hasFile('ContractArchitecte')) {
            $files['ContractArchitecte'] = $request->file('ContractArchitecte');
        }

        try {
            $office = $this->officeInterface->storeOrUpdate($validated, $files);
            
            return response()->json([
                'message' => $request->has('id') ? 'Office updated successfully' : 'Office created successfully',
                'office' => $office
            ], $request->has('id') ? 200 : 201);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to save office',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $deleted = $this->officeInterface->delete($id);
            
            return response()->json([
                'message' => $deleted ? 'Office deleted successfully' : 'Office not found',
                'deleted' => $deleted
            ], $deleted ? 200 : 404);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to delete office',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getContract()
    {
        try {
            $office = $this->officeInterface->getFirstOffice();
            
            if (!$office || !$office->ContractArchitecte) {
                return response()->json(['error' => 'Contract not found'], 404);
            }
            
            $contractPath = public_path($office->ContractArchitecte);
            if (!file_exists($contractPath)) {
                return response()->json(['error' => 'Contract file not found'], 404);
            }
            
            return response()->json([
                'contractUrl' => asset($office->ContractArchitecte),
                'office' => $office
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to retrieve contract',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getLogo()
    {
        try {
            $office = $this->officeInterface->getFirstOffice();
            
            if (!$office || !$office->logo) {
                return response()->json(['error' => 'Logo not found'], 404);
            }
            
            $logoPath = public_path($office->logo);
            if (!file_exists($logoPath)) {
                return response()->json(['error' => 'Logo file not found'], 404);
            }
            
            return response()->json([
                'logoUrl' => asset($office->logo),
                'office' => $office
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to retrieve logo',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getTauxInfos()
    {
        try {
            $office = $this->officeInterface->getTauxInfos();

            if (!$office) {
                return response()->json(['error' => 'Office not found'], 404);
            }
            return response()->json($office);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to retrieve taux infos',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}