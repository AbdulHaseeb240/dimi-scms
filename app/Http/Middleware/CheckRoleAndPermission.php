<?php

// app/Http/Middleware/CheckRoleAndPermission.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRoleAndPermission
{

    public function handle(Request $request, Closure $next, ...$rolesAndPermissions)
    {
        // Fetch the user from the auth session
        $user = Auth::user();

        if (!$user) {
            // If user is not authenticated, return redirect
            return redirect()->route('login');
        }

        // Extract roles and permissions from the parameter
        $roles = [];
        $permissions = [];

        foreach ($rolesAndPermissions as $value) {
            if (strpos($value, ' ') !== false) {
                // If permission is provided (separated by space), split into roles and permissions
                list($role, $permission) = explode(' ', $value);
                $roles[] = $role;
                $permissions[] = $permission;
            } else {
                $roles[] = $value;
            }
        }

        // Check if the user has any of the required roles
        if (!$user->hasAnyRole($roles)) {
            return redirect()->route('home')->with('error', 'Access Denied! You do not have the required role.');
        }

        // Check if the user has any of the required permissions
        foreach ($permissions as $permission) {
            if (!$user->hasPermissionTo($permission)) {
                return redirect()->route('home')->with('error', 'Access Denied! You do not have the required permission.');
            }
        }

        return $next($request);
    }
}
