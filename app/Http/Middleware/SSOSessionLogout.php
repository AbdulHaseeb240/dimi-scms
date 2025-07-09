<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class SSOSessionLogout
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->has('sso_logout') && $request->get('sso_logout') == '1') {
            if (Auth::check()) {
                Auth::logout();
                Session::flush();
                return redirect('/login'); // Optional redirect
            }
        }

        return $next($request);
    }
}