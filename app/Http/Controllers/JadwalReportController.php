<?php

namespace App\Http\Controllers;

use App\Helpers\CommonHelper;
use App\Helpers\Helper;
use App\Models\AdvanceJadwal;
use App\Models\User;
use App\Services\KpisApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class JadwalReportController extends Controller
{
    protected $kpisApiService;

    public function __construct(KpisApiService $kpisApiService)
    {
        $this->kpisApiService = $kpisApiService;
        // $this->middleware('permission:jadwal-list', ['only' => ['index']]);

    }
    public function monthlyCreateJadwalreport()
    { {
            try {
                $years = Helper::getYears();
                $months = Helper::getMonths();
                $users = User::all();

                $getUserWiseHierarchyData = CommonHelper::getUserWiseHierarchyData($this->kpisApiService);

                return view('admin.report.monthly-jadwalreport', array_merge([
                    'years' => $years,
                    'months' => $months,
                    'users' => $users,
                ], $getUserWiseHierarchyData));
            } catch (\Exception $e) {
                Log::error('Error in FinanceController create method', [
                    'message' => $e->getMessage(),
                ]);
                $countries = [];
                return view('admin.report.monthly-jadwalreport', compact('countries', 'selections'))
                    ->with('error', 'Failed to fetch data: ' . $e->getMessage());
            }
        }
    }

    public function monthlyGetJadwalReport(Request $request)
    {
        $year          = $request->year;
        $month         = $request->month;
        $role          = $request->role_selection;
        $countryId     = $request->pms_country_id;
        $clientId      = $request->client_id;
        $levelId       = $request->level;
        $hierarchyIds  = $request->hierarchy_levels;
        $departmentId  = $request->department_id;

        $lastHierarchyId = !empty($hierarchyIds) ? end($hierarchyIds) : null;

        DB::enableQueryLog();

        $query = DB::table('advance_jadwals')
            ->where('user_id', Auth::id())
            ->where('org_hier_level_id', $levelId)
            ->where('country_id', $countryId)
            ->where('client_id', $clientId)
            ->whereYear('date', (int)$year)
            ->whereMonth('date', (int)$month);

        if ($role == "Shuba Zimadar" && !empty($departmentId)) {
            $query->where('user_dept_id', $departmentId);
        }

        if ($lastHierarchyId) {
            $query->where('hierarchy_details', (int)$lastHierarchyId);
        }

        $results = $query->get();

        return response()->json([
            'filters_used' => [
                'user_id'           => Auth::id(),
                'user_type'         => $role,
                'org_hier_level_id' => $levelId,
                'country_id'        => $countryId,
                'client_id'         => $clientId,
                'department_id'     => ($role == "Shuba Zimadar" ? $departmentId : null),
                'hierarchy_details' => $lastHierarchyId,
                'month'             => $month,
                'year'              => $year,
            ],
            'result' => $results
        ]);
    }
}
