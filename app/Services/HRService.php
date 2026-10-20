<?php
namespace App\Services;

use App\Interfaces\HRServiceInterface;
use App\Models\User; 
use App\Models\Employee;
use \Spatie\Permission\Models\Role; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\attendances;
use App\Models\Conge;
use App\Models\DemandeDoc;

class HRService implements HRServiceInterface
{
    // Users Management
    public function getAllUsers()
    {
        return User::with('roles','employee.MasseSalariale','employee.salaireHistory')->orderBy('created_at', 'desc')->get();
    }

    public function assignRoleToUser(int $userId, string $role)
    {
        $user = User::findOrFail($userId);
        $user->assignRole($role);
        return $user;
    }
  public function deleteUser(int $userId)
    {
    $user = User::findOrFail($userId);
    $user->delete();
    }
    public function updateUser(int $userId, array $data)
    {
        $user = User::findOrFail($userId);

        // Update user fields except role
        $role = $data['role'] ?? null;
        unset($data['role']);
        $user->update($data);

        // Update assigned role if provided
        if ($role) {
            $user->syncRoles([$role]);
        }

        return $user;
    }

 public function updateUserPassword(int $userId, string $password)
    {
        $user = User::findOrFail($userId);
        $user->update([
            'password' => Hash::make($password)
        ]);
        
        return $user;
    }


    // Role Management
    public function getRoles()
    {
    return Role::select('id', 'name')->get();
    }

  
    // Employee Management
   public function updateEmployee(int $userId, array $data): Employee
    {

        return DB::transaction(function () use ($userId, $data) {
            // Get related records
            $employee = Employee::where('user_id', $userId)->firstOrFail();
            $user = $employee->user;

            // Update user info if provided
            $userAllowed = ['name', 'email'];
            $userData = array_intersect_key($data, array_flip($userAllowed));

            if (!empty($userData)) {
                $user->update($userData);
            }

            // Handle file uploads
        $fileFields = [
    'Photo'           => 'employees/photos',
    'Document_Diplome' => 'employees/documents/diplomas',
    'Document_CIN'     => 'employees/documents/cin',
    'Document_CNSS'    => 'employees/documents/cnss',
    'Document_Contract'=> 'employees/documents/contracts',
    'Assurance_Doc'    => 'employees/documents/assurance',
    'Document_CV'      => 'employees/documents/cv',
];

            $employeeData = [];
            $employeeAllowed = [
                'manager_id',
                'CIN',
                'Date_Naissance',
                'Adresse',
                'Telephone',
                'Situation_Familiale',
                'Date_Embauche',
                'Fonction',
                'N_cnss',
                'Type_contract',
                'Salaire',
                'Photo',
                'Date_Obtention',
                'etablissement',
                'ville',
                'Document_Diplome',
                'Document_CIN',
                'Document_CNSS',
                'Document_Contract',
                'Situation',
                'TypeSalarie',
                'NbrEnfant',
                'masseSalarialeId',
                'RIB'
            ];

            foreach ($employeeAllowed as $field) {
                if (array_key_exists($field, $data)) {
                    if (isset($fileFields[$field]) && $data[$field] instanceof \Illuminate\Http\UploadedFile) {
                        // Delete old file if exists
                        if ($employee->$field) {
                            Storage::disk('public')->delete($employee->$field);
                        }
                        
                        // Store new file
                        $employeeData[$field] = $data[$field]->store($fileFields[$field], 'public/HR/Employees/' . $employee->id);
                    } else {
                        $employeeData[$field] = $data[$field];
                    }
                }
            }

            $employee->update($employeeData);

            // Return fresh data with relationships
            return $employee->fresh(['user', 'manager', 'subordinates']);
        });
    }

public function getOrganigramHierarchy()
{
    // Fetch all top-level employees (those without a manager)
    $topEmployees = Employee::with(['user', 'subordinates.user'])
        ->whereNull('manager_id')
        ->get();

    // Recursive function to build the hierarchy
    $buildTree = function ($employees) use (&$buildTree) {
        return $employees->map(function ($employee) use ($buildTree) {
            return [
                'id' => $employee->id,
                'name' => optional($employee->user)->name,
                'fonction' => $employee->Fonction,
                'photo' => $employee->Photo,
                'user_id' => $employee->user_id,
                'subordinates' => $buildTree($employee->subordinates)
            ];
        });
    };

    return $buildTree($topEmployees);
}

 public function getAllEmployees()
{
    return Employee::with('user:id,name')
        ->get(['id', 'user_id'])
        ->map(function($employee) {
            return [
                'id' => $employee->id,
                'name' => $employee->user?->name
            ];
        });
}
public function getAllEmployeesWithPoste()
{
   return Employee::with([
    'user:id,name',
    'MasseSalariale:id,Salaire,Avantage,ChargeSociale'
])
->get(['id', 'user_id', 'masseSalarialeId']) // 🔥 IMPORTANT
->map(function($employee) {
    return [
        'id' => $employee->id,
        'name' => $employee->user?->name,
        'Salaire' => $employee->Salaire,
        'Avantage' => $employee->MasseSalariale?->Avantage,
        'ChargeSociale' => $employee->MasseSalariale?->ChargeSociale
    ];
});
}
public function getUsersAttendances()
{
    return attendances::with(['user:id,name'])
        ->select('id', 'user_id', 'status', 'check_in_at', 'date')
        ->get();
}
 
public function getBithdays()
{
    return Employee::with('user:id,name')
        ->get(['id', 'user_id', 'Date_Naissance'])
        ->map(function ($employee) {
            return [
                'id' => $employee->id,
                'name' => $employee->user?->name,
                'date_naissance' => \Carbon\Carbon::parse($employee->Date_Naissance)->format('Y-m-d'),
            ];
        });
}

   public function getAllEmployeesDocs(){
    return Employee::with('user:id,name')
        ->get(['id', 'user_id', 'Document_Diplome', 'Document_CIN', 'Document_CNSS', 'Document_Contract'])
        ->map(function($employee) {
            return [
                'id' => $employee->id,
                'name' => $employee->user?->name,
                'Document_Diplome' => $employee->Document_Diplome,
                'Document_CIN' => $employee->Document_CIN,
                'Document_CNSS' => $employee->Document_CNSS,
                'Document_Contract' => $employee->Document_Contract
            ];
        });
   }

   public function getNUmber_Users_Employee()
   {
       $numberOfEmployee = Employee::count();
       $numberOfUser = User::count();

       return [
           'employees' => $numberOfEmployee,
           'users' => $numberOfUser,
       ];
   }


   public function getAllDemandes()
{
    // =========================
    // DEMANDES DE CONGÉ
    // =========================
    $conges = Conge::with('user:id,name')
        ->get()
        ->map(function ($conge) {

            return [
                'identif' => 'D-Cong-' . $conge->id,

                'id' => $conge->id,
                'user_id' => $conge->user_id,
                'user_name' => $conge->user?->name,

                // Identifie le type de demande
                'demande_type' => 'Demande de congé',

                // Informations communes
                'status' => $conge->status,
                'created_at' => $conge->created_at,

                // Informations spécifiques au congé
                'type_conge' => $conge->type_conge,
                'date_debut' => $conge->date_debut,
                'date_fin' => $conge->date_fin,
                'nombre_jours' => $conge->nombre_jours,
                'description' => $conge->Description,

                // Document éventuellement associé
                'document' => $conge->CongeDocument,
                'justificatif' => $conge->JustifMaladie,

                // Champs document
                'type_document' => null,
                'autre_type' => null,
                'raison' => null,
            ];
        });


    // =========================
    // DEMANDES DE DOCUMENT
    // =========================
    $documents = DemandeDoc::with('user:id,name')
        ->get()
        ->map(function ($demande) {

            return [
                'identif'=>'D-Doc-'.$demande->id,
                'id' => $demande->id,
                'user_id' => $demande->user_id,
                'user_name' => $demande->user?->name,

                // Identifie le type de demande
                'demande_type' => 'Demande de document',

                // Informations communes
                'status' => $demande->status,
                'created_at' => $demande->created_at,

                // Informations spécifiques au document
                'type_document' => $demande->type,
                'autre_type' => $demande->autre_type,
                'raison' => $demande->raison,

                // Pas de données congé
                'type_conge' => null,
                'date_debut' => null,
                'date_fin' => null,
                'nombre_jours' => null,
                'description' => null,

                // Document
                'document' => $demande->Document,
                'justificatif' => null,
            ];
        });


    // =========================
    // COMBINAISON + TRI
    // =========================
    return $conges
        ->concat($documents)
        ->sortByDesc('created_at')
        ->values();
}

     public function getMasseSalariale()
    {
        $employees = Employee::with('user')
            ->whereNotNull('Salaire')
            ->get()
            ->map(function ($employee) {
                return [
                    'id' => $employee->id,
                    'nom' => $employee->user
                        ? $employee->user->name
                        : 'N/A',
                    'poste' => $employee->MasseSalariale?->Rubrique,
                    'salaire' => (float) $employee->Salaire,
                ];
            });

        $totalSalaires = $employees->sum('salaire');

        return response()->json([
            'employees' => $employees,
            'total_salaries' => $totalSalaires,
            'total_employees' => $employees->count(),
        ]);
    }

}