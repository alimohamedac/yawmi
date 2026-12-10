<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * حماية /api/office من غير Sanctum:
 * - Authorization: Bearer {token} → بيتقارن بالـ sha256 المتخزن في users.office_token (توكن الصفحة،
 *   بيتغير مع الدخول) أو users.office_api_token (توكن ثابت للتولز — php artisan yawmi:office-token).
 * - office.auth:session → كمان بيقبل سيشن الدخول العادي (للقراءة بس، عشان app.js بيعمل fetch
 *   من نفس الدومين بالكوكي ومن غير هيدر توكن). الكتابة بالتوكن بس عشان مفيش CSRF.
 */
class AuthenticateOffice
{
    public function handle(Request $request, Closure $next, ?string $allowSession = null): Response
    {
        $token = $request->bearerToken();

        if ($token) {
            $hash = hash('sha256', $token);
            $user = User::query()->where('office_token', $hash)->orWhere('office_api_token', $hash)->first();
            if ($user) {
                Auth::setUser($user);

                return $next($request);
            }
        } elseif ($allowSession === 'session' && $request->hasSession() && Auth::guard('web')->check()) {
            return $next($request);
        }

        return response()->json(['message' => 'Unauthenticated.'], 401);
    }
}
