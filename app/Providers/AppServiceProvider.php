<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use App\Models\{Menu};
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        require_once config_path('constants.php');
        if (request()->has('sso_logout') && request()->get('sso_logout') == '1') {
            if (Auth::check()) {
                Auth::logout();
                Session::flush();
            }
        }
        view()->composer('partials.sidebar', function ($view) {

            $roleId = session()->get('active_role_id');


            $userPermissions = Auth::user()->roles
                ->filter(function ($role) use ($roleId) {
                    return $role->id == $roleId;
                })
                ->pluck('permissions')
                ->flatten()
                ->pluck('name');

            // Get the current user's permissions based on roles
            // Step 2: Get all active menus
            $allMenus = Menu::where('status', 1)
                ->orderBy('sort_order')
                ->get();
            // Step 3: Filter menus based on permissions
            $allowedMenus = $allMenus->filter(function ($menu) use ($userPermissions) {
                // Show if no permission is required
                if (empty($menu->permission_name)) {
                    return true;
                }
                // Show if user has the permission
                return $userPermissions->contains($menu->permission_name);
            });
            // dd($allowedMenus);

            // Step 4: Get parent IDs of allowed child menus
            $parentIds = $allowedMenus->pluck('parent_id')->filter()->unique();
            // dd($parentIds);
            // Step 5: Get all parents of those children
            $parentMenus = $allMenus->whereIn('id', $parentIds);
            // Step 6: Merge allowedMenus + parentMenus
            $finalMenus = $allowedMenus->merge($parentMenus)->unique('id')->sortBy('sort_order');
            // Step 7: Share to view
            View::share(['parentMenu' => $finalMenus->whereNull('parent_id'), 'menuItems' => $finalMenus]);
        });

        view()->composer('*', function ($view) {
            $locale = session('app_locale', config('app.locale'));
            // Set the application locale
            App::setLocale($locale);
            $view->with('locale', $locale);
        });
    }
}
