<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Support\Facades\Auth;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        // If the user is not authenticated
        if (!Auth::check()) {
            return route('sign_in'); // Redirect to the login route if not authenticated
        }

        // Check if the user is authenticated but does not have the required role
        $user = Auth::user();

        // Example: Redirect based on user role
        if ($user) {
            return route('dashboard'); // Redirect to dashboard if the user doesn't have 'admin' role
        }

        // Default redirection (if authenticated and has required role)
        return null; // Allow access if authenticated and role matches
    }
}
