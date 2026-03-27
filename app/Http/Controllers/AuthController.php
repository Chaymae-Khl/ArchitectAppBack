<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Cookie;
use App\Interfaces\AuthServiceInterface;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AuthController extends Controller
{
   private $authService;

    public function __construct(AuthServiceInterface $authService)
    {
        $this->authService = $authService;
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $user = $this->authService->register($validated);
        
        return response()->json([
            'user' => $user,
            'message' => 'User registered successfully'
        ], Response::HTTP_CREATED);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        try {
            $loginData = $this->authService->login($request->only('email', 'password'));

          

            return response()->json([
                'user' => $loginData['user'],
                'message' => 'Login successful',
                'token' => $loginData['token'],
                'token_expires_at' => $loginData['token_expires_at']
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => $e->errors()
            ], Response::HTTP_UNAUTHORIZED);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Authentication failed',
                'error' => $e->getMessage()
            ], Response::HTTP_UNAUTHORIZED);
        }
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request->user());

        $cookie = Cookie::forget('auth_token');
        return response()->json([
            'message' => 'Logged out successfully'
        ])->withCookie($cookie);
    }

    public function user(Request $request)
    {
        return response()->json([
            'user' => $this->authService->user()
        ]);
    }
     public function GetAuthuserAllInfos(Request $request)
    {
        return response()->json([
            'user' => $this->authService->GetAuthuserAllInfos()
        ]);
    }
    public function allUsers()
    {
        $users =  $this->authService->getAllusers();
        return response()->json([
            'users' => $users
        ]);
    }
    public function getAuthUserRole(Request $request)
{
    return response()->json([
        'role' => $this->authService->getAuthUserRole()
    ]);
}
public function getRolesPermissions()
{
    return Role::with('permissions')->get()->map(function ($role) {
        return [
            'role' => $role->name,
            'permissions' => $role->permissions->pluck('name'),
        ];
    });
}
public function getAllPermissions()
{
    return Permission::get()->map(function ($permission) {
        return [
            'id' => $permission->id,
            'permission' => $permission->name,
         ];
    });
}
public function updateRolePermissions(Request $request)
{
    $request->validate([
        'role' => 'required|string|exists:roles,name',
        'permissions' => 'required|array',
        'permissions.*' => 'string',
    ]);

    // Find role with guard 'web'
    $role = Role::where('name', $request->role)
                ->where('guard_name', 'web')
                ->first();

    if (!$role) {
        return response()->json(['message' => 'Role not found'], 404);
    }

    // Sync permissions with guard 'web'
    $role->syncPermissions($request->permissions);

    return response()->json([
        'message' => 'Role permissions updated successfully',
        'role' => $role->name,
        'permissions' => $role->permissions->pluck('name')
    ]);
}

public function addRoleWithPermissions(Request $request)
{
    $request->validate([
        'role' => 'required|string|unique:roles,name',
        'permissions' => 'required|array',
        'permissions.*' => 'string',
    ]);

    // Create the new role with guard 'web'
    $role = Role::create([
        'name' => $request->role,
        'guard_name' => 'web' // Spécifier explicitement le guard
    ]);

    // Assign permissions to the role
    $role->syncPermissions($request->permissions);

    return response()->json([
        'message' => 'Role created and permissions assigned successfully',
        'role' => $role->name,
        'permissions' => $role->permissions->pluck('name')
    ]);
}
}