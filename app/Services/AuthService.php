<?php
namespace App\Services;

use App\Interfaces\AuthServiceInterface;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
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
        $this->ensureIsNotRateLimited($credentials['email']);
        
        if (!Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            RateLimiter::hit($this->throttleKey($credentials['email']));
            
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey($credentials['email']));
        
        $user = Auth::user();
        $token = $user->createToken(
        'auth_token', 
        ['basic'],
        now()->addMinutes(config('sanctum.expiration'))
    )->plainTextToken;
    
    \Log::debug('Token created for user: ' . $user->id, ['token' => $token]);
    
    return [
        'user' => $user,
        'token' => $token
    ];
    }

    protected function ensureIsNotRateLimited(string $email): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey($email), 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey($email));

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    protected function throttleKey(string $email): string
    {
        return Str::transliterate(Str::lower($email).'|'.request()->ip());
    }

    public function user(): ?User
    {
        return Auth::user();
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete(); // Delete only current token
    }

    public function getAllUsers()
    {
        return User::all();
    }
}