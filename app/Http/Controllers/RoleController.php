<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\{RedirectResponse, Request};
use Illuminate\View\View;
use App\Http\Requests\Roles\{StoreRolesRules, UpdateRoleRequest};

use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class RoleController extends Controller
{
    public function __construct()
    {
        // Permissions for 'role-list', 'role-create', 'role-edit', and 'role-delete'
        // $this->middleware('permission:role-list|role-create|role-edit|role-delete', ['only' => ['index', 'store']]);

        // // Specific permission for 'role-create'
        // $this->middleware('permission:role-create', ['only' => ['create', 'store']]);

        // // Specific permission for 'role-edit'
        // $this->middleware('permission:role-edit', ['only' => ['edit', 'update']]);

        // // Specific permission for 'role-delete'
        // $this->middleware('permission:role-delete', ['only' => ['destroy']]);
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request): View|\Illuminate\Http\JsonResponse
    {
        if ($request->ajax()) {
            // Query to fetch the roles excluding role ID 1
            $query = Role::whereNotIn('id', [0]);

            // Return DataTable response for AJAX requests
            return DataTables::of($query)
                ->addColumn('action', function ($role) {
                    return '<a href="' . route('roles.edit', $role->id) . '" class="btn btn-light-success icon-btn b-r-4">
                            <i class="ti ti-edit text-success"></i>
                        </a>';
                    // <a href="' . route('roles.edit', $role->id) . '" class="btn btn-light-success icon-btn b-r-4 "></a>';
                })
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

        return view('admin.roles.create', compact('permission'));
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
    public function ASDshow($id): View
    {
        $role = Role::find($id);
        $rolePermissions = Permission::join("role_has_permissions", "role_has_permissions.permission_id", "=", "permissions.id")
            ->where("role_has_permissions.role_id", $id)
            ->get();

        return view('admin.roles.show', compact('role', 'rolePermissions'));
    }

    /**
     * Show the form for editing the specified resource.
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

        return view('admin.roles.edit', compact('role', 'permission', 'rolePermissions'));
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
            // dd($validNames); // Yeh line add karo before syncPermissions
            dd($role->guard_name);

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
        DB::table("roles")->where('id', $id)->delete();
        return redirect()->route('roles.index')
            ->with('success', 'Role deleted successfully');
    }
}
