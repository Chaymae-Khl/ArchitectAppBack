<?php

namespace App\Services;

use App\Interfaces\AuthServiceInterface;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;

/**
 * Authentication based on Sanctum "SPA authentication":
 * the browser holds an HttpOnly + Secure session cookie, never a token readable by JavaScript.
 *
 * The AuthServiceInterface contract is unchanged (same signatures).
 */
class AuthService implements AuthServiceInterface
{
    protected const MAX_LOGIN_ATTEMPTS = 5;
    protected const LOCKOUT_SECONDS = 60;

    public function register(array $data): User
    {
        // Transaction: never leave a User without its Employee (or the opposite)
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            $user->assignRole('User');

            Employee::create([
                'user_id'       => $user->id,
                'Date_Embauche' => now(),
                'Salaire'       => 0,
            ]);

            return $user->load('employee');
        });
    }

    /**
     * Checks the credentials and opens the session on the "web" guard.
     * Session regeneration (anti session-fixation) is done in the controller,
     * because it is an HTTP concern.
     *
     * @return array Public user profile (id, name, email, roles)
     */
    public function login(array $credentials): array
    {
        $key = $this->throttleKey($credentials['email']);

        $this->ensureIsNotRateLimited($key);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            // The old code never called hit(): the rate limiting never triggered.
            RateLimiter::hit($key, self::LOCKOUT_SECONDS);

            throw ValidationException::withMessages([
                'email' => ['Les identifiants fournis sont incorrects.'],
            ]);
        }

        if ((int) $user->is_active !== 1) {
            throw ValidationException::withMessages([
                'account' => ['Votre compte n\'est pas actif. Veuillez contacter l\'administrateur.'],
            ]);
        }

        RateLimiter::clear($key);

        Auth::guard('web')->login($user);

        return $this->formatUser($user);
    }

    protected function ensureIsNotRateLimited(string $key): void
    {
        if (!RateLimiter::tooManyAttempts($key, self::MAX_LOGIN_ATTEMPTS)) {
            return;
        }

        $seconds = RateLimiter::availableIn($key);

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ])->status(Response::HTTP_TOO_MANY_REQUESTS);
    }

    protected function throttleKey(string $email): string
    {
        return Str::transliterate(Str::lower($email) . '|' . request()->ip());
    }

 protected function formatUser(User $user): array
{
    $user->loadMissing(['roles:id,name']);

    return [
        'id'          => $user->id,
        'name'        => $user->name,
        'email'       => $user->email,
        'roles'       => $user->roles->pluck('name')->values(),
        'permissions' => $user->getAllPermissions()->pluck('name')->values(),
    ];
}

    public function user()
    {
        $user = Auth::user();

        return $user ? $this->formatUser($user) : null;
    }

    public function GetAuthuserAllInfos()
    {
        $user = Auth::user();

        if (!$user) {
            return null;
        }

        $user->load(['roles:id,name', 'employee']);

        $userInfo = $user->toArray();
        $userInfo['roles'] = $user->roles->pluck('name')->toArray();

        if ($user->employee) {
            $userInfo['employee'] = $user->employee->toArray();
        }

        return $userInfo;
    }

    /**
     * Revokes the API token if the request was authenticated by token
     * (future mobile app / integrations). For the SPA (session), the
     * session is closed in the controller.
     */
    public function logout(User $user): void
    {
        $token = $user->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }
    }

    public function getAllusers()
    {
        return User::select('id', 'name')->get();
    }

    public function getAuthUserRole()
    {
        return auth()->user()?->roles->pluck('name');
    }
}
