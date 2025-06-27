<?php

namespace App\Http\Controllers;


use App\Models\{User, JadwalAssign, Jadwal, JadwalAssignHierarchyDetail};
use App\Helpers\Helper;
use Illuminate\Http\Request;
use App\Services\KpisApiService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;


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
            $params = [
                'activate' => 1,
                'order_by' => 'id',
                'order_type' => 'asc',
            ];
            $response = $this->kpisApiService->getCountries($params);
            $countries = $response['status'] === 'success' ? $response['data'] : [];
            Log::info('Countries fetched', ['countries' => $countries]);

            return view('admin.jd.jd-assign.create', compact('years', 'months', 'countries', 'selections', 'users', 'jadwal_list'));
        } catch (\Exception $e) {
            Log::error('Error in FinanceController create method', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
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
        ]);
        // dd($request->all());
        try {
            DB::beginTransaction();

            $adminId = Auth::id();
            $hierarchyIds = $request->input('hierarchy_ids', []);

            $existingAssign = JadwalAssign::where([
                'year' => $request->year,
                'month' => $request->month,
                'role_selection' => $request->role_selection,
                'pms_country_id' => $request->pms_country_id,
                'client_id' => $request->client_id,
                'department_id' => $request->department_id,
                'level' => $request->level,

                'jadwal_id' => $request->jadwal_id,
            ])->first();

            if ($existingAssign) {
                $jadwalAssign = $existingAssign;

                JadwalAssignHierarchyDetail::where('jadwal_assign_id', $jadwalAssign->id)
                    ->update(['status' => 0]);
            } else {

                $hierarchy_levels = array_filter($request->input('hierarchy_levels'), function ($v) {
                    return !is_null($v);
                });

                $jadwalAssign = JadwalAssign::create([
                    'year' => $request->year,
                    'month' => $request->month,
                    'role_selection' => $request->role_selection,
                    'pms_country_id' => $request->pms_country_id,
                    'client_id' => $request->client_id,
                    'department_id' => $request->input('department_id', null),
                    'level' => $request->level,
                    'hierarchy_levels' => json_encode($hierarchy_levels),
                    'jadwal_id' => $request->jadwal_id,
                    'admin_id' => Auth::id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $id = $jadwalAssign->id;

            foreach ($hierarchyIds as $hierarchyId) {
                JadwalAssignHierarchyDetail::create([
                    'jadwal_assign_id' => $id,
                    'hierarchy_detail_id' => $hierarchyId,
                    'status' => 1,
                    'created_at' => now(),
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Jadwal assign successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
