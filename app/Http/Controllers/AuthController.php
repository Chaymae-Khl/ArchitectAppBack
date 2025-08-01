<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Cookie;
use App\Interfaces\AuthServiceInterface;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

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
            'password' => 'required|string',
        ]);

        $user = $this->authService->register($validated);
        return response()->json($user, Response::HTTP_CREATED);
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
                'message' => 'Login successful'
            ])->withCookie($this->createSecureCookie($loginData['token']));

        } catch (ValidationException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => $e->errors()
            ], Response::HTTP_UNAUTHORIZED);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Authentication failed'
            ], Response::HTTP_UNAUTHORIZED);
        }
    }

 protected function createSecureCookie(string $token)
{
    return cookie(
        'auth_token',
        $token,
        config('sanctum.expiration', 1440),
        '/',
        null, // domain - set to null for localhost
        false, // secure - false for localhost
        true,  // httpOnly
        false,
        'Lax'
    );
}

    public function logout(Request $request)
    {
        $this->authService->logout($request->user());

        $cookie = Cookie::forget('auth_token');
        return response()->json(['message' => 'Logged out'])->withCookie($cookie);
    }

    public function user(Request $request)
    {
        return response()->json($this->authService->user());
    }

    public function index()
    {
        $users = $this->authService->getAllUsers();
        return response()->json($users);
    }
}