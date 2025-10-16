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
    
}
