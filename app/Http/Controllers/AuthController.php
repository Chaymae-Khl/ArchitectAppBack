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
            $loginData = $this->authService->login($request->only('email', 'password'));
            
            $cookie = cookie('jwt', $loginData['token'], 60*24); // 1 day
            return response(['message' => $loginData['token']])->withCookie($cookie);
            
        } catch (\Exception $e) {
            return response(['message' => $e->getMessage()], $e->getCode());
        }
    }

    public function User()
    {
        return response()->json($this->authService->user());
    }
   
    public function logout()
    {
        $this->authService->logout();
        $cookie = Cookie::forget('jwt');
        return response(['message' => 'Success logout'])->withCookie($cookie);
    }

    public function index()
    {
        $users = $this->authService->getAllUsers();
        return response()->json($users);
    }
}
