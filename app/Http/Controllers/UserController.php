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
use Illuminate\Support\Facades\Session;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Cache;
use App\Services\KpisApiService;
use App\Models\{UserRoleLevelDetail, AuthUserPerms, User};

class UserController extends Controller
{
    protected $kpisApiService;
    function __construct(KpisApiService $kpisApiService)
    {
        $this->kpisApiService = $kpisApiService;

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
            $query = User::leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                ->leftJoin('roles', 'roles.id', '=', 'model_has_roles.role_id')
                ->select(
                    'users.id as id',
                    'users.keycloak_id as keycloak_id',
                    'users.account_title as account_title',
                    'users.username as username',
                    'roles.name as role_name',
                    'users.province_title as province_title',
                    'users.division_title as division_title',
                    'users.district_title as district_title',
                    'users.tehsil_title as tehsil_title',
                    'users.city_title as city_title',
                    'users.is_enable as is_enable'
                )
                ->whereNotIn('users.id', [0]);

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

    public function editFormHtml()
    {
        $data['selections'] = ['Nigran', 'Shuba Zimadar'];
        $id = Auth::id();
        $data['roles'] = Role::orderBy('id', 'desc')->pluck('name', 'id');
        $data['user'] = User::find($id);
        $data['userRole'] = $data['user']->roles->pluck('name', 'id')->all();
        $params = [
            'activate' => 1,
            'order_by' => 'id',
            'order_type' => 'asc',
        ];
        $data['countries']['data'] = $this->kpisApiService->getCountries($params);
        return view('admin.users.edit-form-html', compact('data'));
    }
    public function edit($id)
    {
        $selections = ['Nigran', 'Shuba Zimadar'];
        $countries = [];
        $authId = Auth::id();

        $data['roles'] = Role::orderBy('id', 'desc')->pluck('name', 'id');
        $data['user'] = User::find($id);
        $data['userRole'] = $data['user']->roles->pluck('name', 'id')->all();
        $response = $this->kpisApiService->getCountries([
            'activate' => 1,
            'order_by' => 'id',
            'order_type' => 'asc',
        ]);

        if ($response['status'] === 'success') {
            $countries = $response['data'];
        }
<<<<<<< HEAD
=======

        $authUserPerms = AuthUserPerms::where('user_id', $authId)->get();

        $rawData = DB::table('user_role_level_detail as urld')
            ->join('user_role_levels as url', 'urld.user_role_level_id', '=', 'url.id')
            ->where('url.user_id', $authId)
            ->select('urld.org_hier_level_id', 'urld.org_hier_id')
            ->get();

        $userRoleLevelDetail = $rawData->groupBy('org_hier_level_id')->map(function ($items) {
            return $items->pluck('org_hier_id')->all();
        });




        $data['authUserPerms'] = $authUserPerms;
        $data['userRoleLevelDetail'] = $userRoleLevelDetail;
        // dd($data['userRoleLevelDetail']);
        return view('admin.users.edit', compact('data', 'countries', 'selections'));
    }

    // public function update(Request $request, $id)
    // {

    //     dd($request->all());
    //     $request->validate([
    //         'account_title' => 'required',
    //         'role' => 'required',
    //     ]);

    //     // Fetch the post data
    //     $post_data = Arr::except($request->toArray(), ['role']);
    //     $post_data['country_id'] = COUNTRY_ID;
    //     $post_data['country_title'] = COUNTRY_TITLE;
    //     $post_data['updated_by'] = Auth::id();

    //     // Find the user
    //     $user = User::find($id);

    //     if ($user) {
    //         // Update user info
    //         $user->update($post_data);

    //         // Get role IDs from request
    //         $roleIds = $request->input('role');

    //         // Get role names from IDs
    //         $roleNames = Role::whereIn('id', $roleIds)->pluck('name')->toArray();
    //         // Sync roles (removes old roles and assigns new ones)
    //         $user->syncRoles($roleNames);
    //         Session::flash('success', 'آپ کا ڈیٹا تبدیل ہوگیا ہے!');
    //         return redirect('users');
    //     } else {
    //         return response()->json(['error' => 'User not found.'], 404);
    //     }
    // }
>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)

        // Fetch the latest permissions, ensuring no caching issues
        $data['authUserPerms'] = AuthUserPerms::where('user_id', $id)
            ->latest('id') // Ensure the latest records are fetched
            ->get();

        return view('admin.users.edit', compact('data', 'countries', 'selections'));
    }
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $userId = $id;
<<<<<<< HEAD
            $roleIds = [];
=======
            $roleIds = []; // To collect all role IDs for sync
>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)

            foreach ($request->permissions as $permission) {
                $roleId = $permission['role'] ?? null;
                $roleSelection = $permission['role_selection'] ?? null;
                $countryId = $permission['pms_country_id'] ?? null;
                $clientId = $permission['client_id'] ?? null;
                $departmentId = $permission['department_id'] ?? null;
<<<<<<< HEAD
                $hlId = $permission['level'] ?? null;
                $hierarchyDetails = isset($permission['hierarchy_details']) ? json_decode($permission['hierarchy_details'], true) : [];
=======
                $hlId = $permission['level'] ?? null; // This is org_hier_level_id
                $hierarchyLevels = $permission['hierarchy_levels'] ?? [];
>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)

                if (!$roleId || !$hlId) {
                    continue; // Skip invalid records
                }

<<<<<<< HEAD
=======
                // 1. Create or update AuthUserPerms
>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)
                $userRoleLevel = AuthUserPerms::updateOrCreate(
                    [
                        'user_id' => $userId,
                        'role_id' => $roleId
                    ],
                    [
                        'client_id' => $clientId,
                        'user_dept_id' => $departmentId,
                        'user_type' => $roleSelection,
                        'country_id' => $countryId,
                        'org_hier_level_id' => $hlId,
                        'hierarchy_details' => $hierarchyDetails
                    ]
                );

<<<<<<< HEAD
                $roleIds[] = $roleId;
=======
                // 2. Insert or update UserRoleLevelDetail
                if (is_array($hierarchyLevels) && count($hierarchyLevels) > 0) {
                    foreach ($hierarchyLevels as $hierarchyId) {
                        UserRoleLevelDetail::updateOrCreate(
                            [
                                'user_role_level_id' => $userRoleLevel->id,
                                'org_hier_level_id' => $hlId,
                                'org_hier_id' => $hierarchyId
                            ],
                            []
                        );
                    }
                }

                // 3. Collect role ID for sync later
                $roleIds[] = $roleId;
            }

            // Sync roles in pivot table
            $user = User::find($userId);
            if ($user && count($roleIds) > 0) {
                $user->roles()->sync($roleIds);
>>>>>>> 7e49159 (set user hierarchy and role  hierarchy)
            }

            $user = User::find($userId);
            if ($user && count($roleIds) > 0) {
                $user->roles()->sync($roleIds);
            }

            DB::commit();

            // Redirect to edit page to trigger prefilling
            return redirect()->route('users.edit', $id)->with('success', 'User roles and hierarchy saved successfully.');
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
        // 1. Delete the specific permission record
        AuthUserPerms::where('id', $request->id)
            ->where('role_id', $request->role_id)
            ->delete();

        // 2. Get remaining role_ids for the user
        $remainingRoles = AuthUserPerms::where('user_id', Auth::id())
            ->pluck('role_id')
            ->unique()
            ->toArray();

        // 3. Sync remaining roles
        $user = User::find(Auth::id());
        if ($user) {
            $user->roles()->sync($remainingRoles);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Permission removed and roles synced successfully.'
        ]);
    }

}
