<?php
namespace App\Services;

use App\Interfaces\HRServiceInterface;
use App\Models\User; 
use App\Models\Employee;
use \Spatie\Permission\Models\Role; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;


class HRService implements HRServiceInterface
{
    // Users Management
    public function getAllUsers()
    {
        return User::with('roles','employee')->orderBy('created_at', 'desc')->get();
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
        //  Get related records
        $employee = Employee::where('user_id', $userId)->firstOrFail();
        $user = $employee->user;

        //  Update user info if provided
        $userAllowed = ['name', 'email'];
        $userData = array_intersect_key($data, array_flip($userAllowed));

        if (!empty($userData)) {
            $user->update($userData);
        }

        //  Update employee info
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
            'Document_Contract'
        ];

        $employeeData = array_intersect_key($data, array_flip($employeeAllowed));
        $employee->update($employeeData);

        // ✅ Return fresh data with relationships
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
                'subordinates' => $buildTree($employee->subordinates)
            ];
        });
    };

    return $buildTree($topEmployees);
}
}