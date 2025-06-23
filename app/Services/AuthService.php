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
            throw new \Exception('Invalid credentials', Response::HTTP_UNAUTHORIZED);
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token', ['*'], now()->addMinutes(config('sanctum.expiration')))->plainTextToken;

        return [
            'user' => $user,
            'token' => $token
        ];
    }

    public function user(): ?User
    {
        return Auth::user();
    }

    public function logout(User $user): void
    {
        $user->tokens()->delete(); // Delete all tokens for the user
    }

    public function getAllUsers()
    {
        return User::all();
    }
}