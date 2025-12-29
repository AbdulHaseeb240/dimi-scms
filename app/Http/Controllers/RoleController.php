<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\{Permission, AuthUserPerms};
use Illuminate\Http\{RedirectResponse, Request};
use Illuminate\View\View;
use App\Http\Requests\Roles\{StoreRolesRules, UpdateRoleRequest};
use Illuminate\Support\Facades\Cache;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\{Auth, Session, Gate};
use App\Services\KpisApiService;

class RoleController extends Controller
{
    protected $user_id;
    protected $kpisApiService;

    public function __construct(KpisApiService $kpisApiService)
    {
        $this->kpisApiService = $kpisApiService;
        $this->middleware(function ($request, $next) {
            $this->user_id = Auth::id();
            return $next($request);
        });
        // Permissions for 'role-list', 'role-create', 'role-edit', and 'role-delete'
        $this->middleware('permission:role-list|role-create|role-edit|role-delete', ['only' => ['index', 'store']]);

        // Specific permission for 'role-create'
        $this->middleware('permission:role-create', ['only' => ['create', 'store']]);

        // Specific permission for 'role-edit'
        $this->middleware('permission:role-edit', ['only' => ['edit', 'update']]);

        // Specific permission for 'role-delete'
        $this->middleware('permission:role-delete', ['only' => ['destroy']]);
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request): View|\Illuminate\Http\JsonResponse
    {

        // dd(Auth::user()->getAllPermissions());
        if ($request->ajax()) {
            // Query to fetch the roles excluding role ID 1
            $query = Role::query()
                ->whereNotIn('id', [0]); // unnecessary but okay
            // Normal user sirf apne banaye roles dekhega
            if (Auth::id() != 1) {
                $query->where('created_by', Auth::id());
            }
            return DataTables::of($query)
                ->addColumn('action', function ($role) {
                    if (Gate::allows('role-edit')) {
                        return '<a href="' . route('roles.edit', $role->id) . '" 
                        class="btn btn-light-success icon-btn b-r-4">
                        <i class="ti ti-edit text-success"></i>
                    </a>';
                    }
                    return '';
                })
                ->rawColumns(['action']) // important for HTML buttons
                ->make(true);
        }
        // Return the view for non-AJAX requests
        return view('admin.roles.list');
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(): View
    {
        $permission = Permission::with('children')->whereNull('parent_id')->get();
        $params = [
            'activate' => 1,
            'order_by' => 'id',
            'order_type' => 'asc',
        ];

        $response = $this->kpisApiService->getCountries($params);
        $countries = $response['status'] === 'success' ? $response['data'] : [];
        return view('admin.roles.create', compact('permission', 'countries'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRolesRules $request): RedirectResponse
    {
        try {
            $role = Role::create([
                'name' => $request->input('role_name'),
                'client_id' => $request->input('client_id'),
                'country_id' => $request->input('pms_country_id'),
                'department_id' => $request->input('department_id'),
                'created_by' => Auth::id(),
                'guard_name' => 'web'
            ]);

            $permissionIds = $request->input('permission');
            $permissionNames = Permission::whereIn('id', $permissionIds)->pluck('name')->toArray();

            $role->syncPermissions($permissionNames);

            return redirect()->route('roles.index')
                ->with('success', 'Role created successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('fail', 'Kuch error hua: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function edit($id): View
    {
        $role = Role::find($id);
        $permission = Permission::whereNull('parent_id')  // only top-level
            ->with('children')                           // eager load children
            ->get();
        $rolePermissions = DB::table("role_has_permissions")->where("role_has_permissions.role_id", $id)
            ->pluck('role_has_permissions.permission_id', 'role_has_permissions.permission_id')
            ->all();
        $countries = [];
        $response = $this->kpisApiService->getCountries([
            'activate' => 1,
            'order_by' => 'id',
            'order_type' => 'asc',
        ]);
        if ($response['status'] === 'success') {
            $countries = $response['data'];
        }

        return view('admin.roles.edit', compact('role', 'countries', 'permission', 'rolePermissions'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRoleRequest $request, $id): RedirectResponse
    {
        $role = Role::find($id);
        if ($role) {
            $permissionIds = array_map('intval', $request->input('permission', []));

            // Valid permission names only
            $permissionNames = Permission::whereIn('id', $permissionIds)
                ->where('guard_name', 'web')
                ->pluck('name')
                ->toArray();

            // Optional: Debug here

            // Ensure all names exist
            $validNames = Permission::whereIn('name', $permissionNames)
                ->where('guard_name', 'web')
                ->pluck('name')
                ->toArray();


            $role->syncPermissions($validNames);
        }

        return redirect()->route('roles.index')
            ->with('success', 'Role updated successfully');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id): RedirectResponse
    {
        try {
            DB::table("roles")->where('id', $id)->delete();
            return redirect()->route('roles.index')
                ->with('success', 'Role deleted successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('fail', 'Kuch error hua: ' . $e->getMessage());
        }
    }
    public function showRoleSelection()
    {
        return view('auth.select-role');
    }
    public function storeRoleSelection(Request $request)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = Auth::user();
        $role = Role::findOrFail($request->role_id);

        // Ensure user has the selected role
        if (!$user->hasRole($role->name)) {
            $user->assignRole($role->name);
        }

        // Clear direct permissions
        $user->permissions()->detach();

        $user->syncPermissions($role->permissions);
        // $authUserPerms = AuthUserPerms::where('user_id', $user->id)
        //     ->where('role_id', $request->role_id)
        //     ->where('org_hier_level_id', $request->org_hier_level_id)
        //     ->whereJsonContains('client_id', (int) $request->client_id) 
        //     ->whereJsonContains('country_id', (int) $request->country_id)
        //     ->where('user_type', $request->user_type)
        //     ->whereJsonContains('user_dept_id', (int) $request->user_dept_id)
        //     ->latest('id')
        //     ->first();
        $authUserPerms = AuthUserPerms::where('user_id', $user->id)
            ->where('role_id', $request->role_id)
            ->when(
                $request->org_hier_level_id,
                fn($q) =>
                $q->where('org_hier_level_id', $request->org_hier_level_id)
            )
            ->where('user_type', $request->user_type)
            ->when($request->client_id, function ($q) use ($request) {
                $clientIds = is_array($request->client_id) ? $request->client_id : [$request->client_id];
                $q->where(function ($query) use ($clientIds) {
                    foreach ($clientIds as $id) {
                        $query->orWhereRaw(
                            "(JSON_VALID(client_id) AND JSON_CONTAINS(client_id, ?)) OR client_id = ? OR client_id = ?",
                            [json_encode((string)$id), (int)$id, (string)$id]
                        );
                    }
                });
            })
            ->when($request->country_id, function ($q) use ($request) {
                $countryIds = is_array($request->country_id) ? $request->country_id : [$request->country_id];
                $q->where(function ($query) use ($countryIds) {
                    foreach ($countryIds as $id) {
                        $query->orWhereRaw(
                            "(JSON_VALID(country_id) AND JSON_CONTAINS(country_id, ?)) OR country_id = ? OR country_id = ?",
                            [json_encode((string)$id), (int)$id, (string)$id]
                        );
                    }
                });
            })
            ->when($request->user_dept_id, function ($q) use ($request) {
                $deptIds = is_array($request->user_dept_id) ? $request->user_dept_id : [$request->user_dept_id];
                $q->where(function ($query) use ($deptIds) {
                    foreach ($deptIds as $id) {
                        $query->orWhereRaw(
                            "(JSON_VALID(user_dept_id) AND JSON_CONTAINS(user_dept_id, ?)) OR user_dept_id = ? OR user_dept_id = ?",
                            [json_encode((string)$id), (int)$id, (string)$id]
                        );
                    }
                });
            })
            ->when($request->org_hd_id, function ($q) use ($request) {
                $orgHierIds = is_array($request->org_hd_id)
                    ? $request->org_hd_id
                    : [$request->org_hd_id];
            
                $q->where(function ($query) use ($orgHierIds) {
                    foreach ($orgHierIds as $id) {
                        $query->orWhereRaw(
                            "JSON_CONTAINS(hierarchy_details, ?)",
                            [json_encode(['org_hier_id' => (string) $id])]
                        );
                    }
                });
            })
            ->latest('id')
            ->first();
        session([
            'active_role_id'   => $request->role_id,
            'active_role_name' => $role->name,
            'user_role_levels' => $authUserPerms
        ]);
        // dd($user->permissions()->detach(),$authUserPerms,$user->syncPermissions($role->permissions));

        Session::put('role_selected', true);

        // 🔑 JSON response instead of redirect
        return response()->json([
            'status'       => 'success',
            'redirect_url' => route('dashboard'),
        ]);
    }







    public function switchRole(Request $request)
    {
        $roleId = $request->input('role_id');
        $user = Auth::user();
        if (!$user->roles->contains('id', $roleId)) {
            return response()->json(['message' => 'You don\'t have this role.'], 403);
        }

        // Store both role ID and permissions in session
        $role = Role::with('permissions')->findOrFail($roleId);
        session([
            'active_role_id' => $roleId,
            'active_permissions' => $role->permissions->pluck('name')->toArray()
        ]);

        return response()->json([
            'message' => 'Role switched successfully',
            'role' => $role->name,
        ]);
    }
    public function clients_roles(Request $request)
    {
        $clientIds = is_array($request->clientId) ? $request->clientId : [$request->clientId];
        $role = Role::select('id', 'name', 'client_id', 'department_id')->with('permissions')->whereIn('client_id', $clientIds)->get();
        return response()->json([
            'message' => 'Role switched successfully',
            'data' => $role,
        ]);
    }
}
