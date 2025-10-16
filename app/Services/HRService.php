<?php
namespace App\Services;

use App\Interfaces\HRServiceInterface;
use App\Models\User; 
use \Spatie\Permission\Models\Role; 
use Illuminate\Support\Facades\Hash;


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

  
}