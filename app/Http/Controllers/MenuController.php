<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\{RedirectResponse, Request};
use Illuminate\View\View;
use App\Http\Requests\Menu\{StoreMenuRules, UpdateMenuRules};
use App\Models\{Menu};
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\{Auth, Session};

class MenuController extends Controller
{
    public function __construct()
    {
        // Permissions for 'menu-list', 'menu-create', 'menu-edit', and 'menu-delete'
        $this->middleware('permission:menu-list|menu-create|menu-edit|menu-delete', ['only' => ['index', 'store']]);

        // Specific permission for 'menu-create'
        $this->middleware('permission:menu-create', ['only' => ['create', 'store']]);

        // Specific permission for 'menu-edit'
        $this->middleware('permission:menu-edit', ['only' => ['edit', 'update']]);

        // Specific permission for 'menu-delete'
        $this->middleware('permission:menu-delete', ['only' => ['destroy']]);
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
            $menu = Menu::with('parent')
                ->select('id', 'title', 'icon', 'route', 'permission_name', 'parent_id', 'sort_order', 'status', 'created_at', 'updated_at')
                ->orderByRaw('
                CASE 
                    WHEN parent_id IS NULL THEN id
                    ELSE parent_id
                END, 
                parent_id IS NOT NULL, 
                sort_order
            ');

            return DataTables::of($menu)
                ->addColumn('parent_title', function ($row) {
                    return $row->parent_id ? optional($row->parent)->title : '-';
                })
                ->addColumn('action', function ($menu) {
                    if (Auth::user()->can('menu-edit')) {
                        return '<a href="' . route('menus.edit', $menu->id) . '" class="btn btn-light-success icon-btn b-r-4">
                                <i class="ti ti-edit text-success"></i></a>';
                    }
                    if (Auth::user()->can('menu-delete')) {
                        return '<form action="' . route('menus.destroy', $menu->id) . '" method="POST" style="display:inline;">
                                ' . csrf_field() . method_field('DELETE') . '
                                <button type="submit" class="btn btn-light-danger icon-btn b-r-4" onclick="return confirm(\'Are you sure?\')">
                                    <i class="ti ti-trash text-danger"></i></button>
                                </form>';
                    }
                })
                ->rawColumns(['action']) // enable raw HTML for buttons
                ->make(true);
        }

        return view('admin.menus.list');
    }

    public function create()
    {
        $parentMenu = Menu::whereNull('route')->get();
        return view('admin.menus.create', compact('parentMenu'));
    }

    public function store(StoreMenuRules $request): RedirectResponse
    {
        // Convert empty parent_id to null
        $parentId = $request->filled('parent_id') ? $request->parent_id : null;
        $lastSortOrder = Menu::max('sort_order'); // Get the maximum sort_order value
        $nextSortOrder = $lastSortOrder ? $lastSortOrder + 1 : 1; // If there's no existing sort_order, start from 1
        // Create an instance of Menu and set attributes manually
        $menu = new Menu();
        $menu->title = $request->title;
        $menu->route = $request->filled('route') ? $request->route : null;
        $menu->permission_name = $request->permission_name;
        $menu->parent_id = $parentId;
        $menu->sort_order = $nextSortOrder;
        $menu->status = 1;
        // Save the menu to the database
        $menu->save();

        // Redirect with success message
        return redirect()->route('menus.index')->with('success', 'Menu created successfully.');
    }

    public function edit($id): View
    {
        $parents = Menu::find($id);
        $parentMenu = Menu::whereNull('route')->get();

        return view('admin.menus.edit', compact('parents', 'parentMenu'));
    }

    public function update($id, UpdateMenuRules $request)
    {
        $parentId = (int) $request->filled('parent_id') ? $request->parent_id : null;


        $menu = Menu::find($id);
        $menu->title = $request->title;
        $menu->icon = $request->icon;
        $menu->route = $request->filled('route') ? $request->route : null;
        $menu->permission_name = $request->permission_name;
        $menu->parent_id = $parentId;
        // Save the menu to the database
        $menu->update();


        return redirect()->route('menus.index')->with('success', 'Menu updated successfully.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('menus.index')->with('success', 'Menu deleted successfully.');
    }
}
