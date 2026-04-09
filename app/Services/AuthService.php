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
use App\Models\Employee;

class AuthService implements AuthServiceInterface
{
      protected const TOKEN_EXPIRATION_HOURS = 8;
    protected const MAX_LOGIN_ATTEMPTS = 5;

 public function register(array $data): User
{
    // 1️⃣ Create the user
    $user = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
    ]);

    // 2️⃣ Assign default role
    $user->assignRole('User'); // make sure 'User' role exists in your roles table

    // 3️⃣ Create the linked employee automatically
    Employee::create([
        'user_id' => $user->id,
        'Date_Embauche' => now(),
        'Salaire' => 0,
    ]);

    // 4️⃣ Return the user with employee relation
    return $user->load('employee');
}

   public function login(array $credentials): array
{
    $this->ensureIsNotRateLimited($credentials['email']);
    
    $user = User::where('email', $credentials['email'])->first();

    if (!$user || !Hash::check($credentials['password'], $user->password)) {
        throw ValidationException::withMessages([
            'email' => [' Les identifiants fournis sont incorrects'],
        ]);
    }

    // ✅ Check if user is active
    if ($user->is_active != 1) {
        throw ValidationException::withMessages([
            'account' => ['Votre compte n\'est pas actif. Veuillez contacter l\'administrateur.'],
        ]);
    }

    $token = $this->createToken($user);

    $user->makeHidden([
        'id',
        'name',
        'email',
        'email_verified_at',
        'created_at',
        'updated_at',
    ]);

    return [
        'user' => $user,
        'token' => $token,
        'token_expires_at' => now()
            ->addHours(self::TOKEN_EXPIRATION_HOURS)
            ->toISOString(),
    ];
}

    protected function createToken(User $user): string
    {
        $token = $user->createToken(
            'auth_token', 
            ['basic'],
            now()->addHours(self::TOKEN_EXPIRATION_HOURS)
        )->plainTextToken;

        \Log::debug('Token created for user: ' . $user->id, [
            'token' => $token,
            'expires_at' => now()->addHours(self::TOKEN_EXPIRATION_HOURS)
        ]);

        return $token;
    }

    protected function ensureIsNotRateLimited(string $email): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey($email), self::MAX_LOGIN_ATTEMPTS)) {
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

public function user()
{
    $user = Auth::user();

    if (!$user) {
        return null;
    }

    $user->load(['roles:id,name']);

    return [
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'roles' => $user->roles->pluck('name'),
    ];
}
public function GetAuthuserAllInfos()
{
    $user = Auth::user();

    if (!$user) {
        return null;
    }

    // Eager load all relations you want (example: roles, employee, etc.)
    $user->load(['roles:id,name', 'employee']);

    // Merge all user attributes and relations
    $userInfo = $user->toArray();

    // Add roles as array of names
    $userInfo['roles'] = $user->roles->pluck('name')->toArray();

    // Optionally, add employee info if exists
    if ($user->employee) {
        $userInfo['employee'] = $user->employee->toArray();
    }

    return $userInfo;
}

    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }

  public function getAllusers()
{
      
        return  $users = User::select('id', 'name')->get();
}
public function getAuthUserRole()
{
    return auth()->user()?->roles->pluck('name');
}


}