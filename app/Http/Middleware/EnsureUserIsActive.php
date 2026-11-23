<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cuts off access immediately for an account deactivated while logged in.
 * (Before this, is_active was only checked at login: a deactivated user
 * kept access until their token expired, up to 8 hours.)
 */
class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && (int) $user->is_active !== 1) {
            $token = $user->currentAccessToken();

            if ($token instanceof PersonalAccessToken) {
                $token->delete();
            }

            if ($request->hasSession()) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            return response()->json([
                'message' => 'Votre compte a été désactivé. Veuillez contacter l\'administrateur.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        return $next($request);
    }
}
