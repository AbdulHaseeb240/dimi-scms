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
                    // 'trace' => $e->getTraceAsString()
                ]);
                $countries = [];
                return view('admin.report.monthly-jadwalreport', compact('countries', 'selections'))
                    ->with('error', 'Failed to fetch data: ' . $e->getMessage());
            }
        }

    }

    // public function monthlyGetJadwalReport(Request $request)

    // {
    //     dd($request->all());
    //     $userRoleLevels = session('user_role_levels');

    //     $hierarchyArray = $userRoleLevels['hierarchy_details'] ?? [];
    //     $lastHierarchy = !empty($hierarchyArray) ? end($hierarchyArray) : null;

    //     $month = $request->input('month'); 
    //     $year  = $request->input('year');  

    //     $query = DB::table('advance_jadwals')
    //         ->where('user_id', Auth::id())
    //         ->where('org_hier_level_id', $userRoleLevels['org_hier_level_id'] ?? null)
    //         ->where('country_id', (string)($userRoleLevels['country_id'] ?? ''))
    //         ->where('client_id', (string)($userRoleLevels['client_id'] ?? ''));

    //     if (!empty($lastHierarchy['org_hier_id'])) {
    //         $query->where('hierarchy_details', (int)$lastHierarchy['org_hier_id']);
    //     }

    //     $query->whereYear('date', (int)$year)
    //         ->whereMonth('date', (int)$month);

    //     $results = $query->get();

    //     return response()->json([
    //         'filters_used' => [
    //             'user_id' => Auth::id(),
    //             'org_hier_level_id' => $userRoleLevels['org_hier_level_id'] ?? null,
    //             'country_id' => $userRoleLevels['country_id'] ?? null,
    //             'client_id' => $userRoleLevels['client_id'] ?? null,
    //             'hierarchy_details' => $lastHierarchy['org_hier_id'] ?? null,
    //             'month' => $month,
    //             'year' => $year,
    //         ],
    //         'result' => $results
    //     ]);
    // }

    public function monthlyGetJadwalReport(Request $request)
    {
        $year       = $request->year;
        $month      = $request->month;
        $role       = $request->role_selection;
        $countryId  = $request->pms_country_id;
        $clientId   = $request->client_id;
        $levelId    = $request->level;
        $hierarchyIds = $request->hierarchy_levels; 

        $lastHierarchyId = !empty($hierarchyIds) ? end($hierarchyIds) : null;

        $query = DB::table('advance_jadwals')
            ->where('user_id', Auth::id())
            ->where('role_id', $role)
            ->where('org_hier_level_id', $levelId)
            ->where('country_id', $countryId)
            ->where('client_id', $clientId)
            ->whereYear('date', (int)$year)
            ->whereMonth('date', (int)$month);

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
                'hierarchy_details' => $lastHierarchyId,
                'month'             => $month,
                'year'              => $year,
            ],
            'result' => $results
        ]);
    }
}
