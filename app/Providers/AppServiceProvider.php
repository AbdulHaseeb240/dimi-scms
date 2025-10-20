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
            // if (session()->has('cached_sidebar_menus')) {
            //     $menus = session('cached_sidebar_menus');
            // } else {
                $roleId = session()->get('active_role_id');

                $userPermissions = Auth::user()->roles
                    ->filter(fn($role) => $role->id == $roleId)
                    ->pluck('permissions')
                    ->flatten()
                    ->pluck('name');

                $allMenus = Menu::where('status', 1)
                    ->orderBy('sort_order')
                    ->get();

                $allowedMenus = $allMenus->filter(function ($menu) use ($userPermissions) {
                    if (empty($menu->permission_name)) {
                        return true;
                    }
                    return $userPermissions->contains($menu->permission_name);
                });

                $parentIds = $allowedMenus->pluck('parent_id')->filter()->unique();
                $parentMenus = $allMenus->whereIn('id', $parentIds);

                $finalMenus = $allowedMenus->merge($parentMenus)->unique('id')->sortBy('sort_order');

                $menus = [
                    'parentMenu' => $finalMenus->whereNull('parent_id'),
                    'menuItems'  => $finalMenus,
                ];

                session(['cached_sidebar_menus' => $menus]);
            // }

            View::share($menus);
        });

        View::composer(['partials.header', 'auth.select-role'], function ($view) {
            if (!Auth::check()) return;

            if (session()->has('cached_header_data')) {
                $data = session('cached_header_data');
            } else {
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

                        try {
                            $names = [];
                            $request = Request::create('/hierLevels', 'GET', [
                                'clientId' => $permission->client_id
                            ]);
                            $levels_response = app(HierarchyController::class)->getClientHierLevels($request)->getData(true);
                            $levels = $levels_response['success'] ? $levels_response['data'] : [];

                            foreach ($dataArray as $index => $level) {
                                $hd_id = isset($level['org_hier_id']) ? (string)$level['org_hier_id'] : null;
                                $hl_id = isset($level['org_hier_level_id']) ? (string)$level['org_hier_level_id'] : null;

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

                                $hd_key = (string)$hd_id;
                                if ($response['success'] && isset($response['hlDetails'][$hd_key])) {
                                    $names[] = $response['hlDetails'][$hd_key];
                                } else {
                                    $names[] = 'Unknown';
                                }
                            }

                            $permission->hierarchy_name = end($names);
                        } catch (\Exception $e) {
                            $permission->hierarchy_name = 'Unknown';
                        }
                    }
                        //  For role IDs 29 & 30, handle JSON-based data

                }

                session(['cached_header_data' => $data]);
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
                if (session()->has('cached_org_profile_img')) {
                    $imageData = session('cached_org_profile_img');
                } else {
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

                    // Cache in session after first load
                    session(['cached_org_profile_img' => $imageData]);
                }

                $view->with('orgProfileImg', $imageData);
            }
        });
    }
}
