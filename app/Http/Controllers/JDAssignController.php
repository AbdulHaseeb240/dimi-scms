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
            sort($hierarchyIds);
            $encodedHierarchyIds = json_encode($hierarchyIds);
            $hierarchyLevels = array_filter($request->input('hierarchy_levels', []));
            $encodedHierarchyLevels = json_encode($hierarchyLevels);

            $latestRecord = JadwalAssign::where([
                'year' => $request->year,
                'month' => $request->month,
                'role_selection' => $request->role_selection,
                'pms_country_id' => $request->pms_country_id,
                'client_id' => $request->client_id,
                'department_id' => $request->input('department_id', null),
                'level' => $request->level,
                'is_latest' => 0,
            ])
                ->where('hierarchy_levels', $encodedHierarchyLevels)
                ->where('hierarchy_detail_id', $encodedHierarchyIds)
                ->latest('created_at')
                ->first();

            if ($latestRecord) {
                $latestRecord->update(['is_latest' => 1]);
            }

            $newAssign = JadwalAssign::create([ 
                'year' => $request->year,
                'month' => $request->month,
                'role_selection' => $request->role_selection,
                'pms_country_id' => $request->pms_country_id,
                'client_id' => $request->client_id,
                'department_id' => $request->input('department_id', null),
                'level' => $request->level,
                'hierarchy_levels' => $encodedHierarchyLevels,
                'hierarchy_detail_id' => $encodedHierarchyIds,
                'jadwal_id' => $request->jadwal_id,
                'admin_id' => $adminId,
                'status' => 1,
                'is_latest' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Jadwal assigned successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in store", ['message' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
