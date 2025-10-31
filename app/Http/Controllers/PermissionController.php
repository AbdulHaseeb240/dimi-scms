<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\{RedirectResponse, Request};
use Illuminate\View\View;

use App\Http\Requests\Permission\{StorePermissionRules, UpdatePermissionRequest};

use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\{Auth, Session};
use Spatie\Permission\PermissionRegistrar;

class PermissionController extends Controller
{
    public function __construct()
    {
        // Permissions for 'permission-list', 'permission-create', 'permission-edit', and 'permission-delete'
        $this->middleware('permission:permission-list|permission-create|permission-edit|permission-delete', ['only' => ['index', 'store']]);

        // Specific permission for 'permission-create/store'
        $this->middleware('permission:permission-create', ['only' => ['create']]);
        $this->middleware('permission:permission-store', ['only' => ['store']]);

        // Specific permission for 'permission-edit/update'
        $this->middleware('permission:permission-edit', ['only' => ['edit']]);
        $this->middleware('permission:permission-update', ['only' => ['update']]);

        // Specific permission for 'permission-delete'
        $this->middleware('permission:permission-delete', ['only' => ['destroy']]);
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request): View|\Illuminate\Http\JsonResponse
    {
        // $permissions = Permission::all();
        if ($request->ajax()) {
            // Query to fetch the roles excluding role ID 1
            $query = Permission::select('id', 'title','name', 'parent_id')
                ->orderByRaw('
                CASE 
                    WHEN parent_id IS NULL THEN id 
                    ELSE parent_id 
                END ASC,
                parent_id IS NULL DESC
            ');
            // Return DataTable response for AJAX requests
            return DataTables::of($query)
                ->addColumn('action', function ($permission) {
                    if (Auth::user()->can('permission-edit')) {
                        return '<a href="' . route('permissions.edit', $permission->id) . '" class="btn btn-light-success icon-btn b-r-4">
                            <i class="ti ti-edit text-success"></i></a>';
                    }
                })
                ->make(true);
        }

        return view('admin.permissions.list');
    }

    public function create(): View
    {
        $parentPermissions = Permission::whereNull('parent_id')->get();
        return view('admin.permissions.create', compact('parentPermissions'));
    }

    public function store(StorePermissionRules $request): RedirectResponse
    {
        // Create a new permission
        Permission::create([
            'title' => $request->title,
            'name' => $request->name,
            'route' => $request->route,
            'guard_name' => 'web',
            'parent_id' => $request->parent_id ? (int) $request->parent_id : null,
        ]);

        // Clear the permission cache
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Redirect back with success message
        return redirect()->route('permissions.index')->with('success', 'Permission created successfully!');
    }

    public function edit($id): View
    {
        $parentPermissions = Permission::whereNull('parent_id')->get();
        $permission = Permission::where('id', $id)->first();
        return view('admin.permissions.edit', compact('permission', 'parentPermissions'));
    }
    public function update(Request $request, $id): RedirectResponse
    {
        $permission = Permission::find($id);
        $post_data['title'] = $request->title;
        $post_data['name'] = $request->name;
        $post_data['guard_name'] = 'web';
        $post_data['route'] = $request->route;
        $post_data['parent_id'] = (int) $request->parent_id;
        if ($permission) {
            $permission->update($post_data);
        }

        return redirect()->route('permissions.index')
            ->with('success', 'Role updated successfully');
    }
}
