<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CheckKeycloakSession
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $accessToken = session('keycloak_access_token');

            // Try accessing user info to validate token
            $response = Http::withToken($accessToken)
                ->get(config('services.keycloak.base_url') .
                    'realms/' . config('services.keycloak.realm') .
                    '/protocol/openid-connect/userinfo');

            if ($response->status() !== 200) {
                // Token expired or invalid — logout
                Auth::logout();
                Session::flush();

                return redirect()->route('login')->withErrors(['error' => 'Session expired, please login again.']);
            }
        }

        return $next($request);
    }
}
