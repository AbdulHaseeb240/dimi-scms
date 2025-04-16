
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckMultipleRoles
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next, ...$roles)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect('login'); // Redirect if not authenticated
        }

        // Check if the authenticated user has any of the provided roles
        if (!Auth::user()->hasAnyRole($roles)) {
            return redirect('home'); // Redirect if user doesn't have the required roles
        }

        return $next($request);
    }
}
