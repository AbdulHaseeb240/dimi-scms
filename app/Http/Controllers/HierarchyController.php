<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class HierarchyController extends Controller
{
    protected $kpi_link;

    public function __construct()
    {
        $this->kpi_link = env('KPI_LINK');
    }

    public function get_city_list(Request $request)
    {
        $user = User::where(['id' => Auth::id()])->first();
        $userRole = $user->roles->pluck('id')->first();

        if($user->city_id){
            $response = DB::table('cities')->where('id', $user->city_id)->get();
            return $response->pluck('title', 'id');
        }
        else{
            $parent_id = $request->tehsil_id;
            $response = DB::table('cities')->where('tehsil_id', $parent_id)->get();
            return $response->pluck('title', 'id');
        }
    }

    public function get_society_list(Request $request)
    {
        $user = User::where(['id' => Auth::id()])->first();
        $userRole = $user->roles->pluck('id')->first();

        if($userRole != ROLE_SUPER_ADMIN){
            $parent_id = $user->city_id ?: $request->city_id;
            $response = DB::table('societies')->where('city_id', $parent_id)->get();
            return $response->pluck('title', 'id');
        }
        else{
            $parent_id = $request->city_id;
            $response = DB::table('societies')->where('city_id', $parent_id)->get();
            return $response->pluck('title', 'id');
        }
    }

    public function select_province(Request $request)
    {
        $id = base64_decode($request->id);
        $table = explode('_', $request->table)[0];

        if($table == 'city'){
            $data = DB::table(CITY_TABLE)->find($id);
        }elseif($table == 'survey'){
            $data = DB::table(TRANSACTION_TABLE)->find($id);
        }elseif($table == 'user'){
            $data = DB::table(USER_TABLE)->find($id);
        }elseif($table == 'society'){
            $data = DB::table(SOCIETY_TABLE)->find($id);
        }

        $user = User::where(['id' => Auth::id()])->first();
        $userRole = $user->roles->pluck('id')->first();

        if($userRole != ROLE_SUPER_ADMIN){
            $province = Http::get($this->kpi_link, [
                'hl_id' => KPI_PROVINCE,
                'id' => $user->province_id,
                'activate' => 1,
            ])->json()['data']['orgHierarchyDetails'];
            $list = array_column($province, 'h_detail', 'id');
        }
        else{
            $response = Http::get($this->kpi_link, [
                'hl_id' => KPI_PROVINCE,
                'activate' => 1,
            ])->json()['data']['orgHierarchyDetails'];

            $list = array_column($response, 'h_detail', 'id');
        }

        $option = "<option value=''>صوبہ منتخب فرمائیں</option>";
        foreach ($list as $key => $val){
            $select = ($data->province_id == $key) ? 'selected' : '';
            $option .= '<option value="'.$key.'"' .$select.'>' . $val .'</option>';
        }

        return ['province_list' => $option];
    }

    public function select_division(Request $request)
    {
        $id = base64_decode($request->id);
        $table = explode('_', $request->table)[0];

        if($table == 'city'){
            $data = DB::table(CITY_TABLE)->find($id);
        }elseif($table == 'survey'){
            $data = DB::table(TRANSACTION_TABLE)->find($id);
        }elseif($table == 'user'){
            $data = DB::table(USER_TABLE)->find($id);
        }elseif($table == 'society'){
            $data = DB::table(SOCIETY_TABLE)->find($id);
        }

        $option = "<option value=''>ڈویژن منتخب فرمائیں</option>";
        if(isset($data->division_id)){
            $user = User::where(['id' => Auth::id()])->first();
            $userRole = $user->roles->pluck('id')->first();

            if($userRole != ROLE_SUPER_ADMIN){
                $division = Http::get($this->kpi_link, [
                    'hl_id' => KPI_DIVISION,
                    'parent_hd_id' => $user->province_id,
                    'activate' => 1,
                ])->json()['data']['orgHierarchyDetails'];
                $list = array_column($division, 'h_detail', 'id');
            }
            else{
                $response = Http::get($this->kpi_link, [
                    'hl_id' => KPI_DIVISION,
                    'parent_hd_id' => $data->province_id,
                    'activate' => 1,
                ])->json()['data']['orgHierarchyDetails'];
                $list = array_column($response, 'h_detail', 'id');
            }

            foreach ($list as $key => $val){
                $select = ($data->division_id == $key) ? 'selected' : '';
                $option .= '<option value="'.$key.'"' .$select.'>' . $val .'</option>';
            }
        }

        return ['division_list' => $option];
    }

    public function select_district(Request $request)
    {
        $id = base64_decode($request->id);
        $table = explode('_', $request->table)[0];

        if($table == 'city'){
            $data = DB::table(CITY_TABLE)->find($id);
        }elseif($table == 'survey'){
            $data = DB::table(TRANSACTION_TABLE)->find($id);
        }elseif($table == 'user'){
            $data = DB::table(USER_TABLE)->find($id);
        }elseif($table == 'society'){
            $data = DB::table(SOCIETY_TABLE)->find($id);
        }

        $option = "<option value=''>ڈسٹرکٹ منتخب فرمائیں</option>";
        if(isset($data->district_id)){
            $user = User::where(['id' => Auth::id()])->first();
            $userRole = $user->roles->pluck('id')->first();

            if($userRole != ROLE_SUPER_ADMIN){
                $district = Http::get($this->kpi_link, [
                    'hl_id' => KPI_DISTRICT,
                    'parent_hd_id' => $user->division_id,
                    'activate' => 1,
                ])->json()['data']['orgHierarchyDetails'];
                $list = array_column($district, 'h_detail', 'id');
            }
            else{
                $response = Http::get($this->kpi_link, [
                    'hl_id' => KPI_DISTRICT,
                    'parent_hd_id' => $data->division_id,
                    'activate' => 1,
                ])->json()['data']['orgHierarchyDetails'];
                $list = array_column($response, 'h_detail', 'id');
            }

            foreach ($list as $key => $val){
                $select = ($data->district_id == $key) ? 'selected' : '';
                $option .= '<option value="'.$key.'"' .$select.'>' . $val .'</option>';
            }
        }

        return ['district_list' => $option];
    }

    public function select_tehsil(Request $request)
    {
        $id = base64_decode($request->id);
        $table = explode('_', $request->table)[0];

        if($table == 'city'){
            $data = DB::table(CITY_TABLE)->find($id);
        }elseif($table == 'survey'){
            $data = DB::table(TRANSACTION_TABLE)->find($id);
        }elseif($table == 'user'){
            $data = DB::table(USER_TABLE)->find($id);
        }elseif($table == 'society'){
            $data = DB::table(SOCIETY_TABLE)->find($id);
        }

        $option = "<option value=''>تحصیل منتخب فرمائیں</option>";
        if(isset($data->tehsil_id)){
            $user = User::where(['id' => Auth::id()])->first();
            $userRole = $user->roles->pluck('id')->first();

            if($userRole != ROLE_SUPER_ADMIN){
                $tehsil = Http::get($this->kpi_link, [
                    'hl_id' => KPI_TEHSIL,
                    'parent_hd_id' => $user->district_id,
                    'activate' => 1,
                ])->json()['data']['orgHierarchyDetails'];
                $list = array_column($tehsil, 'h_detail', 'id');
            }
            else{
                $response = Http::get($this->kpi_link, [
                    'hl_id' => KPI_TEHSIL,
                    'parent_hd_id' => $data->district_id,
                    'activate' => 1,
                ])->json()['data']['orgHierarchyDetails'];
                $list = array_column($response, 'h_detail', 'id');
            }

            foreach ($list as $key => $val){
                $select = ($data->tehsil_id == $key) ? 'selected' : '';
                $option .= '<option value="'.$key.'"' .$select.'>' . $val .'</option>';
            }
        }

        return ['tehsil_list' => $option];
    }

    public function select_city(Request $request)
    {
        $id = base64_decode($request->id);
        $table = explode('_', $request->table)[0];

        if($table == 'city'){
            $data = DB::table(CITY_TABLE)->find($id);
        }elseif($table == 'survey'){
            $data = DB::table(TRANSACTION_TABLE)->find($id);
        }elseif($table == 'user'){
            $data = DB::table(USER_TABLE)->find($id);
        }elseif($table == 'society'){
            $data = DB::table(SOCIETY_TABLE)->find($id);
        }

        $option = "<option value=''>شہر منتخب فرمائیں</option>";
        if(isset($data->city_id)){
            $user = User::where(['id' => Auth::id()])->first();
            $userRole = $user->roles->pluck('id')->first();

            if($userRole != ROLE_SUPER_ADMIN){
                $parent_id = $user->tehsil_id;
                $response = DB::table('cities')->where('tehsil_id', $parent_id)->get();
                $list = $response->pluck('title', 'id');
            }
            else{
                $parent_id = $data->tehsil_id;
                $response = DB::table('cities')->where('tehsil_id', $parent_id)->get();
                $list = $response->pluck('title', 'id');
            }

            foreach ($list as $key => $val){
                $select = ($data->city_id == $key) ? 'selected' : '';
                $option .= '<option value="'.$key.'"' .$select.'>' . $val .'</option>';
            }
        }

        return ['city_list' => $option];
    }

    public function select_society(Request $request)
    {
        $id = base64_decode($request->id);
        $table = explode('_', $request->table)[0];

        if($table == 'city'){
            $data = DB::table(CITY_TABLE)->find($id);
        }elseif($table == 'survey'){
            $data = DB::table(TRANSACTION_TABLE)->find($id);
        }elseif($table == 'user'){
            $data = DB::table(USER_TABLE)->find($id);
        }elseif($table == 'society'){
            $data = DB::table(SOCIETY_TABLE)->find($id);
        }

        $option = "<option value=''>سوسائٹی منتخب فرمائیں</option>";
        if(isset($data->society_id)){
            $user = User::where(['id' => Auth::id()])->first();
            $userRole = $user->roles->pluck('id')->first();

            if($userRole != ROLE_SUPER_ADMIN){
                $parent_id = $user->city_id;
                $response = DB::table('societies')->where('city_id', $parent_id)->get();
                $list = $response->pluck('title', 'id');
            }
            else{
                $parent_id = $data->city_id;
                $response = DB::table('societies')->where('city_id', $parent_id)->get();
                $list = $response->pluck('title', 'id');
            }

            foreach ($list as $key => $val){
                $select = ($data->society_id == $key) ? 'selected' : '';
                $option .= '<option value="'.$key.'"' .$select.'>' . $val .'</option>';
            }
        }

        return ['society_list' => $option];
    }

    public function get_divisions_count(Request $request)
    {
        $user = User::where(['id' => Auth::id()])->first();
        $userRole = $user->roles->pluck('id')->first();

        if($userRole != ROLE_SUPER_ADMIN){
            $level_id = KPI_DIVISION;
            $parent_id = $user->province_id;
            $id  = $user->division_id;
            $response = Http::get($this->kpi_link, [
                'hl_id' => $level_id,
                'parent_hd_id' => $parent_id,
                'id' => $id,
                'activate' => 1,
            ])->json()['data']['orgHierarchyDetails'];
            $data['count'] = count($response);
            $data['response'] = collect($response)->groupBy('parent_hd_id');
            return $data;
        }
        else{
            $level_id = KPI_DIVISION;
            $parent_id = $request->province_id;
            $response = Http::get($this->kpi_link, [
                'hl_id' => $level_id,
                'parent_hd_id' => $parent_id,
                'activate' => 1,
            ])->json()['data']['orgHierarchyDetails'];
            $data['count'] = count($response);
            $data['response'] = collect($response)->groupBy('parent_hd_id');
            return $data;
        }
    }

    public function get_districts_count(Request $request)
    {
        $user = User::where(['id' => Auth::id()])->first();
        $userRole = $user->roles->pluck('id')->first();

        if($userRole != ROLE_SUPER_ADMIN){
            $level_id   = KPI_DISTRICT;
            $parent_id  = $user->division_id ?: $request->division_id;
            $id  = $user->district_id;
            $response = Http::get($this->kpi_link, [
                'hl_id' => $level_id,
                'parent_hd_id' => $parent_id,
                'id' => $id,
                'activate' => 1,
            ])->json()['data']['orgHierarchyDetails'];
            $data['count'] = count($response);
            $data['response'] = collect($response)->groupBy('parent_hd_id');
            return $data;
        }
        else{
            $level_id = KPI_DISTRICT;
            $parent_id = $request->division_id;
            $response = Http::get($this->kpi_link, [
                'hl_id' => $level_id,
                'parent_hd_id' => $parent_id,
                'activate' => 1,
            ])->json()['data']['orgHierarchyDetails'];
            $data['count'] = count($response);
            $data['response'] = collect($response)->groupBy('parent_hd_id');
            return $data;
        }
    }

    public function get_tehsils_count(Request $request)
    {
        $user = User::where(['id' => Auth::id()])->first();
        $userRole = $user->roles->pluck('id')->first();

        if($userRole != ROLE_SUPER_ADMIN){
            $level_id   = KPI_TEHSIL;
            $parent_id  = $user->district_id ?: $request->district_id;
            $id  = $user->tehsil_id;
            $response = Http::get($this->kpi_link, [
                'hl_id' => $level_id,
                'parent_hd_id' => $parent_id,
                'id' => $id,
                'activate' => 1,
            ])->json()['data']['orgHierarchyDetails'];
            $data['count'] = count($response);
            $data['response'] = collect($response)->groupBy('parent_hd_id');
            return $data;
        }
        else{
            $level_id = KPI_TEHSIL;
            $parent_id         = $request->district_id;
            $response = Http::get($this->kpi_link, [
                'hl_id' => $level_id,
                'parent_hd_id' => $parent_id,
                'activate' => 1,
            ])->json()['data']['orgHierarchyDetails'];
            $data['count'] = count($response);
            $data['response'] = collect($response)->groupBy('parent_hd_id');
            return $data;
        }
    }

    public function get_hierarchy_title($id)
    {
        return Http::get($this->kpi_link.'/'.$id)->json()['data']['orgHierarchyDetail']['h_detail'];
    }

    public function updateHierarchyTitles(Request $request)
    {
        $table = $request->table;
        
        $provinceList = province_list();
        $divisionList = division_list();
        $districtList = district_list();
        $tehsilList = tehsil_list();

        $records = DB::table($table)->orderBy('id', 'asc')->get();

        foreach ($records as $record) {
            $updateData = [];

            if ($record->province_id && isset($provinceList[$record->province_id])) {
                $updateData['province_title'] = $provinceList[$record->province_id];
            }

            if ($record->division_id && isset($divisionList[$record->division_id])) {
                $updateData['division_title'] = $divisionList[$record->division_id];
            }

            if ($record->district_id && isset($districtList[$record->district_id])) {
                $updateData['district_title'] = $districtList[$record->district_id];
            }

            if ($record->tehsil_id && isset($tehsilList[$record->tehsil_id])) {
                $updateData['tehsil_title'] = $tehsilList[$record->tehsil_id];
            }

            if (!empty($updateData)) {
                $updateData['updated_by'] = Auth::user()->id;
                $updateData['updated_at'] = now();
                DB::table($table)->where('id', $record->id)->update($updateData);
            }
        }

        return response()->json(['status' => 'success', 'message' => 'ڈیٹا اپڈیٹ ہوگیا ہے!']);
    }

}
