<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

class RolePermissionMiddleware
{
    public function handle($request, Closure $next)
    {
        $user = auth()->user();

        if (!$user) {
            abort(403, 'Unauthorized');
        }
        $roleId = session()->get('active_role_id'); // already role_id

        $permissionIds = DB::table('role_has_permissions')
            ->where('role_id', $roleId)
            ->pluck('permission_id');

        $allowedRoutes = DB::table('permissions')
            ->whereIn('id', $permissionIds)
            ->pluck('route')
            ->filter()
            ->toArray();

        $currentRoute = Route::currentRouteName();

        if (!in_array($currentRoute, $allowedRoutes)) {
            return redirect()->route('dashboard')->with('error', 'You do not have permission to access this page.');
        }

        return $next($request);
    }

}
