<?php

namespace App\Http\Controllers;

use App\Rules\AlphaSpaceUnicode;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Cache;
use App\Services\KpisApiService;
use App\Models\{ScheduleDelay, AuthUserPerms, User};
use Carbon\Carbon;
class UserController extends Controller
{
    protected $kpisApiService;
    protected $hierarchyController;

    function __construct(KpisApiService $kpisApiService, HierarchyController $hierarchyController)
    {
        $this->kpisApiService = $kpisApiService;
        $this->hierarchyController = $hierarchyController;

        $this->middleware('permission:user-list', ['only' => ['index']]);
        $this->middleware('permission:user-create', ['only' => ['create']]);
        $this->middleware('permission:user-store', ['only' => ['store']]);
        $this->middleware('permission:user-edit', ['only' => ['edit']]);
        $this->middleware('permission:user-update', ['only' => ['update']]);
        $this->middleware('permission:keycloak-users-list', ['only' => ['keycloak_users_list']]);
        $this->middleware('permission:keycloak-users-list-update', ['only' => ['keycloak_users_list_update']]);
    }


    public function index(Request $request)
    {
        $data['roles'] = Role::pluck('id', 'name');

        if ($request->ajax()) {
            // 2) Keycloak users fetch
            $token = $this->generate_keycloak_token();
            $KEYCLOAK_URL = rtrim(env('KEYCLOAK_BASE_URL'), '/') . '/admin/realms/' . env('KEYCLOAK_REALM') . '/users';

            $user_list_response = Http::withToken($token)->get($KEYCLOAK_URL, [
                'timeout' => 300,
            ]);
            $keycloakMap = collect(json_decode(
                $user_list_response->getBody()->getContents(),
                true               // decode as array
            ))->pluck('username', 'id');
            $builder = User::leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                ->leftJoin('roles', 'roles.id', '=', 'model_has_roles.role_id')
                ->leftJoin('schedule_delay', 'users.id', '=', 'schedule_delay.user_id')
                ->select(
                    'users.id',
                    'schedule_delay',
                    'activated_at',
                    'deactivated_at',
                    'users.keycloak_id',
                    'users.account_title',
                    'users.username as username',
                    DB::raw('GROUP_CONCAT(CONCAT(roles.name, " (", model_has_roles.role_selection, ")") SEPARATOR ", ") as role_name'),
                    'users.province_title',
                    'users.division_title',
                    'users.district_title',
                    'users.tehsil_title',
                    'users.city_title',
                    'users.is_enable'
                )
                ->whereNotIn('users.id', [0])
                ->groupBy(
                    'users.id',
                    'schedule_delay',
                    'activated_at',
                    'deactivated_at',
                    'users.keycloak_id',
                    'users.account_title',
                    'users.username',
                    'users.province_title',
                    'users.division_title',
                    'users.district_title',
                    'users.tehsil_title',
                    'users.city_title',
                    'users.is_enable'
                );

            $query = $builder->get()->map(function ($row) use ($keycloakMap) {
                $row->kc_username = $keycloakMap[$row->keycloak_id] ?? null;
                return $row;
            });
            // Filters
            if ($request->filled('account_title')) {
                $query->where('users.account_title', 'like', '%' . $request->account_title . '%');
            }
            if ($request->filled('province_id')) {
                $query->where('users.province_id', $request->province_id);
            }
            if ($request->filled('division_id')) {
                $query->where('users.division_id', $request->division_id);
            }
            if ($request->filled('district_id')) {
                $query->where('users.district_id', $request->district_id);
            }
            if ($request->filled('tehsil_id')) {
                $query->where('users.tehsil_id', $request->tehsil_id);
            }
            if ($request->filled('city_id')) {
                $query->where('users.city_id', $request->city_id);
            }
            if ($request->filled('role_id')) {
                $query->where('model_has_roles.role_id', $request->role_id);
            }

            return DataTables::of($query)
                ->addColumn('action', function ($value) {
                    if (Auth::user()->can('user-edit')) {
                        return '<a href="' . route('users.edit', $value->id) . '" class="btn btn-light-success icon-btn b-r-4">
                            <i class="ti ti-edit text-success"></i>
                        </a>';
                    }
                })
                ->make(true);
        }

        return view('admin.users.index', $data);
    }

    public function edit($id)
    {
        // generate token
        $token = $this->generate_keycloak_token();

        // Get user by keycloak ID directly
        $user = User::find($id);
        $data['user'] = $user;

        if ($user && isset($user->keycloak_id)) {
            $KEYCLOAK_USER_URL = rtrim(env('KEYCLOAK_BASE_URL'), '/') . '/admin/realms/' . env('KEYCLOAK_REALM') . '/users/' . $user->keycloak_id;

            $user_response = Http::withToken($token)->get($KEYCLOAK_USER_URL, [
                'timeout' => 300,
            ]);

            if ($user_response->successful()) {
                $keycloakUser = json_decode($user_response->getBody()->getContents(), true);
                $data['user']->username = $keycloakUser['username'] ?? null;
            } else {
                $data['user']->username = null; // fallback in case of failure
            }
        }

        // Roles and selections (unchanged)
        $data['roles'] = Role::orderBy('id', 'desc')->pluck('name', 'id');
        $selections = config('constants.ROLE_SELECTIONS');
        $countries = [];
        $userId = $id;

        $data['userRole'] = $data['user']->roles->pluck('name', 'id')->all();
        $response = $this->kpisApiService->getCountries([
            'activate' => 1,
            'order_by' => 'id',
            'order_type' => 'asc',
        ]);
        if ($response['status'] === 'success') {
            $countries = $response['data'];
        }
        // dd($data['user']);
        // Fetch the latest permissions, ensuring no caching issues
        $data['authUserPerms'] = AuthUserPerms::where('user_id', $id)
            ->latest('id')
            ->get()
            ->map(function ($perm) {
                // Decode JSON fields if stored as JSON
                $perm->country_id   = $this->decodeJson($perm->country_id);
                $perm->client_id    = $this->decodeJson($perm->client_id);
                $perm->user_dept_id = $this->decodeJson($perm->user_dept_id);
        
                return $perm;
        });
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

                        $permission->hierarchy_name = implode(' ، ', $names);
                    } catch (\Exception $e) {
                        $permission->hierarchy_name = 'Unknown';
                    }
                }
            }
        }
  
        
        return view('admin.users.edit', compact('data', 'countries', 'selections', 'userId'));
    }
    private function decodeJson($value)
    {
        if (empty($value)) return [];
        return is_array($value) ? $value : json_decode($value, true);
    }
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $userId = $id;
            $user = User::find($userId);
            $user->account_title = $request->account_title;
            $user->save();
            $duplicateMessages = [];

            if ($request->has('permissions') && is_array($request->permissions) && count($request->permissions)) {
                foreach ($request->permissions as $permission) {
                    $is_rukny_shura = $permission['is_rukny_shura'] ?? '';
                    $roleId = $permission['role'] ?? null;
                    $roleSelection = $permission['role_selection'] ?? null;
                    $countryId = $permission['pms_country_id'] ?? null;
                    $clientId = $permission['client_id'] ?? null;
                    $departmentId = $permission['department_id'] ?? null;
                    $hlId = $permission['level'] ?? null;
                    $hierarchyDetails = isset($permission['hierarchy_details']) ? json_decode($permission['hierarchy_details'], true) : [];
                    $duplicateMessages = [];
                    if($is_rukny_shura != 1){
                    if (!$roleId || !$hlId) {
                        continue;
                    }

                    // ✅ Check for duplicate in AuthUserPerms
                    $existsInAuthUserPerms = AuthUserPerms::where([
                        'user_id' => $userId,
                        'role_id' => $roleId,
                        'client_id' => $clientId,
                        'user_dept_id' => $departmentId,
                        'user_type' => $roleSelection,
                        'country_id' => $countryId,
                        'org_hier_level_id' => $hlId,
                    ])->where('hierarchy_details', json_encode($hierarchyDetails))->exists();

                    if (!$existsInAuthUserPerms) {
                        AuthUserPerms::create([
                            'user_id' => $userId,
                            'role_id' => $roleId,
                            'client_id' => $clientId,
                            'user_dept_id' => $departmentId,
                            'user_type' => $roleSelection,
                            'country_id' => $countryId,
                            'org_hier_level_id' => $hlId,
                            'hierarchy_details' => $hierarchyDetails,
                        ]);
                    } else {
                        $duplicateMessages[] = "Already Added";
                    }

                    // ✅ Check for duplicate in model_has_roles
                    $existsInModelHasRoles = DB::table('model_has_roles')->where([
                        'role_id' => $roleId,
                        'model_type' => User::class,
                        'model_id' => $userId,
                        'role_selection' => $roleSelection,
                        'client_id' => $clientId,
                        'department_id' => $departmentId,
                        'country_id' => $countryId,
                        'org_hier_level_id' => $hlId,
                    ])->exists();

                    if (!$existsInModelHasRoles) {
                        DB::table('model_has_roles')->insert([
                            'role_id' => $roleId,
                            'model_type' => User::class,
                            'model_id' => $userId,
                            'role_selection' => $roleSelection,
                            'client_id' => $clientId,
                            'department_id' => $departmentId,
                            'country_id' => $countryId,
                            'org_hier_level_id' => $hlId,
                        ]);
                    } else {
                        $duplicateMessages[] = "Already Added";
                    }
                 }else{
                   // Encode arrays into JSON for AuthUserPerms
                    $countryId    = isset($permission['pms_country_id']) ? $permission['pms_country_id'] : [];
                    $clientId     = isset($permission['client_id']) ? $permission['client_id'] : [];
                    $departmentId = isset($permission['department_id']) ? $permission['department_id'] : [];
                    
                    $existsInAuthUserPerms = AuthUserPerms::where('user_id', $userId)
                    ->where('role_id', $roleId)
                    ->where(function ($q) use ($countryId) {
                        foreach ($countryId as $c) {
                            $q->orWhereJsonContains('country_id', $c);
                        }
                    })
                    ->where(function ($q) use ($clientId) {
                        foreach ($clientId as $c) {
                            $q->orWhereJsonContains('client_id', $c);
                        }
                    })
                    ->where(function ($q) use ($departmentId) {
                        foreach ($departmentId as $d) {
                            $q->orWhereJsonContains('user_dept_id', $d);
                        }
                    })
                    ->exists();
                    if (!$existsInAuthUserPerms) {
                        AuthUserPerms::create([
                            'user_id'           => $userId,
                            'role_id'           => $roleId,
                            'user_type'         => null,
                            'country_id'        => json_encode($countryId),
                            'client_id'         => json_encode($clientId),
                            'user_dept_id'      => json_encode($departmentId),
                            'org_hier_level_id' => null,
                            'hierarchy_details' => null,
                        ]);
                    } else {
                        $duplicateMessages[] = "Already Added (AuthUserPerms)";
                    }
                    foreach ($countryId as $cId) {
                        foreach ($clientId as $clId) {
                            foreach ($departmentId as $dId) {
                                $existsInModelHasRoles = DB::table('model_has_roles')->where([
                                    'role_id'        => $roleId,
                                    'model_type'     => User::class,
                                    'model_id'       => $userId,
                                    'client_id'      => $clId,
                                    'department_id'  => $dId,
                                    'country_id'     => $cId,
                                    'org_hier_level_id' => null,
                                ])->exists();

                                if (!$existsInModelHasRoles) {
                                    DB::table('model_has_roles')->insert([
                                        'role_id'        => $roleId,
                                        'model_type'     => User::class,
                                        'model_id'       => $userId,
                                        'role_selection' => null,
                                        'client_id'      => $clId,
                                        'department_id'  => $dId,
                                        'country_id'     => $cId,
                                        'org_hier_level_id' => null,
                                    ]);
                                } else {
                                    $duplicateMessages[] = "Already Added (model_has_roles)";
                                }
                            }
                        }
                    }
                 }
                }
            }
            DB::commit();
            if (count($duplicateMessages)) {
                return redirect()->route('users.edit', $id)->with([
                    'success' => 'Already Added.'
                ]);
            }
            return redirect()->route('users.edit', $id)->with('success', 'User roles and hierarchy updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }



    public function generate_keycloak_token()
    {
        $KEYCLOAK_URL = rtrim(env('KEYCLOAK_BASE_URL'), '/') . '/realms/' . env('KEYCLOAK_REALM') . '/protocol/openid-connect/token';
        $KEYCLOAK_USERNAME = env('KEYCLOAK_USERNAME');
        $KEYCLOAK_PASSWORD = env('KEYCLOAK_PASSWORD');
        $KEYCLOAK_CLIENT_ID = env('KEYCLOAK_CLIENT_ID');
        if ($KEYCLOAK_URL && $KEYCLOAK_USERNAME && $KEYCLOAK_PASSWORD && $KEYCLOAK_CLIENT_ID) {
            // Generate keycloak token
            $response = Http::asForm()->post($KEYCLOAK_URL, [
                'grant_type' => 'password',
                'client_id' => $KEYCLOAK_CLIENT_ID,
                'username' => $KEYCLOAK_USERNAME,
                'password' => $KEYCLOAK_PASSWORD,
            ]);

            // Check if the response is successful and contains the access token
            if ($response->successful()) {
                $responseData = $response->json();  // Get the response as an array
                return $responseData['access_token'] ?? null; // Return the access token if available
            } else {
                // Handle error case where the response is not successful
                return response()->json(['error' => 'Failed to retrieve token', 'message' => $response->body()], 500);
            }
        } else {
            return response()->json('No Keycloak environment found', 404);
        }
    }



    public function keycloak_users_list(Request $request)
    {
        $is_fresh = $request->isFresh;
        $username = $request->username;
        $user_list = Cache::get('user_list');
        $token = $this->generate_keycloak_token();
        $KEYCLOAK_URL = rtrim(env('KEYCLOAK_BASE_URL'), '/') . '/admin/realms/' . env('KEYCLOAK_REALM') . '/users';
        if ($is_fresh === "true") {
            $user_list_response = Http::withToken($token)->get($KEYCLOAK_URL, [
                'timeout' => 300, // Response timeout
            ]);
            $user_list = $user_list_response->getBody()->getContents();
            Cache::put('user_list', $user_list, 3600);
        } elseif ($username != null) {
            $user_list_response = Http::withToken($token)->get($KEYCLOAK_URL, [
                'username' => $username,
                'timeout' => 300,
            ]);
            $user_list = $user_list_response->getBody()->getContents();
        } elseif (!$user_list) {
            $user_list_response = Http::withToken($token)->get($KEYCLOAK_URL, [
                'timeout' => 300,
            ]);
            $user_list = $user_list_response->getBody()->getContents();
            Cache::put('user_list', $user_list, 3600);
        }

        // Convert the JSON response to an array
        $user_list = json_decode($user_list, true);
        // Extract only 'username' and 'id' from the user list
        $filtered_user_list = [];
        foreach ($user_list as $user) {
            // Check if project-role exists and contains '6'
            $roles = $user['attributes']['project-role'] ?? [];

            if (in_array('6', $roles)) {
                if (isset($user['username']) && isset($user['id'])) {
                    $filtered_user_list[] = [
                        'id' => $user['id'],
                        'username' => $user['username'],
                    ];
                }
            }
        }

        if ($request->ajax()) {
            // Convert the array to a collection
            $filtered_user_list_collection = collect($filtered_user_list);

            // Return DataTable response for AJAX requests
            return DataTables::of($filtered_user_list_collection)
                ->addColumn('action', function ($data) {
                    return ' <button class="btn btn-light-success icon-btn b-r-4 add_to_database" data-username="' . base64_encode($data['username']) . '" data-id="' . base64_encode($data['id']) . '"  type="button">
                                <iconify-icon icon="line-md:arrow-align-right"></iconify-icon>
                            </button>';
                })
                ->make(true);
        }
        return view('admin.users.keycloak_users_list', [
            'user_list' => $filtered_user_list,
            'is_fresh' => $is_fresh,
        ]);
    }
    public function keycloak_users_list_update(Request $request)
    {
        $keycloakId = base64_decode($request->keycloak_id);
        $username = base64_decode($request->username);
        // Assuming your table is named 'users' and you have 'keycloak_id' column
        $exists = DB::table('users')->where('keycloak_id', $keycloakId)->exists();
        if ($exists) {
            return response()->json([
                'status' => 'exists',
                'message' => 'User already added.'
            ], 200);
        }

        // Insert new user
        DB::table('users')->insert([
            'keycloak_id' => $keycloakId,
            'account_title' => $username,
            'username' => $username,
            'created_at' => now(),
            'updated_at' => now(),
            'created_by' => Auth::id(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'User added successfully.'
        ], 200);
    }
    public function users_remove_permissions(Request $request)
    {
        $userId = $request->userId;

        // 1. Delete the specific permission record
        AuthUserPerms::where('id', $request->id)
            ->where('role_id', $request->role_id)
            ->delete();

        // 2. Also remove role from model_has_roles
        DB::table('model_has_roles')
            ->where('model_id', $userId)
            ->where('role_id', $request->role_id)
            ->where('model_type', User::class)
            ->delete();

        // 3. Get remaining role_ids for the user
        $remainingRoles = AuthUserPerms::where('user_id', $userId)
            ->pluck('role_id')
            ->unique()
            ->toArray();

        // 4. Sync user roles
        $user = User::find($userId);
        if ($user) {
            $user->roles()->sync($remainingRoles);

            // Refresh the authenticated user instance
            auth()->setUser($user->fresh());
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Role and permission removed successfully.'
        ]);
    }

    public function users_fetch_heierarchy(Request $request)
    {
        $id = $request->id;
        $user = $request->users;

        $permission = AuthUserPerms::where('id', $id)->latest('id')->firstOrFail();

        $hierarchyNames = $user['hierarchy_details'] ? Cache::remember("hierarchy_names_{$permission->id}", now()->addHours(24), function () use ($permission) {
            try {
                // Ensure hierarchy_levels is parsed as array
                $hierarchy_levels = is_array($permission['hierarchy_details'])
                    ? $permission['hierarchy_details']
                    : json_decode($permission['hierarchy_details'], true);
                $names = [];

                // Fetch hierarchy level IDs from controller
                $request = Request::create('/hierLevels', 'GET', ['clientId' => $permission->client_id]);
                $levels_response = app(HierarchyController::class)->getClientHierLevels($request)->getData(true);
                $levels = $levels_response['success'] ? $levels_response['data'] : [];

                foreach ($hierarchy_levels as $index => $level) {
                    $hd_id = isset($level['org_hier_id']) ? (string) $level['org_hier_id'] : null;
                    $hl_id = isset($level['org_hier_level_id']) ? (string) $level['org_hier_level_id'] : null;

                    if (!$hd_id || !$hl_id) {
                        $names[] = 'Unknown (Missing ID)';
                        continue;
                    }

                    $parent_hd_id = $index > 0 && isset($hierarchy_levels[$index - 1]['org_hier_id'])
                        ? $hierarchy_levels[$index - 1]['org_hier_id']
                        : null;

                    $request = Request::create('/orgHierDetail', 'GET', [
                        'hl_id' => $hl_id,
                        'parent_hd_id' => $parent_hd_id,
                        'clientId' => $permission->client_id,
                        'countryId' => $permission->pms_country_id,
                    ]);

                    $response = app(HierarchyController::class)->orgHierDetail($request)->getData(true);

                    if ($response['success'] && isset($response['hlDetails'][$hd_id])) {
                        $names[] = $response['hlDetails'][$hd_id];
                    } else {
                        $names[] = 'Unknown';
                    }
                }
                return implode(' ، ', $names);
            } catch (\Exception $e) {
                return 'Unknown';
            }
        }) : '';
        return response()->json([
            'success' => true,
            'data' => [
                'hierarchy' => $hierarchyNames,
            ]
        ]);
    }


    public function updateScheduleDelay(Request $request)
    {
        $schedule = ScheduleDelay::where('user_id', $request->id)->first();

        if ($schedule) {
            if ($request->status == 1) {
                // Activate
                $schedule->update([
                    'schedule_delay' => 1,
                    'activated_at' => Carbon::parse($request->activated_at)->format('Y-m-d H:i:s'),
                    'deactivated_at' => null, // Reset on activate
                ]);
            } else {
                // Deactivate -> activated_at purana hi rahega
                $schedule->update([
                    'deactivated_at' => Carbon::parse($request->deactivated_at)->format('Y-m-d H:i:s'),
                ]);
            }
        } else {
            // Agar pehli dafa create karna ho
            $schedule = ScheduleDelay::create([
                'user_id' => $request->id,
                'schedule_delay' => $request->status,
                'activated_at' => $request->status == 1
                    ? Carbon::parse($request->activated_at)->format('Y-m-d H:i:s')
                    : null,
                'deactivated_at' => $request->status == 0
                    ? Carbon::parse($request->deactivated_at)->format('Y-m-d H:i:s')
                    : null,
            ]);
        }

        return response()->json(['success' => true, 'data' => $schedule]);
    }


}
