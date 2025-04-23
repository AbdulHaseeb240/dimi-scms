<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\User;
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

class UserController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:user-list', ['only' => ['index']]);
        $this->middleware('permission:user-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:user-edit', ['only' => ['edit', 'update']]);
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

    public function edit($id)
    {
        $data['roles'] = Role::orderBy('id', 'desc')->pluck('name', 'id');
        $data['user'] = User::find($id);
        $data['userRole'] = $data['user']->roles->pluck('name', 'id')->all();
        return view('admin.users.edit', $data);
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'account_title' => 'required',
            'role' => 'required',
        ]);

        // Fetch the post data
        $post_data = Arr::except($request->toArray(), ['role']);
        $post_data['country_id'] = COUNTRY_ID;
        $post_data['country_title'] = COUNTRY_TITLE;
        $post_data['updated_by'] = Auth::id();

        // Find the user
        $user = User::find($id);

        if ($user) {
            // Update user info
            $user->update($post_data);

            // Get role IDs from request
            $roleIds = $request->input('role');

            // Get role names from IDs
            $roleNames = Role::whereIn('id', $roleIds)->pluck('name')->toArray();
            // Sync roles (removes old roles and assigns new ones)
            $user->syncRoles($roleNames);
            Session::flash('success', 'آپ کا ڈیٹا تبدیل ہوگیا ہے!');
            return redirect('users');
        } else {
            return response()->json(['error' => 'User not found.'], 404);
        }
    }
}
