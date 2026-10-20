<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\HRServiceInterface;
use App\Interfaces\EmployeeSalaryHistoryInterface;
use App\Models\Employee;
use App\Models\EmployeeSalaryHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
class HRController extends Controller
{ 
   protected $hrService;
   protected $SalaryHistoryService;

    public function __construct(HRServiceInterface $hrService,EmployeeSalaryHistoryInterface $SalaryHistoryService )
    {
        $this->hrService = $hrService;
        $this->SalaryHistoryService = $SalaryHistoryService;

    }

    // Users Management
    public function index()
    {
        $users = $this->hrService->getAllUsers();
        return response()->json([
            'users' => $users
        ]);
    }

    public function assignRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|string|exists:roles,name'
        ]);

        $user = $this->hrService->assignRoleToUser($id, $request->role);

        return response()->json([
            'message' => 'Role assigned successfully',
            'user' => $user->load('roles') // return user with roles
        ]);
    }

    public function deleteUser($id)
    {
        $this->hrService->deleteUser($id);
        return response()->json([
            'message' => 'User deleted successfully'
        ]);
    }
    public function updateUser(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'role' => 'required|string|exists:roles,name',
            'is_active' => 'required|boolean'

        ]);

        $user = $this->hrService->updateUser($id, $validated);

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user->load('roles') // return user with roles
        ]);
    }
  public function updatePassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed'
        ]);

        $user = $this->hrService->updateUserPassword($id, $request->password);

        return response()->json([
            'message' => 'Password updated successfully',
            'user' => $user
        ]);
    }


    // Role Management
    public function getRoles()
    {
        $roles = $this->hrService->getRoles();
        return response()->json([
            'roles' => $roles
        ]);
    }

    // Employee Management
   public function updateEmployee(Request $request, $userId)
    {
                 \Log::info('Request data:', $request->all());

        $validated = $request->validate([
            // User fields
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users,email,' . $userId,

            // Employee fields
            'manager_id' => 'nullable|exists:employees,id',
            'CIN' => 'nullable|string|max:20|unique:employees,CIN,' . $userId . ',user_id',
            'Date_Naissance' => 'nullable|date',
            'Adresse' => 'nullable|string|max:255',
            'Telephone' => 'nullable|string|max:20',
            'Situation_Familiale' => 'nullable|string|max:50',
            'Date_Embauche' => 'nullable|date',
            'Fonction' => 'nullable|string|max:100',
            'N_cnss' => 'nullable|string|max:50',
            'Type_contract' => 'nullable|string|max:50',
            'Salaire' => 'nullable|numeric|min:0',
            'masseSalarialeId' => 'nullable',
            'RIB' => 'nullable',

            // File uploads
            'Photo' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'Document_Diplome' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:5120',
            'Document_CIN' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:5120',
            'Document_CNSS' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:5120',
            'Document_Contract' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:5120',
            
            // Other fields
            'Date_Obtention' => 'nullable|date',
            'etablissement' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:100',
            'Situation' => 'nullable|string|max:100',
            'TypeSalarie' => 'nullable|string|max:100',
            'NbrEnfant' => 'nullable|string|max:100',
            'formation',
            'experience',
            'competence',
            //Attestation Assurance
            'Num_police'=> 'nullable',
            'dateDebut'=> 'nullable|date',
            'dateFin'=> 'nullable|date',
            'Assurance_Doc'=> 'nullable|file|mimes:pdf,jpeg,png,jpg|max:5120', 
            'Document_CV'=> 'nullable|file|mimes:pdf,jpeg,png,jpg|max:5120',
             
              
        ]);
 
        $employee = $this->hrService->updateEmployee($userId, $validated);
         return response()->json([
            'message' => 'Employee and user information updated successfully',
            'employee' => $employee
        ]);
    }

    public function getOrganigram()
    {
        $hierarchy = $this->hrService->getOrganigramHierarchy();

    return response()->json([
        'organigram' => $hierarchy
    ]);
}
public function getAllEmployees()
{
    $employees = $this->hrService->getAllEmployees();

    return response()->json([
        'employees' => $employees
    ]);
}
public function getAllEmployeesWithPostes()
{
    $employees = $this->hrService->getAllEmployeesWithPoste();

    return response()->json([
        'employees' => $employees
    ]);
}

public function uploadFile($userId, Request $request)
{
    $request->validate([
        'file' => 'required|file|max:10240', // 10MB max
        'field_name' => 'required|string'
    ]);

$employee = Employee::where('user_id', $userId)->first();
    
    $file = $request->file('file');
    $fieldName = $request->input('field_name');
    
    // Define allowed file fields and their paths
    $fileFields = [
        'Photo' => 'employees/photos',
        'Document_Diplome' => 'employees/documents/diplomas',
        'Document_CIN' => 'employees/documents/cin',
        'Document_CNSS' => 'employees/documents/cnss',
        'Document_Contract' => 'employees/documents/contracts',
          'Assurance_Doc' => 'employees/documents/assurance',
    'Document_CV' => 'employees/documents/cv',
    ];

    if (!array_key_exists($fieldName, $fileFields)) {
        return response()->json(['error' => 'Invalid field name'], 400);
    }

      // Create the target directory if it doesn't exist
        $targetDir = public_path("documents/employees/{$employee->id}/{$fileFields[$fieldName]}/");
        if (!File::exists($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        // Delete old file if exists
        if ($employee->$fieldName && File::exists(public_path($employee->$fieldName))) {
            File::delete(public_path($employee->$fieldName));
        }

        // Generate a unique filename
        $filename = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
        
        // Move the file to the public directory
        $file->move($targetDir, $filename);
        
        // The relative path to store in database
        $relativePath = "documents/employees/{$employee->id}/{$fileFields[$fieldName]}/{$filename}";

        \Log::info('Employee file stored at: ' . $relativePath);
try {
        \Log::info('Starting employee file upload');
        // Update employee record
        $employee->update([$fieldName => $relativePath]);

        return response()->json([
            'success' => true,
            'message' => 'File uploaded successfully',
            'filePath' => $relativePath,
            'file_url' => asset($relativePath) // Full URL to access the file
        ]);

    } catch (\Exception $e) {
        \Log::error('Employee file upload failed: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to upload file: ' . $e->getMessage()
        ], 500);
    }
}

public function updateEmployeeWithFiles($userId, Request $request)
{
    return DB::transaction(function () use ($userId, $request) {
        $employee = Employee::where('user_id', $userId)->firstOrFail();
        $user = $employee->user;
try {
        // Parse JSON data
        $data = json_decode($request->input('data'), true);

        // Update user info if provided
        $userAllowed = ['name', 'email'];
        $userData = array_intersect_key($data, array_flip($userAllowed));

        if (!empty($userData)) {
            $user->update($userData);
        }

        // Handle file uploads
       $fileFields = [
    'Photo'            => 'employees/photos',
    'Document_Diplome' => 'employees/documents/diplomas',
    'Document_CIN'     => 'employees/documents/cin',
    'Document_CNSS'    => 'employees/documents/cnss',
    'Document_Contract'=> 'employees/documents/contracts',
    'Assurance_Doc'    => 'employees/documents/assurance',
    'Document_CV'      => 'employees/documents/cv',
];

        $employeeData = [];
        $employeeAllowed = [
            'manager_id', 'CIN', 'Date_Naissance', 'Adresse', 'Telephone','masseSalarialeId',
            'Situation_Familiale', 'Date_Embauche', 'Fonction', 'N_cnss',
            'Type_contract', 'Salaire', 'Photo', 'Date_Obtention',
            'etablissement', 'ville', 'Document_Diplome', 'Document_CIN',
            'Document_CNSS', 'Document_Contract', 'Situation','TypeSalarie','NbrEnfant','RIB',  'formation',
        'experience',
        'competence','Num_police',
        'dateDebut',
        'dateFin',
        'Assurance_Doc',
          'Document_CV',

        ];

       foreach ($employeeAllowed as $field) {
                if (array_key_exists($field, $data)) {
                    $employeeData[$field] = $data[$field];
                }
            }
$filesToDelete = [];
            // Handle file uploads from request
           foreach ($fileFields as $field => $path) {
    if (!$request->hasFile($field)) {
        continue;
    }

    $file = $request->file($field);

    $targetDir = public_path(
        "documents/employees/{$employee->id}/{$path}"
    );

    if (!File::exists($targetDir)) {
        File::makeDirectory($targetDir, 0755, true);
    }

    $filename = time() . '_' . uniqid() . '_' .
        preg_replace(
            '/[^A-Za-z0-9._-]/',
            '_',
            $file->getClientOriginalName()
        );

    $file->move($targetDir, $filename);

    $relativePath = "documents/employees/{$employee->id}/{$path}/{$filename}";

    // Keep the previous path for replacement.
    $oldPath = $employee->$field;

    $employeeData[$field] = $relativePath;

    // Delete the old file only after the database update succeeds.
    // The deletion is performed below, after $employee->update().
    $filesToDelete[$field] = $oldPath;
}

   // Capture the current salary BEFORE updating the employee
            $oldSalary = $employee->Salaire;

            // Determine the salary submitted by the form
            $newSalary = array_key_exists('Salaire', $employeeData)
                ? $employeeData['Salaire']
                : $oldSalary;

            // Check whether the salary has actually changed
            $salaryChanged = $newSalary !== null
                && $oldSalary !== null
                && (float) $oldSalary !== (float) $newSalary;

            // Update employee information
           $oldSalary = (float) $employee->Salaire;

$newSalary = array_key_exists('Salaire', $employeeData)
    ? (float) $employeeData['Salaire']
    : $oldSalary;

$salaryChanged = $oldSalary !== $newSalary;

if ($salaryChanged) {
    $effectiveDate = $data['startDate'] ?? now()->toDateString();

    // Close the currently active salary history record, if one exists.
    EmployeeSalaryHistory::where('empoyee_id', $employee->id)
        ->whereNull('endPeriod')
        ->update([
            'endPeriod' => $effectiveDate,
        ]);

    // Register the new salary as the active salary history record.
    EmployeeSalaryHistory::create([
        'empoyee_id' => $employee->id,
        'salaire' => $newSalary,
        'startPeriod' => $effectiveDate,
        'endPeriod' => null,
    ]);
}

// Update the employee's current salary and other information.
$employee->update($employeeData);
            \Log::info('Employee updated successfully with files');

            return response()->json([
                'success' => true,
                'message' => 'Employee updated successfully',
                'employee' => $employee->fresh(['user', 'manager', 'subordinates'])
            ]);

        } catch (\Exception $e) {
            \Log::error('Update employee with files failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            throw $e; // Re-throw for transaction rollback
        }
    });
}
 public function GetUsersAttendances()
    {
        $attendances = $this->hrService->getUsersAttendances();
        return response()->json([
            'Attendances' => $attendances
        ]);
    }
 public function GetBirthDaysEmployee()
    {
        $BirthDays = $this->hrService->getBithdays();
        return response()->json([
            'BirthDays' => $BirthDays
        ]);
    }

    public function GetAllEmployeesDocs()
        {
            $employeesDocs = $this->hrService->getAllEmployeesDocs();
            return response()->json([
                'employeesDocs' => $employeesDocs
            ]);
}
 public function getNumberofUSersEmployee(){
    $counts=$this->hrService->getNUmber_Users_Employee();
      return response()->json([
                'NumberOFUsersEmployees' => $counts
            ]);
 }
 public function getAllDemandes()
{
    $demandes = $this->hrService->getAllDemandes();

    return response()->json([
        'demandes' => $demandes
    ]);
}


public function deleteHistorySalaryOfEmployee($id){
return response()->json(['deleted' => $this->SalaryHistoryService->DeleteHistory($id)]);
}



//masse salariale
 public function getMasseSalariale()
{
    $massesalariale = $this->hrService->getMasseSalariale();

    return response()->json([
        'massesalariale' => $massesalariale
    ]);
}

}
