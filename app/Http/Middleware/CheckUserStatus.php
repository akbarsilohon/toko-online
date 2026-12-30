<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUserStatus {
    public function handle(Request $request, Closure $next): Response {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->status === 'suspended') {
                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'phone' => 'Akun Anda telah ditangguhkan. Silakan hubungi administrator.'
                ]);
            }

            $isNotVerified = is_null($user->phone_verified_at);
            if ($isNotVerified && !$request->routeIs('verified.page')) {
                return redirect()->route('verified.page');
            }

            if ( $user->status === 'active' && !$isNotVerified && $request->routeIs('verified.page')) {
                return redirect()->route('dashboard');
            }
        }

        return $next($request);
    }
}