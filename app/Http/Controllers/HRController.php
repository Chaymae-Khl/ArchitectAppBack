<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\HRServiceInterface;

class HRController extends Controller
{ 
   protected $hrService;

    public function __construct(HRServiceInterface $hrService)
    {
        $this->hrService = $hrService;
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
            'role' => 'required|string|exists:roles,name'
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
    $validated = $request->validate([
        // 🔹 User fields
        'name' => 'nullable|string|max:255',
        'email' => 'nullable|string|email|max:255|unique:users,email,' . $userId,

        // 🔹 Employee fields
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
        'Photo' => 'nullable|string',
        'Date_Obtention' => 'nullable|date',
        'etablissement' => 'nullable|string|max:255',
        'ville' => 'nullable|string|max:100',
        'Document_Diplome' => 'nullable|string',
        'Document_CIN' => 'nullable|string',
        'Document_CNSS' => 'nullable|string',
        'Document_Contract' => 'nullable|string',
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
}
