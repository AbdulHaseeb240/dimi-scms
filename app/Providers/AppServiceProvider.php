<?php

namespace App\Providers;

use App\Models\{Menu};
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\{Permission, AuthUserPerms};
use App\Http\Controllers\HierarchyController;
use Illuminate\Support\Facades\{Auth, Cache, Request};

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

        View::composer('partials.header', function ($view) {
            if (!Auth::check()) {
                return;
            }
            $user = Auth::user();

            $data['header_roles'] = $user->roles;
            $data['authUserPerms'] = AuthUserPerms::where('user_id', $user->id)
                ->latest('id')
                ->get();

            foreach ($data['authUserPerms'] as $permission) {
                $permission->hierarchy_name = '';

                if (!empty($permission->hierarchy_details)) {
                    $dataArray = is_array($permission->hierarchy_details)
                        ? $permission->hierarchy_details
                        : json_decode($permission->hierarchy_details, true);

                    $permission->hierarchy_name = '';

                    if (!empty($permission->hierarchy_details)) {
                        $dataArray = is_array($permission->hierarchy_details)
                            ? $permission->hierarchy_details
                            : json_decode($permission->hierarchy_details, true);

                        try {
                            $names = [];

                            // Fetch hierarchy levels (you can remove this if unused)
                            $request = Request::create('/hierLevels', 'GET', [
                                'clientId' => $permission->client_id
                            ]);
                            $levels_response = app(HierarchyController::class)->getClientHierLevels($request)->getData(true);
                            $levels = $levels_response['success'] ? $levels_response['data'] : [];

                            foreach ($dataArray as $index => $level) {
                                $hd_id = isset($level['org_hier_id']) ? (string) $level['org_hier_id'] : null;
                                $hl_id = isset($level['org_hier_level_id']) ? (string) $level['org_hier_level_id'] : null;

                                if (!$hd_id || !$hl_id) {
                                    $names[] = 'Unknown (Missing ID)';
                                    continue;
                                }

                                $parent_hd_id = $index > 0 && isset($dataArray[$index - 1]['org_hier_id'])
                                    ? $dataArray[$index - 1]['org_hier_id']
                                    : null;

                                $request = Request::create('/orgHierDetail', 'GET', [
                                    'hl_id' => $hl_id,
                                    'parent_hd_id' => $parent_hd_id,
                                    'clientId' => $permission->client_id,
                                    'countryId' => $permission->pms_country_id,
                                ]);

                                $response = app(HierarchyController::class)->orgHierDetail($request)->getData(true);

                                $hd_key = (string) $hd_id;
                                if ($response['success'] && isset($response['hlDetails'][$hd_key])) {
                                    $names[] = $response['hlDetails'][$hd_key];
                                } else {
                                    $names[] = 'Unknown';
                                }
                            }

                            $permission->hierarchy_name =  end( $names);
                        } catch (\Exception $e) {
                            $permission->hierarchy_name = 'Unknown';
                        }
                    }
                }
            }
            $view->with('data', $data);
        });


        view()->composer('*', function ($view) {
            $locale = session('app_locale', config('app.locale'));
            // Set the application locale
            App::setLocale($locale);
            $view->with('locale', $locale);
        });

        View::composer('*', function ($view) {
            if (Auth::check()) {
                $keycloakId = Auth::user()->keycloak_id;
                $CONSTANT = config('constants');
                $url = $CONSTANT['pak_auth_urls'][env('APP_ENV')];
                $apiUrl = $url . "?keycloakId={$keycloakId}";
    
                $imageData = ['error' => 'No data found'];
    
                try {
                    $response = Http::get($apiUrl);
                    if ($response->successful()) {
                        $imageData = $response->json();
                        $imageFilename = $imageData['profile'] ?? null;
    
                        if ($imageFilename) {
                            $imageData['image_url'] = env('AWS_UPLOADING_URL') . '/' . $imageFilename;
                        }
                    } else {
                        $imageData['error'] = 'API call failed: ' . $response->status();
                    }
                } catch (\Exception $e) {
                    $imageData['error'] = 'Error: ' . $e->getMessage();
                }
                $view->with('orgProfileImg', $imageData);
            }
        });

    }
}
