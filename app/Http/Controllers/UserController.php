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
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class UserController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:user-list', ['only' => ['user_list']]);
        $this->middleware('permission:user-create', ['only' => ['user_form', 'save_user']]);
    }

    public function user_form()
    {
        $data['roles'] = Role::pluck('id', 'name');

        return view('users/user_form', $data);
    }

    public function add_user(Request $request)
    {
        $request->validate([
            'account_title' => ['required', 'max:100', new AlphaSpaceUnicode],
            'username' => 'required||min:5|max:50|alpha_dash|unique:users,username,' . $request->id,
            'password' => 'required',
            'role' => 'required|Numeric',
            'province_id' => 'required|Numeric',
            'division_id' => ($request->role == ROLE_PROVINCE) ? '' : 'required|Numeric',
            'district_id' => (in_array($request->role, [ROLE_PROVINCE, ROLE_DIVISION])) ? '' : 'required|Numeric',
            'tehsil_id' => (in_array($request->role, [ROLE_PROVINCE, ROLE_DIVISION, ROLE_DISTRICT])) ? '' : 'required|Numeric',
            'city_id' => (in_array($request->role, [ROLE_PROVINCE, ROLE_DIVISION, ROLE_DISTRICT, ROLE_TEHSIL])) ? '' : 'required|Numeric',
        ]);

        $user = new User();
        $user->account_title    = $request->account_title;
        $user->username         = $request->username;
        $user->password         = Hash::make($request->password);
        $user->country_id       = COUNTRY_ID;
        $user->country_title    = COUNTRY_TITLE;
        $user->province_id      = $request->province_id;
        $user->province_title   = get_province_title($request->province_id);
        $user->division_id      = $request->division_id;
        $user->division_title   = get_division_title($request->division_id);
        $user->district_id      = $request->district_id;
        $user->district_title   = get_district_title($request->district_id);
        $user->tehsil_id        = $request->tehsil_id;
        $user->tehsil_title     = get_tehsil_title($request->tehsil_id);
        $user->city_id          = $request->city_id;
        $user->city_title       = get_city_title($request->city_id);
        $user->is_enable        = 1;
        $user->created_by       = Auth::id();

        $result = $user->save();
        $user->assignRole($request->input('role'));

        if ($result) {
            Session::flash('success', 'آپ کا ڈیٹا محفوظ ھوگیا ہے!');
            return redirect('user_list');
        }
    }

    public function edit_user($id)
    {
        $id = base64_decode($id);
        $data['roles'] = Role::orderBy('id', 'desc')->pluck('name', 'id');
        $data['user'] = User::find($id);
        $data['userRole'] = $data['user']->roles->pluck('name', 'id')->all();
        return view('users/user_edit', $data);
    }

    public function update_user(Request $request, $id)
    {
        $request->validate([
            'account_title' => ['required', 'max:100', new AlphaSpaceUnicode],
            'role' => 'required|numeric',
            // 'province_id' => 'required|numeric',
            // 'division_id' => ($request->role == ROLE_PROVINCE) ? '' : 'required|numeric',
            // 'district_id' => (in_array($request->role, [ROLE_PROVINCE, ROLE_DIVISION])) ? '' : 'required|numeric',
            // 'tehsil_id' => (in_array($request->role, [ROLE_PROVINCE, ROLE_DIVISION])) ? '' : 'required|numeric',
            // 'city_id' => (in_array($request->role, [ROLE_PROVINCE, ROLE_DIVISION])) ? '' : 'required|numeric',
        ]);
        
        // Decode the user ID
        $id = base64_decode($id);
        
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
        
            // Remove existing roles
            DB::table('model_has_roles')->where('model_id', $id)->delete();
        
            // Get role ID from request
            $roleId = $request->input('role');
        
            // Find role by ID and assign using name
            $role = Role::find($roleId);
            if ($role) {
                $user->assignRole($role->name); // ✅ Use role name instead of ID
            } else {
                return response()->json(['error' => 'Invalid role provided or role does not exist.'], 400);
            }
        
            Session::flash('success', 'آپ کا ڈیٹا تبدیل ہوگیا ہے!');
            return redirect('user_list');
        } else {
            return response()->json(['error' => 'User not found.'], 404);
        }
        
        
    }

    public function user_list(Request $request)
    {

        // $data['roles'] = Role::pluck('id','name');

        // if ($request->ajax()) {
        $data = DB::table('users')
            ->leftJoin('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
            ->leftJoin('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->select(
                'users.id',
                'users.keycloak_id',
                'users.account_title',
                'users.username',
                'roles.name as role_name',
                'users.province_id',
                'users.province_title',
                'users.division_id',
                'users.division_title',
                'users.district_id',
                'users.district_title',
                'users.tehsil_id',
                'users.tehsil_title',
                'users.city_id',
                'users.city_title',
                'users.is_enable'
            );
        // ->whereNotIn('users.id', [1, 2]);

        if ($request->has('account_title') && $request->input('account_title')) {
            $data->where('account_title', 'like', '%' . $request->input('account_title') . '%');
        }
        if ($request->has('province_id') && $request->input('province_id')) {
            $data->where('province_id', $request->input('province_id'));
        }
        if ($request->has('division_id') && $request->input('division_id')) {
            $data->where('division_id', $request->input('division_id'));
        }
        if ($request->has('district_id') && $request->input('district_id')) {
            $data->where('district_id', $request->input('district_id'));
        }
        if ($request->has('tehsil_id') && $request->input('tehsil_id')) {
            $data->where('tehsil_id', $request->input('tehsil_id'));
        }
        if ($request->has('city_id') && $request->input('city_id')) {
            $data->where('city_id', $request->input('city_id'));
        }
        if ($request->has('role_id') && $request->input('role_id')) {
            $data->where('model_has_roles.role_id', $request->input('role_id'));
        }

        $data = $data->get();
        // return Datatables::of($data)
        //     ->addIndexColumn()
        //     ->addColumn('action', function ($row) {
        //         return '<a href="user_edit/' . base64_encode($row->id) . '"><i data-feather="edit"></i></a>';
        //     })

        //     ->rawColumns(['action', 'status'])
        //     ->make(true);
        // }

        return view('users.user_list', compact('data'));
    }

    public function change_status(Request $request)
    {
        $id         = $request->id;
        $is_enable  = $request->is_enable;
        $route      = $request->route;

        switch ($route) {
            case 'user_list':
                $res = User::where('id', $id)->update(['is_enable' => $is_enable]);
                break;
        }

        if ($res) {
            $status = 'success';
            $msg = 'اسٹیٹس تبدیل ہوگیا ہے۔';
        } else {
            $status = 'success';
            $msg = 'ایرر';
        }
        return response()->json(['status' => $status, 'message' => $msg]);
    }
}
