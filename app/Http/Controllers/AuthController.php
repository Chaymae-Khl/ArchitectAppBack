<?php

namespace App\Http\Controllers;

use App\Interfaces\AuthServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\Response;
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
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $user = $this->authService->register($validated);

        return response()->json([
            'user'    => $user,
            'message' => 'User registered successfully',
        ], Response::HTTP_CREATED);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ]);

        // No session = the request does not come from a domain listed in
        // SANCTUM_STATEFUL_DOMAINS (configuration error, or a call from outside the SPA).
        if (!$request->hasSession()) {
            return response()->json([
                'message' => 'Origine non autorisée.',
            ], Response::HTTP_FORBIDDEN);
        }

        try {
            $user = $this->authService->login($credentials);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors'  => $e->errors(),
            ], $e->status); // 422 (bad credentials) or 429 (too many attempts)
        }
        // Other exceptions: Laravel's handler logs them and returns
        // a generic 500 in production (APP_DEBUG=false), with no internal detail leaked.

        // Anti session-fixation: new session ID after authentication
        $request->session()->regenerate();

        return response()->json([
            'message' => 'Login successful',
            'user'    => $user,
        ]);
    }

   public function logout(Request $request)
{
    Auth::guard('web')->logout();            // explicit 'web' guard
    $request->session()->invalidate();       // destroys the session
    $request->session()->regenerateToken();  // new CSRF token

    return response()->json(['message' => 'Déconnexion réussie']);
}

    public function user(Request $request)
    {
        return response()->json([
            'user' => $this->authService->user(),
        ]);
    }

    public function GetAuthuserAllInfos(Request $request)
    {
        return response()->json([
            'user' => $this->authService->GetAuthuserAllInfos(),
        ]);
    }

    public function allUsers()
    {
        return response()->json([
            'users' => $this->authService->getAllusers(),
        ]);
    }

    public function getAuthUserRole(Request $request)
    {
        return response()->json([
            'role' => $this->authService->getAuthUserRole(),
        ]);
    }

    public function getRolesPermissions()
    {
        return Role::with('permissions')->get()->map(function ($role) {
            return [
                'role'        => $role->name,
                'permissions' => $role->permissions->pluck('name'),
            ];
        });
    }

    public function getAllPermissions()
    {
        return Permission::get()->map(function ($permission) {
            return [
                'id'         => $permission->id,
                'permission' => $permission->name,
            ];
        });
    }

    public function updateRolePermissions(Request $request)
    {
        $request->validate([
            'role'          => 'required|string|exists:roles,name',
            'permissions'   => 'required|array',
            'permissions.*' => 'string',
        ]);

        $role = Role::where('name', $request->role)
            ->where('guard_name', 'web')
            ->first();

        if (!$role) {
            return response()->json(['message' => 'Role not found'], 404);
        }

        $role->syncPermissions($request->permissions);

        return response()->json([
            'message'     => 'Role permissions updated successfully',
            'role'        => $role->name,
            'permissions' => $role->permissions->pluck('name'),
        ]);
    }

    public function addRoleWithPermissions(Request $request)
    {
        $request->validate([
            'role'          => 'required|string|unique:roles,name',
            'permissions'   => 'required|array',
            'permissions.*' => 'string',
        ]);

        $role = Role::create([
            'name'       => $request->role,
            'guard_name' => 'web',
        ]);

        $role->syncPermissions($request->permissions);

        return response()->json([
            'message'     => 'Role created and permissions assigned successfully',
            'role'        => $role->name,
            'permissions' => $role->permissions->pluck('name'),
        ]);
    }
}
