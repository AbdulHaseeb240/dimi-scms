<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\{RedirectResponse, Request};
use Illuminate\View\View;
use App\Http\Requests\Roles\{StoreRolesRules, UpdateRoleRequest};

use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function __construct()
    {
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
    public function index(): View
    {
        $roles = Role::whereNotIn('id', [1])->get();  // Get all roles except the one with ID 1
        // $currentUserRole = Auth::user()->getRoleNames()->first();  // Get the role of the logged-in user

        // $permissions = Auth::user()->getAllPermissions();  // This will fetch all the permissions assigned to the user
        // return $permissions;
        return view('admin.roles.list', compact('roles'));  // Pass both roles and current user role to the view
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
            // dd($permissionNames);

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
        DB::table("roles")->where('id', $id)->delete();
        return redirect()->route('roles.index')
            ->with('success', 'Role deleted successfully');
    }
}
