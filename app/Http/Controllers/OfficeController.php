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
        'BankAccounts' => 'nullable', // Remove json validation
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:15',
        'ras_PersoMorale'=> 'nullable|string|max:15',
        'Rtva_PersoMorale'=> 'nullable|string|max:15',
        'ras_PersoPhysiq'=> 'nullable|string|max:15',
        'Rtva_PersoPhysiq'=> 'nullable|string|max:15',
        'chiffreAffaire'=> 'nullable',
        'x'=> 'nullable',
        'y'=> 'nullable',
        'IF'=> 'nullable|string|max:255',
        'ICE'=> 'nullable|string|max:255',
        'workstartTime' => 'nullable|date_format:H:i',
        'workendTime' => 'nullable|date_format:H:i',

    ]);

    // Handle BankAccounts properly
    if ($request->has('BankAccounts')) {
        $bankAccounts = $request->input('BankAccounts');
        
        // If it's already a JSON string, decode it first
        if (is_string($bankAccounts)) {
            $decoded = json_decode($bankAccounts, true);
            // If json_decode returns null and it wasn't "null" or empty, try to handle escaped JSON
            if ($decoded === null && $bankAccounts !== 'null' && !empty($bankAccounts)) {
                // Try to fix escaped JSON
                $fixedJson = stripslashes($bankAccounts);
                $decoded = json_decode($fixedJson, true);
            }
            $validated['BankAccounts'] = $decoded;
        } else {
            $validated['BankAccounts'] = $bankAccounts;
        }
    } else {
        $validated['BankAccounts'] = [];
    }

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
 public function CreateBankAccount(Request $request)
{
    $validated = $request->validate([
        'bank_accounts' => 'required|array|min:1',
        'bank_accounts.*.bank_name' => 'required|string|max:255',
        'bank_accounts.*.account_Number' => 'required|numeric|unique:bank_accounts,account_Number',
            'bank_accounts.*.plan_comptable_id' => 'nullable|exists:plan_comptables,id'
    ]);

    try {
        // Pass the array of bank accounts to the interface method
        $bankAccounts = $this->officeInterface->createMultipleBankAccounts($validated['bank_accounts']);
        
        return response()->json([
            'message' => count($bankAccounts) . ' bank account(s) created successfully',
            'bankAccounts' => $bankAccounts
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Failed to create bank accounts',
            'message' => $e->getMessage()
        ], 500);
    }
}
    public function GetAllBankAccounts()
    {
        $bankAccounts = $this->officeInterface->getallBankAccounts();
        return response()->json($bankAccounts);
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

    public function getOfficeHourWork()
    {
        try {
            $office = $this->officeInterface->getOfficeHourWork();

            if (!$office) {
                return response()->json(['error' => 'Office not found'], 404);
            }
            return response()->json($office);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to retrieve office hour work',
                'message' => $e->getMessage()
            ], 500);
        }
    }
               


    
}