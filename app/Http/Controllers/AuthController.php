<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Cookie;
use App\Interfaces\AuthServiceInterface;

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
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = $this->authService->register($validated);
        return response()->json($user, Response::HTTP_CREATED);
    }

   public function login(Request $request)
{
    $request->validate([
        'name' => 'required|string',
        'password' => 'required|string',
    ]);

    try {
        $loginData = $this->authService->login($request->only('name', 'password'));

        return response()->json([
            'user' => $loginData['user'],
        'plain_text_token' => $loginData['token'], // Temporary debug
        'message' => 'Login successful'
        ])->withCookie(cookie(
            'auth_token',
            $loginData['token'],
            config('sanctum.expiration', 1440), // Expiration in minutes
            '/',
            null, // domain - null works for localhost
            false, // secure - false for localhost, true in production
            true,  // httpOnly
            false,
            'Lax'  // sameSite
        ));

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Invalid credentials'
        ], Response::HTTP_UNAUTHORIZED);
    }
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
