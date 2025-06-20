<?php
// app/Services/AuthService.php
namespace App\Services;

use App\Interfaces\AuthServiceInterface;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class AuthService implements AuthServiceInterface
{
    public function register(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }

    public function login(array $credentials): array
    {
        if (!Auth::attempt($credentials)) {
            abort(Response::HTTP_UNAUTHORIZED, 'Invalid credentials');
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token
        ];
    }

    public function user(): User
    {
        return Auth::user();
    }

   public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }

    public function getAllUsers()
    {
        return User::all();
    }
}