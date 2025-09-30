<?php

namespace App\Http\Controllers;


use App\Helpers\CommonHelper;
use App\Helpers\Helper;
use App\Models\{User, JadwalAssign, Jadwal, JadwalAssignHierarchyDetail};
use App\Services\KpisApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class JDAssignController  extends Controller
{
    protected $kpisApiService;

    public function __construct(KpisApiService $kpisApiService)
    {
        $this->kpisApiService = $kpisApiService;

        $this->middleware('permission:jd-assign-create', ['only' => ['create']]);
        $this->middleware('permission:jd-assign-store', ['only' => ['store']]);
    }

    public function create(Request $request)
    {
        $selections = config('constants.ROLE_SELECTIONS');

        $years = Helper::getYears();
        $months = Helper::getMonths();
        $users = User::all();
        $jadwal_list = Jadwal::all();

        try {

            $getUserWiseHierarchyData = CommonHelper::getUserWiseHierarchyData($this->kpisApiService);

            return view('admin.jd.jd-assign.create', array_merge(['years' => $years, 'months' => $months, 'users' => $users, 'jadwal_list' => $jadwal_list], $getUserWiseHierarchyData));
        } catch (\Exception $e) {
            Log::error('Error in FinanceController create method', [
                'message' => $e->getMessage(),
            ]);
            $countries = [];
            return view('admin.jd.jd-assign.create', compact('countries', 'selections'))
                ->with('error', 'Failed to fetch data: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'year' => 'required|integer',
            'month' => 'required|integer|between:1,12',
            'role_selection' => 'required|string',
            'pms_country_id' => 'required|integer',
            'client_id' => 'required|integer',
            'department_id' => 'nullable|integer',
            'level' => 'required|integer',
            'jadwal_id' => 'required|integer',
            'hierarchy_ids' => 'required|array',
            'hierarchy_levels' => 'required|array'
        ]);

        try {
            DB::beginTransaction();

            $adminId = Auth::id();
            $hierarchyIds = array_filter($request->input('hierarchy_ids', []));
            $sortedHierarchyIds = $hierarchyIds;
            sort($sortedHierarchyIds);
            $encodedHierarchyIds = json_encode($sortedHierarchyIds);

            $existingAssign = JadwalAssign::where([
                'role_selection' => $request->role_selection,
                'pms_country_id' => $request->pms_country_id,
                'client_id' => $request->client_id,
                'department_id' => $request->input('department_id', null),
                'level' => $request->level,
                'hierarchy_detail_id' => $encodedHierarchyIds,
            ])->latest()->first();

            if ($existingAssign) {
                if ($existingAssign->year != $request->year || $existingAssign->month != $request->month) {
                    $hierarchy_levels = array_filter($request->input('hierarchy_levels', []));
                    $jadwalAssign = JadwalAssign::create([
                        'year' => $request->year,
                        'month' => $request->month,
                        'role_selection' => $request->role_selection,
                        'pms_country_id' => $request->pms_country_id,
                        'client_id' => $request->client_id,
                        'department_id' => $request->input('department_id', null),
                        'level' => $request->level,
                        'hierarchy_levels' => json_encode($hierarchy_levels),
                        'hierarchy_detail_id' => $encodedHierarchyIds,
                        'jadwal_id' => $request->jadwal_id,
                        'admin_id' => $adminId,
                        'status' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    if ($existingAssign->jadwal_id == $request->jadwal_id) {
                        $jadwalAssign = $existingAssign;
                    } else {
                        $hierarchy_levels = array_filter($request->input('hierarchy_levels', []));

                        $existingAssign->update([
                            'jadwal_id' => $request->jadwal_id,
                            'hierarchy_levels' => json_encode($hierarchy_levels),
                            'admin_id' => $adminId,
                            'status' => 1,
                            'updated_at' => now(),
                        ]);

                        $jadwalAssign = $existingAssign;
                    }
                }
            } else {
                $hierarchy_levels = array_filter($request->input('hierarchy_levels', []));

                $jadwalAssign = JadwalAssign::create([
                    'year' => $request->year,
                    'month' => $request->month,
                    'role_selection' => $request->role_selection,
                    'pms_country_id' => $request->pms_country_id,
                    'client_id' => $request->client_id,
                    'department_id' => $request->input('department_id', null),
                    'level' => $request->level,
                    'hierarchy_levels' => json_encode($hierarchy_levels),
                    'hierarchy_detail_id' => $encodedHierarchyIds,
                    'jadwal_id' => $request->jadwal_id,
                    'admin_id' => $adminId,
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Jadwal assigned successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
