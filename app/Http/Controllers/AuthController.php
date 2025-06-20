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
        $user = $this->authService->register($request->only('name', 'email', 'password'));
        return response()->json($user, Response::HTTP_CREATED);
    }

    public function login(Request $request)
    {
        try {
            $loginData = $this->authService->login($request->only('name', 'password'));

            return response()->json([
                'user' => $loginData['user'],
                'message' => 'Login successful'
            ])->withCookie(
                cookie(
                    'auth_token',
                    $loginData['token'],
                    config('sanctum.expiration', 1440), // 24 hours
                    '/',
                    config('session.domain'),
                    true,  // Secure
                    true,  // HttpOnly
                    false,
                    'Lax'  // SameSite
                )
            );

        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], $e->getCode() ?: Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request->user());

        return response()->json(['message' => 'Logged out'])
            ->withCookie(cookie()->forget('auth_token'));
    }

    public function User()
    {
        return response()->json($this->authService->user());
    }
   

    public function index()
    {
        $users = $this->authService->getAllUsers();
        return response()->json($users);
    }
}
