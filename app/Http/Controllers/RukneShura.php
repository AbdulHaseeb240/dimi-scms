<?php

namespace App\Http\Controllers;


use App\Helpers\Helper;
use Illuminate\Http\Request;
use App\Helpers\CommonHelper;
use App\Services\KpisApiService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\{User, JadwalAssign, Jadwal, AdvanceJadwal,TaskUpdateCount,MadaniMashwara,EventAttendance};

class RukneShura extends Controller
{
    protected $kpisApiService;

    public function __construct(KpisApiService $kpisApiService)
    {
        $this->kpisApiService = $kpisApiService;

        $this->middleware('permission:jd-assign-create', ['only' => ['create']]);
        $this->middleware('permission:jd-assign-store', ['only' => ['store']]);
        $this->middleware('permission:check_jd_shura_dept', ['only' => ['check_jd_shura_dept']]);
        $this->middleware('permission:selected_jd_shura_dept', ['only' => ['searchSelectedDeptJd']]);
        $this->middleware('permission:selected_jd_shura', ['only' => ['searchSelectedJd']]);
        $this->middleware('permission:jadwal-store-advance-shura', ['only' => ['storeAdvanceJadwal']]);
        $this->middleware('permission:practical.jadwal.shura', ['only' => ['practicalJadwal']]);
        $this->middleware('permission:jadwal-get-shura-tasks-by-date', ['only' => ['getTasksByDate']]);
        $this->middleware('permission:jadwal-shura-tasks-store', ['only' => ['storeSingleTask']]);
        $this->middleware('permission:practical-shura-jadwal-update-task', ['only' => ['updatePracticalJadwal']]);
        $this->middleware('permission:shura-submit-practical-jadwal', ['only' => ['submitPracticalJadwal']]);
        $this->middleware('permission:attendance-shura-practical-jadwal', ['only' => ['saveAttendancePracticalJadwal']]);
        
        
    }

    public function createJdShuraDept()
    {
        try {
            $getShuraWiseHierarchyData = CommonHelper::getShuraWiseHierarchyData($this->kpisApiService);
            
            return view('admin.jd.jd-assign-shura-dept.create', array_merge($getShuraWiseHierarchyData, [
                'years' => Helper::getYears(),
                'months' => Helper::getMonths(),
                'users' => User::all(),
                'jadwal_list' => Jadwal::all(),
            ]));
        } catch (\Exception $e) {
            Log::error('Error in createJdShuraDept method', ['message' => $e->getMessage()]);
            return back()->with('error', 'Failed to fetch data: ' . $e->getMessage());
        }
    }
    
    public function createJdShura(Request $request)
    {
        $selections = config('constants.ROLE_SELECTIONS');
        try {
            return view('admin.jd.jd-assign-shura.create', [
                'years' => Helper::getYears(),
                'months' => Helper::getMonths(),
                'users' => User::all(),
                'jadwal_list' => Jadwal::all(),
            ]);
        } catch (\Exception $e) {
            Log::error('Error in createJdShura method', ['message' => $e->getMessage()]);
            return back()->with('error', 'Failed to load data: ' . $e->getMessage());
        }
    }
    public function storeJdRukneShura(Request $request)
    {
        if ($request->has('rukny_shura_dept')) {
            // rukny_shura_dept case
            $validated = $request->validate([
                'year' => 'required|integer',
                'month' => 'required|integer|between:1,12',
                'pms_country_id' => 'required|integer',
                'client_id' => 'required|integer',
                'department_id' => 'nullable|integer',
                'level' => 'required|integer',
                'jadwal_id' => 'required|integer',
                'hierarchy_ids' => 'required|array',
                'hierarchy_levels' => 'required|array'
            ]);
        } elseif ($request->has('rukny_shura')) {
            // rukny_shura case
            // $sucess_msg = 
            $validated = $request->validate([
                'year' => 'required|integer',
                'month' => 'required|integer|between:1,12',
                'jadwal_id' => 'required|integer',
            ]);
        } 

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
    public function check_jd_shura_dept()
    {
        try {
            $years = Helper::getYears();
            $months = Helper::getMonths();
            $users = User::all();

            $getShuraWiseHierarchyData = CommonHelper::getShuraWiseHierarchyData($this->kpisApiService);
            return view('admin.jd.check_jd_shura_dept.view', array_merge([
                'years' => $years,
                'months' => $months,
                'users' => $users,
            ], $getShuraWiseHierarchyData));
        } catch (\Exception $e) {
            Log::error('Error in check_jd method', ['message' => $e->getMessage()]);
            return back()->with('error', 'Failed to load data: ' . $e->getMessage());
       
        }
    }
    public function check_jd_shura()
    {
        try {
            $years = Helper::getYears();
            $months = Helper::getMonths();
            $users = User::all();

            $getShuraWiseHierarchyData = CommonHelper::getShuraWiseHierarchyData($this->kpisApiService);
            return view('admin.jd.check_jd_shura.view', array_merge([
                'years' => $years,
                'months' => $months,
                'users' => $users,
            ], $getShuraWiseHierarchyData));
        } catch (\Exception $e) {
            Log::error('Error in check_jd method', ['message' => $e->getMessage()]);
            return back()->with('error', 'Failed to load data: ' . $e->getMessage());
       
        }
    }
    public function searchSelectedJd(Request $request)
    {
        $year  = $request->year;
        $month = $request->month;

        // Convert request year-month to Carbon instance
        $selectedDate = \Carbon\Carbon::createFromFormat('Y-m', "$year-$month");

        $master = null;

        // backtrack loop (max 12 months tak, infinite loop se bachne ke liye)
        for ($i = 0; $i < 12; $i++) {
            $year  = $selectedDate->year;
            $month = $selectedDate->month;

            $master = JadwalAssign::where([
                ['year', '=', $year],
                ['month', '=', $month],
                ['is_latest', '=', 0],
            ])->first();
            
            if ($master) {
                break; // jaise hi record mil jaye loop se bahar aa jao
            }

            // ek month peeche chale jao
            $selectedDate->subMonth();
        }

        if (!$master) {
            return response()->json(['message' => 'No record found.', 'success' => false]);
        }

        if ($master && $master->jadwal_id) {
            $results = DB::table('jadwal_assigns as ja')
                ->join('jadwals as j', 'j.id', '=', 'ja.jadwal_id')
                ->select('j.jadwal_title', 'ja.hierarchy_detail_id', 'ja.year', 'ja.month')
                ->where('ja.year', $year)
                ->where('ja.month', $month)
                ->get();
        }

        if ($results->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No records found.'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $results,
        ]);
    }
    public function searchSelectedDeptJd(Request $request)
    {
        $year  = $request->year;
        $month = $request->month;
        // Convert request year-month to Carbon instance
        $selectedDate = \Carbon\Carbon::createFromFormat('Y-m', "$year-$month");
        $master = null;
        // backtrack loop (max 12 months tak, infinite loop se bachne ke liye)
        for ($i = 0; $i < 12; $i++) {
            $year  = $selectedDate->year;
            $month = $selectedDate->month;
            $master = JadwalAssign::where([
                ['year', '=', $year],
                ['month', '=', $month],
                ['pms_country_id', '=', $request->pms_country_id],
                ['client_id', '=', $request->client_id],
                ['level', '=', $request->level],
                ['is_latest', '=', 0],
            ])->first();
            if ($master) {
                break; 
            }
            $selectedDate->subMonth();
        }

        if (!$master) {
            return response()->json(['message' => 'No record found.', 'success' => false]);
        }

        if ($master && $master->jadwal_id) {
            $levels = array_filter($request->input('hierarchy_levels'), function ($item) {
                return !is_null($item) && $item !== '';
            });

            $lastLevel = end($levels);

            $results = DB::table('jadwal_assigns as ja')
                ->join('jadwals as j', 'j.id', '=', 'ja.jadwal_id')
                ->select('j.jadwal_title', 'ja.hierarchy_detail_id', 'ja.year', 'ja.month')
                ->where('ja.year', $year)
                ->where('ja.month', $month)
                ->where('ja.pms_country_id', $request->pms_country_id)
                ->where('ja.client_id', $request->client_id)
                ->where('ja.level', $request->level)
                ->where('ja.is_latest', 0)
                ->get()
                ->filter(function ($item) use ($lastLevel) {
                    $dbLevels = collect(json_decode($item->hierarchy_detail_id));
                    return $dbLevels->contains($lastLevel);
                });
        }

        if ($results->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No records found.'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $results,
        ]);
    }
    public function create_advance_jadwal(Request $request)
    {
        $userRoleLevels = session('user_role_levels');
        $country_id = $userRoleLevels['country_id'] ?? null;
        $client_id = $userRoleLevels['client_id'] ?? null;
        $user_dept_id = $userRoleLevels['user_dept_id'] ?? null;
        $user_type = $userRoleLevels['user_type'] ?? null;
        $org_hier_level_id = $userRoleLevels['org_hier_level_id'] ?? null;
        $hierarchy_details = $userRoleLevels['hierarchy_details'] ?? [];
        $hierarchyDetails = is_array($hierarchy_details) ? array_column($hierarchy_details, 'org_hier_id') : [];

        $selectedMonth = $request->input('month', now()->format('Y-m'));
        $ad_month = substr($selectedMonth, 5, 2);
        $ad_year = substr($selectedMonth, 0, 4);

        // 🔹 Permission check
        // $result = $this->checkJadwalPermission($country_id, $client_id, $user_dept_id, $user_type, $org_hier_level_id, $hierarchyDetails, $ad_month, $ad_year);

        // if (empty($result)) {
        //     return view('advance-jadwal.create', [
        //         'workTypes' => [],
        //         'dates' => [],
        //         'savedEntries' => [],
        //         'usedWorkTypes' => [],
        //     ])->with('error', 'Your schedule has not been set. Please contact the admin!');
        // }
        // if (!empty($result)) {

        //     if ($result->jadwal_permission == 2) {
        //         return view('advance-jadwal.create', [
        //             'workTypes' => [],
        //             'dates' => [],
        //             'savedEntries' => [],
        //             'usedWorkTypes' => [],
        //         ])->with('error', 'You don’t have permission to fill this!');
        //     }
        // }

       
        // 🔹 Month + Dates + Saved Entries
        $user_id = Auth::id();
        $monthOptions = Helper::getMonthOptions($user_id);
        $selectedOption = collect($monthOptions)->firstWhere('value', $selectedMonth);
        $month = $selectedOption ? $selectedOption['value'] : $selectedMonth;
         // 🔹 WorkTypes load
        $workTypes = $this->getWorkTypes($country_id, $client_id,  $hierarchyDetails, $user_dept_id,$month);
        
        $dates = Helper::getDatesInMonth($month);
        $savedEntries = $this->getSavedEntries($user_id, $org_hier_level_id, $month);

        // Extract used work types
        $usedWorkTypes = $this->extractUsedWorkTypes($savedEntries);
        // $madaniMashwaraEntries = $this->getMadaniMashwaraEntries($user_id, $org_hier_level_id, $month, $hierarchyDetails, $user_type);
        // return view('advance-jadwal.create', compact('workTypes', 'dates', 'savedEntries', 'usedWorkTypes', 'madaniMashwaraEntries'));
        return view('advance-jadwal-shura.create', compact('workTypes', 'dates','savedEntries','usedWorkTypes'));
    }
    private function getWorkTypes($country_id, $client_id, $hierarchyDetails, $user_dept_id, $month = null)
    {
        // Decode JSON if coming as string
        foreach (['country_id', 'client_id', 'user_dept_id', 'hierarchyDetails'] as $var) {
            if (is_string($$var)) {
                $$var = json_decode($$var, true);
            }
        }
    
        //  Normalize to arrays
        $country_id = is_array($country_id) ? $country_id : ($country_id ? [$country_id] : []);
        $client_id = is_array($client_id) ? $client_id : ($client_id ? [$client_id] : []);
        $user_dept_id = is_array($user_dept_id) ? $user_dept_id : ($user_dept_id ? [$user_dept_id] : []);
        $hierarchyDetails = is_array($hierarchyDetails) ? $hierarchyDetails : [];
    
        //  Extract year and month (if provided)
        $year = null;
        $monthNum = null;
        if (!empty($month) && preg_match('/^(\d{4})-(\d{2})$/', $month, $matches)) {
            $year = $matches[1];
            $monthNum = ltrim($matches[2], '0');
        }
        DB::enableQueryLog();
        //  Base query
        $query = JadwalAssign::query()->where('is_latest', 0);
    
        // Filters
        if ($year && $monthNum) {
            $query->where('jadwal_assigns.year', $year)
                  ->where('jadwal_assigns.month', $monthNum);
        }
        if (!empty($country_id)) {
            $query->where(function ($q) use ($country_id) {
                $q->whereIn('jadwal_assigns.pms_country_id', $country_id)
                  ->orWhereNull('jadwal_assigns.pms_country_id');
            });
        }
    
        // Client filter (include nulls)
        if (!empty($client_id)) {
            $query->where(function ($q) use ($client_id) {
                $q->whereIn('jadwal_assigns.client_id', $client_id)
                  ->orWhereNull('jadwal_assigns.client_id');
            });
        }
        // Department filter (include nulls)
        if (empty($user_dept_id)) {
            $query->whereNull('jadwal_assigns.department_id');
        } else {
            $query->where(function ($q) use ($user_dept_id) {
                $q->whereIn('jadwal_assigns.department_id', $user_dept_id)
                  ->orWhereNull('jadwal_assigns.department_id');
            });
        }
    
        // $query->where('jadwal_assigns.level', $org_hier_level_id)
        //       ->where('jadwal_assigns.role_selection', $user_type);
        // dd($org_hier_level_id);
        // if (!empty($hierarchyDetails)) {
        //     $query->where(function ($q) use ($hierarchyDetails) {
        //         foreach ($hierarchyDetails as $id) {
        //             $q->orWhereJsonContains('jadwal_assigns.hierarchy_levels', $id);
        //         }
        //     });
        // }
    
    
        // Final join + select
           return $query->join('jadwal_works', 'jadwal_assigns.jadwal_id', '=', 'jadwal_works.jadwal_id')
                ->join('jadwal_tasks', 'jadwal_works.jadwal_task_id', '=', 'jadwal_tasks.id')
                ->leftJoin('task_departments', 'task_departments.jadwal_task_id', '=', 'jadwal_tasks.id') 
                ->select('jadwal_tasks.heading', 'jadwal_tasks.target', 'jadwal_tasks.id','jadwal_tasks.pms_country_id','jadwal_tasks.client_id','jadwal_tasks.level','jadwal_tasks.level_task','jadwal_tasks.meeting_type','task_departments.department_id')
                ->distinct()
                ->get()
                ->map(function ($item) {
                    return [
                        'heading'         => $item->heading,
                        'target'          => $item->target,
                        'id'              => $item->id,
                        'pms_country_id'  => $item->pms_country_id,
                        'client_id'       => $item->client_id,
                        'level'           => $item->level,
                        'level_task'      => $item->level_task,
                        'meeting_type'    => $item->meeting_type,
                        'department_id'   => $item->department_id
                    ];
                })
                ->toArray();
            // $sql = str_replace_array('?', $query->getBindings(), $query->toSql());
            // dd($query->toSql());
        // dd(DB::getQueryLog());
    }
    private function getSavedEntries($user_id, $org_hier_level_id, $month)
    {
        if (!$user_id)
            return [];

        // return AdvanceJadwal::where('user_id', $user_id)
        //     ->where('org_hier_level_id', $org_hier_level_id)
        //     ->where('is_practical', 0)
        //     ->whereYear('date', substr($month, 0, 4))
        //     ->whereMonth('date', substr($month, 5, 2))
        //     ->whereNotNull('task_id')
        //     ->orderBy('id', 'asc')
        //     ->get()
        //     ->join('jadwal_tasks', 'jadwal_works.jadwal_task_id', '=', 'jadwal_tasks.id')
        //     ->groupBy('date')
        //     ->map(function ($group) {
        //         return $group->map(function ($entry) {
        //             return [
        //                 'id' => $entry->id,
        //                 'work' => $entry->work,
        //                 'place' => $entry->place,
        //                 'start_time' => $entry->start_time,
        //                 'end_time' => $entry->end_time,
        //                 'more_info' => $entry->more_info,
        //                 'task_id' => $entry->task_id,
        //                 'task_selected_hl_id' => $entry->task_selected_hl_id,
        //                 'task_dept_id' => $entry->task_dept_id
        //             ];
        //         })->values();
        //     })
        //     ->toArray();
            return AdvanceJadwal::select(
                'advance_jadwals.*',
                'jadwal_tasks.pms_country_id',
                'jadwal_tasks.client_id',
                'jadwal_tasks.level',
                'jadwal_tasks.level_task',
                'jadwal_tasks.meeting_type',
                'task_departments.department_id'
            )
            ->join('jadwal_tasks', 'advance_jadwals.task_id', '=', 'jadwal_tasks.id')
            ->leftJoin('task_departments', 'jadwal_tasks.id', '=', 'task_departments.jadwal_task_id')
            ->where('advance_jadwals.user_id', $user_id)
            ->where('advance_jadwals.org_hier_level_id', $org_hier_level_id)
            ->where('advance_jadwals.is_practical', 0)
            ->whereYear('advance_jadwals.date', substr($month, 0, 4))
            ->whereMonth('advance_jadwals.date', substr($month, 5, 2))
            ->whereNotNull('advance_jadwals.task_id')
            ->orderBy('advance_jadwals.id', 'asc')
            ->get()
            ->groupBy('date')
            ->map(function ($group) {
                return $group->map(function ($entry) {
                    return [
                        'id' => $entry->id,
                        'work' => $entry->work,
                        'place' => $entry->place,
                        'start_time' => $entry->start_time,
                        'end_time' => $entry->end_time,
                        'more_info' => $entry->more_info,
                        'task_id' => $entry->task_id,
                        'task_selected_hl_id' => $entry->task_selected_hl_id,
                        'task_dept_id' => $entry->task_dept_id,
    
                        // New fields from joins
                        'pms_country_id' => $entry->pms_country_id,
                        'client_id' => $entry->client_id,
                        'level' => $entry->level,
                        'level_task' => $entry->level_task,
                        'meeting_type' => $entry->meeting_type,
                        'department_id' => $entry->department_id,
                    ];
                })->values();
            })
            ->toArray();

    }
    private function extractUsedWorkTypes($savedEntries)
    {
        $usedWorkTypes = [];
        foreach ($savedEntries as $dateEntries) {
            foreach ($dateEntries as $entry) {
                if (!empty($entry['work'])) {
                    $usedWorkTypes[] = $entry['work'];
                }
            }
        }
        return array_unique($usedWorkTypes);
    }
    public function storeAdvanceJadwal(Request $request)
    {
        $userRoleLevels = session('user_role_levels');
        $country_id = $userRoleLevels['country_id'] ?? null;
        $client_id = $userRoleLevels['client_id'] ?? null;
        $user_dept_id = $userRoleLevels['user_dept_id'] ?? null;
        $org_hier_level_id = $userRoleLevels['org_hier_level_id'] ?? null;
        $hierarchy_details = $userRoleLevels['hierarchy_details'] ?? [];
        $hierarchyDetails = is_array($hierarchy_details) ? array_column($hierarchy_details, 'org_hier_id') : [];
        $role_id = $userRoleLevels['role_id'] ?? null;

        $selectedMonth = $request->input('selected_month', now()->format('Y-m'));
        $ad_month = substr($selectedMonth, 5, 2);
        $ad_year = substr($selectedMonth, 0, 4);

        // Jadwal Permission Check
        $query = DB::table('jadwal_permissions')
            ->where('pms_country_id', $country_id)
            ->where('client_id', $client_id)
            ->where('ad_month', $ad_month)
            ->where('ad_year', $ad_year);
        if ($user_dept_id) {
            $query->where(function ($q) use ($user_dept_id) {
                $q->where('department_id', $user_dept_id)
                    ->orWhereNull('department_id');
            });
        }
        if ($org_hier_level_id) {
            $query->where('level', $org_hier_level_id);
        }
        if (!empty($hierarchyDetails)) {
            $query->where(function ($q) use ($hierarchyDetails) {
                foreach ($hierarchyDetails as $hier) {
                    $q->orWhereJsonContains('hierarchy_levels', $hier);
                }
            });
        }
        $result = $query->first();
        if (!empty($result)) {
            if ($result->jadwal_permission == 2) {
                return redirect()->back()->with('error', 'You don’t have permission to fill this!');
            }
        }
        $lastOrgHierId = optional(end($hierarchy_details))['org_hier_id'] ?? null;

        try {
            $user_id = Auth::id();

            if (is_null($user_id)) {
                return redirect()->back()->withErrors(['error' => 'User not authenticated. Please log in.']);
            }

            $works = $request->input('work', []);
            $ids = $request->input('id', []);
            $places = $request->input('place', []);
            $start_times = $request->input('start_time', []);
            $end_times = $request->input('end_time', []);
            $more_infos = $request->input('more_info', []);
            $task_ids = $request->input('task_id', []);
            $task_selected_hl_id = $request->input('org_hierarchy', []);
            $task_dept_id = $request->input('department', []);
            // $madani_places = $request->input('madani_place', []);
            // $madani_start_times = $request->input('madani_start_time', []);
            // $madani_end_times = $request->input('madani_end_time', []);
            // $madani_more_infos = $request->input('madani_more_info', []);
            // $madni_mashwara_ids = $request->input('madni_mashwara_id', []);
            // $madani_ids = $request->input('madani_id', []);

            if (empty($works) || !is_array($works)) {
                return redirect()->back()->withErrors(['error' => 'No work data provided. Please select at least one work item.']);
            }

            foreach ($works as $date => $workArray) {
                if (!is_array($workArray) || empty($workArray)) {
                    continue;
                }
                foreach ($workArray as $index => $work) {
                    if (empty($work)) {
                        continue;
                    }

                    $entryData = [
                        'user_id' => $user_id,
                        'role_id' => $role_id,
                        'country_id' => $country_id,
                        'client_id' => $client_id,
                        'user_dept_id' => $user_dept_id,
                        'org_hier_level_id' => $org_hier_level_id,
                        'hierarchy_details' => $lastOrgHierId,
                        'date' => $date,
                        'work' => $work,
                        'place' => $places[$date][$index] ?? 'default_place',
                        'start_time' => $start_times[$date][$index] ?? null,
                        'end_time' => $end_times[$date][$index] ?? null,
                        'more_info' => $more_infos[$date][$index] ?? null,
                        'task_id' => $task_ids[$date][$index] ?? null,
                        'is_change' => 0,
                        'task_selected_hl_id' => $task_selected_hl_id[$date][$index] ?? null,
                        'task_dept_id' => $task_dept_id[$date][$index] ?? null,
                    ];

                    $entryId = $ids[$date][$index] ?? null;

                    if ($entryId) {
                        $existingEntry = AdvanceJadwal::where('id', $entryId)->where('user_id', $user_id)->first();
                        if ($existingEntry) {
                            $isChanged = (
                                $existingEntry->work != $work ||
                                $existingEntry->task_id != ($task_ids[$date][$index] ?? null)
                            );

                            if ($isChanged) {
                                $entryData['is_change'] = 1;
                                $entryData['history'] = json_encode([
                                    'task_id' => $existingEntry->task_id,
                                    'work' => $existingEntry->work,
                                    'updated_at' => now()->toDateTimeString()
                                ]);

                                if ($existingEntry->task_id) {
                                    $taskCount = TaskUpdateCount::firstOrCreate(
                                        ['task_id' => $existingEntry->task_id, 'month' => $selectedMonth],
                                        ['count' => 0]
                                    );
                                    $taskCount->increment('count');
                                }
                            } else {
                                $entryData['is_change'] = $existingEntry->is_change;
                                $entryData['history'] = $existingEntry->history;
                            }

                            AdvanceJadwal::where('id', $entryId)->where('user_id', $user_id)->update($entryData);
                        }
                    } else {
                        $existingEntry = AdvanceJadwal::where('user_id', $user_id)
                            ->where('role_id', $role_id)
                            ->where('country_id', $country_id)
                            ->where('client_id', $client_id)
                            ->where('user_dept_id', $user_dept_id)
                            ->where('org_hier_level_id', $org_hier_level_id)
                            ->where('hierarchy_details', $lastOrgHierId)
                            ->where('date', $date)
                            ->where('work', $work)
                            ->where('place', $entryData['place'])
                            ->where('start_time', $entryData['start_time'])
                            ->where('end_time', $entryData['end_time'])
                            ->where('more_info', $entryData['more_info'])
                            ->where('task_id', $entryData['task_id'])
                            ->where('task_selected_hl_id', $entryData['task_selected_hl_id'])
                            ->where('task_dept_id', $entryData['task_dept_id'])
                            ->first();

                        if (!$existingEntry) {
                            AdvanceJadwal::create($entryData);
                        }
                    }
                }
            }
            // if (!empty($madni_mashwara_ids) && is_array($madni_mashwara_ids)) {
            //     foreach ($madni_mashwara_ids as $date => $madniArray) {
            //         if (!is_array($madniArray) || empty($madniArray)) {
            //             continue;
            //         }
            //         foreach ($madniArray as $index => $madni_mashwara_id) {
            //             if (empty($madni_mashwara_id)) {
            //                 continue;
            //             }
            //             $entryData = [
            //                 'user_id' => $user_id,
            //                 'role_id' => $role_id,
            //                 'country_id' => $country_id,
            //                 'client_id' => $client_id,
            //                 'user_dept_id' => $user_dept_id,
            //                 'org_hier_level_id' => $org_hier_level_id,
            //                 'hierarchy_details' => $lastOrgHierId,
            //                 'date' => $date,
            //                 'work' => null,
            //                 'place' => $madani_places[$date][$index] ?? 'default_place',
            //                 'start_time' => $madani_start_times[$date][$index] ?? null,
            //                 'end_time' => $madani_end_times[$date][$index] ?? null,
            //                 'more_info' => $madani_more_infos[$date][$index] ?? null,
            //                 'task_id' => null,
            //                 'is_change' => 0,
            //                 'madni_mashwara_id' => $madni_mashwara_id,
            //             ];

            //             $entryId = $madani_ids[$date][$index] ?? null;
            //             if ($entryId) {
            //                 $existingEntry = AdvanceJadwal::where('id', $entryId)->where('user_id', operator: $user_id)->first();
            //                 if ($existingEntry) {
            //                     $isChanged = (
            //                         $existingEntry->start_time != ($madani_start_times[$date][$index] ?? null) ||
            //                         $existingEntry->end_time != ($madani_end_times[$date][$index] ?? null) ||
            //                         $existingEntry->more_info != ($madani_more_infos[$date][$index] ?? null) ||
            //                         $existingEntry->madni_mashwara_id != $madni_mashwara_id
            //                     );


            //                     if ($isChanged) {
            //                         $entryData['is_change'] = 1;
            //                         $entryData['history'] = json_encode([
            //                             'start_time' => $existingEntry->start_time,
            //                             'end_time' => $existingEntry->end_time,
            //                             'more_info' => $existingEntry->more_info,
            //                             'madni_mashwara_id' => $existingEntry->madni_mashwara_id,
            //                             'updated_at' => now()->toDateTimeString()
            //                         ]);
            //                     } else {
            //                         $entryData['is_change'] = $existingEntry->is_change;
            //                         $entryData['history'] = $existingEntry->history;
            //                     }

            //                     AdvanceJadwal::where('id', $entryId)->where('user_id', $user_id)->update($entryData);
            //                 } else {
            //                     if (!$existingEntry) {
            //                         $alreadyExists = AdvanceJadwal::where('user_id', $user_id)
            //                             ->where('date', $date)
            //                             ->where('madni_mashwara_id', $madni_mashwara_id)
            //                             ->where('start_time', $madani_start_times[$date][$index] ?? null)
            //                             ->exists();

            //                         if (!$alreadyExists) {
            //                             AdvanceJadwal::create($entryData);
            //                         }
            //                     }
            //                 }
            //             }
            //         }
            //     }
            // }
            // Minimum days condition check
            $month = substr($selectedMonth, 5, 2);
            $year = substr($selectedMonth, 0, 4);
            $days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);
            $required_days = ($days_in_month == 31) ? 26 : 25;

            $submitted_days = AdvanceJadwal::where('user_id', $user_id)
                ->where('org_hier_level_id', $org_hier_level_id)
                ->where('is_practical', 0)
                ->whereYear('date', $year)
                ->whereMonth('date', $month)
                ->distinct('date')
                ->count('date');

            if ($submitted_days >= $required_days) {
                DB::table('jadwal_submission_details')->insert([
                    'jadwal_type' => 1,
                    'month' => $month,
                    'year' => $year,
                    'ym_index' => $year . str_pad($month, 2, '0', STR_PAD_LEFT),
                    'numbers' => 3,
                    'submission_date' => now()->toDateString(),
                    'created_by' => $user_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return redirect()->route('advance.jadwal.entry.shura', ['month' => $selectedMonth])
                ->with('success', 'Jadwal entries saved successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Failed to save entries: ' . $e->getMessage()]);
        }
    }
    // public function practicalJadwal()
    // {
    //     foreach (['country_id', 'client_id', 'user_dept_id', 'hierarchyDetails'] as $var) {
    //         if (is_string($$var)) {
    //             $$var = json_decode($$var, true);
    //         }
    //     }
    
    //     // 🔹 Normalize to arrays
    //     $country_id = is_array($country_id) ? $country_id : ($country_id ? [$country_id] : []);
    //     $client_id = is_array($client_id) ? $client_id : ($client_id ? [$client_id] : []);
    //     $user_dept_id = is_array($user_dept_id) ? $user_dept_id : ($user_dept_id ? [$user_dept_id] : []);
    //     $hierarchyDetails = is_array($hierarchyDetails) ? $hierarchyDetails : [];
    
    //     $userRoleLevels = session('user_role_levels');
    //     $country_id = $userRoleLevels['country_id'] ?? null;
    //     $client_id = $userRoleLevels['client_id'] ?? null;
    //     $user_dept_id = $userRoleLevels['user_dept_id'] ?? null;
    //     $user_type = $userRoleLevels['user_type'] ?? null;
    //     $org_hier_level_id = $userRoleLevels['org_hier_level_id'] ?? null;
    //     $hierarchy_details = $userRoleLevels['hierarchy_details'] ?? [];
    //     $hierarchyDetails = is_array($hierarchy_details) ? array_column($hierarchy_details, 'org_hier_id') : [];

    //     $month = now()->format('Y-m');
    //     $dates = Helper::getDatesInMonth($month);


    //     // Query to fetch heading and target from jadwal_tasks
    //     $query = JadwalAssign::where('jadwal_assigns.pms_country_id', $country_id)
    //         ->where('jadwal_assigns.client_id', $client_id)
    //         ->where('jadwal_assigns.level', $org_hier_level_id)
    //         ->where('jadwal_assigns.role_selection', $user_type)
    //         ->whereJsonContains('jadwal_assigns.hierarchy_levels', $hierarchyDetails);

    //     // Handle department_id null case
    //     if (is_null($user_dept_id)) {
    //         $query->whereNull('jadwal_assigns.department_id');
    //     } else {
    //         $query->where('jadwal_assigns.department_id', $user_dept_id);
    //     }
    //     // DB::enableQueryLog();
    //     // $workTypes = $query->join('jadwal_works', 'jadwal_assigns.jadwal_id', '=', 'jadwal_works.jadwal_id')
    //     //     ->join('jadwal_tasks', 'jadwal_works.jadwal_task_id', '=', 'jadwal_tasks.id')
    //     //     ->select('jadwal_tasks.heading', 'jadwal_tasks.target', 'jadwal_tasks.id')
    //     //     ->distinct()
    //     //     ->get()
    //     //     ->map(function ($item) {
    //     //         return ['heading' => $item->heading, 'target' => $item->target, 'id' => $item->id];
    //     //     })
    //     //     ->toArray();
    //     // $workTypes = !empty($workTypes) ? $workTypes : [];
    //     $workTypes = $this->getWorkTypes($country_id, $client_id, $hierarchyDetails, $user_dept_id,$month);
    //     $dates = [];

    //     $usedWorkTypes = [];

    //     return view('advance-jadwal-shura.practical-jadwal', compact('dates',  'workTypes', 'usedWorkTypes'));
    // }
    public function practicalJadwal()
    {
        $userRoleLevels = session('user_role_levels');
        $country_id = $userRoleLevels['country_id'] ?? null;
        $client_id = $userRoleLevels['client_id'] ?? null;
        $user_dept_id = $userRoleLevels['user_dept_id'] ?? null;
        $user_type = $userRoleLevels['user_type'] ?? null;
        $month = now()->format('Y-m');
        $dates = Helper::getDatesInMonth($month);
        foreach (['country_id', 'client_id', 'user_dept_id'] as $var) {
            if (is_string($$var) && str_starts_with($$var, '[')) {
                $$var = json_decode($$var, true);
            }
        }

        // Query to fetch heading and target from jadwal_tasks
        // $query = JadwalAssign::where('jadwal_assigns.pms_country_id', $country_id)
        //     ->where('jadwal_assigns.client_id', $client_id)
        //     ->where('jadwal_assigns.is_latest', 0);
        // // Handle department_id null case
        // if (is_null($user_dept_id)) {
        //     $query->whereNull('jadwal_assigns.department_id');
        // } else {
        //     $query->where('jadwal_assigns.department_id', $user_dept_id);
        // }
        // DB::enableQueryLog();
        $query = JadwalAssign::where('jadwal_assigns.is_latest', 0);
        if (!empty($country_id)) {
            is_array($country_id)
                ? $query->whereIn('jadwal_assigns.pms_country_id', $country_id)
                : $query->where('jadwal_assigns.pms_country_id', $country_id);
        }
        if (!empty($client_id)) {
            is_array($client_id)
                ? $query->whereIn('jadwal_assigns.client_id', $client_id)
                : $query->where('jadwal_assigns.client_id', $client_id);
        }
        if (is_null($user_dept_id)) {
            $query->whereNull('jadwal_assigns.department_id');
        } else {
            is_array($user_dept_id)
                ? $query->whereIn('jadwal_assigns.department_id', $user_dept_id)
                : $query->where('jadwal_assigns.department_id', $user_dept_id);
        }
        // DB::enableQueryLog();
        $workTypes = $query->join('jadwal_works', 'jadwal_assigns.jadwal_id', '=', 'jadwal_works.jadwal_id')
            ->join('jadwal_tasks', 'jadwal_works.jadwal_task_id', '=', 'jadwal_tasks.id')
            ->select('jadwal_tasks.heading', 'jadwal_tasks.target', 'jadwal_tasks.id')
            ->distinct()
            ->get()
            ->map(function ($item) {
                return ['heading' => $item->heading, 'target' => $item->target, 'id' => $item->id];
            })
            ->toArray();
        // dd(DB::getQueryLog());    
        $workTypes = !empty($workTypes) ? $workTypes : [];

        $dates = [];

        $usedWorkTypes = [];

        return view('advance-jadwal-shura.practical-jadwal', compact('dates',  'workTypes', 'usedWorkTypes'));
    }
    public function getTasksByDate(Request $request)
    {
        $userRoleLevels = session('user_role_levels');
        $hierarchyDetails = $userRoleLevels['hierarchy_details'];
        // $lastHierarchy = end($hierarchyDetails);
        // $orgHierId = $lastHierarchy['org_hier_id'] ?? null;
        $org_hier_level_id = $userRoleLevels['org_hier_level_id'] ?? null;
        $user_type = $userRoleLevels['user_type'] ?? null;
        $client_id = $userRoleLevels['client_id'] ?? null;
        $dept_id = $userRoleLevels['user_dept_id'] ?? null;
        $hierarchy_details = $userRoleLevels['hierarchy_details'] ?? [];
        // $lastOrgHierId = optional(end($hierarchy_details))['org_hier_id'] ?? null;
        $date = $request->input('date');
        $user_id = Auth::id();

        if (!$date || !$user_id) {
            return response()->json(['success' => false, 'message' => 'Invalid request']);
        }
        $scheduleDelay = DB::table('schedule_delay')
            ->where('user_id', $user_id)
            ->orderByDesc('id')
            ->first();

        $scheduleDelayPerms = false;
        $isJadwalSubmitted = false;
        $jadwalSubmittedDateCross = false;
        $requestMonth = \Carbon\Carbon::parse($date)->format('m');
        $requestYear = \Carbon\Carbon::parse($date)->format('Y');
        $isJadwalSubmitted = DB::table('jadwal_submission_details')
            ->where('jadwal_type', 2)
            ->where('month', $requestMonth)
            ->where('year', $requestYear)
            ->where('created_by', $user_id)
            // ->where('hierarchy_detail_id', $lastOrgHierId)
            ->exists();
        if ($isJadwalSubmitted) {
            if ($this->hasScheduleDelayPermission($scheduleDelay)) {
                $scheduleDelayPerms = true;
            }
        }else{
            if ($this->hasScheduleDelayPermission($scheduleDelay)) {
                $scheduleDelayPerms = true;
            } else {
                $requestDate = \Carbon\Carbon::parse($date);
                $nextMonth5 = $requestDate->copy()->addMonth()->day(5)->endOfDay();
                if (now()->greaterThan($nextMonth5)) {
                    $jadwalSubmittedDateCross = true;
                }
            }
        }
        $rawTasks = AdvanceJadwal::where('advance_jadwals.user_id', $user_id)
            ->where('advance_jadwals.org_hier_level_id', $org_hier_level_id)
            ->where('advance_jadwals.date', $date)
            ->leftJoin('jadwal_tasks', 'advance_jadwals.task_id', '=', 'jadwal_tasks.id')
            ->leftJoin('task_questions', 'jadwal_tasks.id', '=', 'task_questions.jadwal_task_id')
            ->leftJoin('jadwal_questions', 'task_questions.question_id', '=', 'jadwal_questions.id')
            // ->leftJoin('madani_mashwaras', 'advance_jadwals.madni_mashwara_id', '=', 'madani_mashwaras.id')
            // ->leftJoin('event_attendance', 'madani_mashwaras.id', '=', 'event_attendance.madani_mashwara_id')
            ->select(
                'advance_jadwals.id',
                'advance_jadwals.work',
                'advance_jadwals.place',
                'advance_jadwals.start_time',
                'advance_jadwals.end_time',
                'advance_jadwals.more_info',
                'advance_jadwals.task_id',
                'advance_jadwals.reply_value',
                'advance_jadwals.question_answers',
                'advance_jadwals.comparison_data',
                'advance_jadwals.madni_mashwara_id',
                'jadwal_tasks.reply_option',
                'jadwal_questions.question',
                'advance_jadwals.hierarchy_details',
                // 'madani_mashwaras.subject as mashwara_subject',
                // 'event_attendance.status as event_attendance_status',
                // 'event_attendance.reason'
            )
            ->get();
        $tasks = $rawTasks->groupBy('id')->map(function ($group) {
            $first = $group->first();
            $comparison_data = json_decode($first->comparison_data, true);
            return [
                'id' => $first->id,
                'work' => $first->work,
                'place' => $first->place,
                'start_time' => $first->start_time,
                'end_time' => $first->end_time,
                'more_info' => $first->more_info,
                'task_id' => $first->task_id,
                'reply_option' => $first->reply_option,
                'reply_value' => $first->reply_value,
                'total' => $comparison_data['total'] ?? null,
                'get' => $comparison_data['get'] ?? null,
                'question_answers' => $first->question_answers ? json_decode($first->question_answers, true) : [],
                'questions' => $group->pluck('question')->filter()->unique()->values()->toArray(),
                'madni_mashwara_id' => $first->madni_mashwara_id,
                'mashwara_subject' => $first->mashwara_subject,
                'hierarchy_details' => $first->hierarchy_details,
                'event_attendance_status' => $first->event_attendance_status,
                'reason' => $first->reason,
                'created_at' => $first->created_at, //for soting
            ];
        })->values()->toArray();
        $usedMashwaraIds = array_filter(array_column($tasks, 'madni_mashwara_id'));

        $missingMashwaras = DB::table('madani_mashwaras')
            // ->leftJoin('event_attendance', function ($join) use ($user_id, $orgHierId) {
            //     $join->on('madani_mashwaras.id', '=', 'event_attendance.madani_mashwara_id')
            //         ->where('event_attendance.hierarchy_detail_id', $orgHierId);
            // })
            ->whereNotIn('madani_mashwaras.id', $usedMashwaraIds)
            ->whereDate('madani_mashwaras.time_date', $date)
            ->where('madani_mashwaras.is_enable', 1)
            // ->whereJsonContains('madani_mashwaras.hierarchy_detail_id', $orgHierId)

            ->where('role_selection', $user_type)
            ->where('client_id', $client_id)
            ->where('department_id', $dept_id)
            ->where('madani_mashwaras.is_enable', 1)
            ->select(
                'madani_mashwaras.id as madni_mashwara_id',
                'madani_mashwaras.subject as mashwara_subject',
                'madani_mashwaras.work_details',
                'madani_mashwaras.location',
                'madani_mashwaras.time_date',
                'madani_mashwaras.hierarchy_detail_id',
                // 'event_attendance.status as event_attendance_status',
                // 'event_attendance.reason',
                'madani_mashwaras.created_at',
            )
            ->get()
            ->map(function ($mashwara)  {
                return [
                    'id' => null,
                    'is_mashwara' => true,
                    'work' => $mashwara->mashwara_subject,
                    'place' => $mashwara->location,
                    'start_time' => \Carbon\Carbon::parse($mashwara->time_date)->format('H:i:s'),
                    'end_time' => null,
                    'more_info' => null,
                    'task_id' => null,
                    'reply_option' => null,
                    'reply_value' => null,
                    'total' => null,
                    'get' => null,
                    'question_answers' => [],
                    'questions' => [],
                    'madni_mashwara_id' => $mashwara->madni_mashwara_id,
                    'mashwara_subject' => $mashwara->mashwara_subject,
                    // 'hierarchy_details' => (int) $orgHierId,
                    // 'event_attendance_status' => $mashwara->event_attendance_status,
                    // 'reason' => $mashwara->reason,
                    'created_at' => $mashwara->created_at,
                ];
            })->toArray();
        $allTasks = array_merge($tasks, $missingMashwaras);
        usort($allTasks, function ($a, $b) {
            return strtotime($b['created_at']) <=> strtotime($a['created_at']);
        });
        return response()->json(['success' => true, 'tasks' => $allTasks,'scheduleDelayPerms' => $scheduleDelayPerms,'isJadwalSubmitted' => $isJadwalSubmitted,'jadwalSubmittedDateCross' => $jadwalSubmittedDateCross]);
    }
    private function hasScheduleDelayPermission($scheduleDelay): bool
    {
        if ($scheduleDelay && $scheduleDelay->activated_at) {
            $scheduleMonth = \Carbon\Carbon::parse($scheduleDelay->activated_at)->format('Y-m');
            $currentMonthYear = now()->format('Y-m');
            return $scheduleMonth >= $currentMonthYear;
        }
        return false;
    }
    public function storeSingleTask(Request $request)
    {
        $userRoleLevels = session('user_role_levels');
        $role_id = $userRoleLevels['role_id'] ?? null;
        $country_id = $userRoleLevels['country_id'] ?? null;
        $client_id = $userRoleLevels['client_id'] ?? null;
        $user_dept_id = $userRoleLevels['user_dept_id'] ?? null;
        $org_hier_level_id = $userRoleLevels['org_hier_level_id'] ?? null;
        $hierarchy_details = $userRoleLevels['hierarchy_details'] ?? [];
        $lastOrgHierId = optional(end($hierarchy_details))['org_hier_id'] ?? null;

        try {
            $user_id = Auth::id();

            if (is_null($user_id)) {
                return response()->json(['errors' => ['error' => 'User not authenticated. Please log in.']], 401);
            }

            $validated = $request->validate([
                'work' => 'required|string',
                'place' => 'required|string',
                'task_id' => 'nullable|integer',
                'more_info' => 'nullable|string|max:1000',
                'date' => 'required|date',
                'start_time' => 'nullable',
                'end_time' => 'nullable',
                'reply_value' => 'nullable|string',
                'comparison_data' => 'nullable|string',
                'question_answers' => 'nullable|string',
                'is_practical' => 'nullable|integer',
            ]);

            $start_time = $request->input('start_time');
            $end_time   = $request->input('end_time');

            $entryData = [
                'user_id' => $user_id,
                'role_id' => $role_id,
                'country_id' => $country_id,
                'client_id' => $client_id,
                'user_dept_id' => $user_dept_id,
                'org_hier_level_id' => $org_hier_level_id,
                'hierarchy_details' => $lastOrgHierId,
                'date' => $validated['date'],
                'work' => $validated['work'],
                'place' => $validated['place'],
                'start_time' =>  $start_time,
                'end_time'   => $end_time,
                'more_info' => $validated['more_info'] ?? null,
                'task_id' => $validated['task_id'] ?? null,
                'is_change' => 0,
                'reply_value' => $validated['reply_value'] ?? null,
                'comparison_data' => $validated['comparison_data'] ?? null,
                'question_answers' => $validated['question_answers'] ?? null,
            ];

            $existingEntry = AdvanceJadwal::where('user_id', $user_id)
                ->where('date', $validated['date'])
                ->where('work', $validated['work'])
                ->where('place', $validated['place'])
                ->first();

            if (!$existingEntry) {
                $savedEntry = AdvanceJadwal::create($entryData);

                return response()->json([
                    'success' => true,
                    'message' => 'Task added successfully',
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'This task already exists for the selected date.'
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error in storeSingleTask: ' . $e->getMessage());
            return response()->json(['errors' => ['error' => ['Failed to save task: ' . $e->getMessage()]]], 500);
        }
    }
    public function updatePracticalJadwal(Request $request)
    {
        $tasks = $request->input('tasks');
        $userId = Auth::id();
        $selectedMonth = now()->format('Y-m');
        $orgLevelId = session('user_role_levels')['org_hier_level_id'] ?? null;
        $doneTasks = [];

        foreach ($request->tasks as $data) {
            $taskId = $data['task_id'];
            if (array_key_exists('attendance_status', $data) && !is_null($data['attendance_status'])) {
                $attendanceData = [
                    'madani_mashwara_id'  => $data['madni_mashwara_id'] ?? null, // correct spelling
                    'hierarchy_detail_id' => $data['hierarchy_detail_id'] ?? null,
                    'created_by'          => $userId,
                ];
                if (!empty($data['advance_jd_id'])) {
                    $attendanceData['advance_jd_id'] = $data['advance_jd_id'];
                }
                $values = [
                    'status' => $data['attendance_status'],
                    'reason' => $data['attendance_reason'] ?? null,
                ];
                if ($values['status'] === 0 && empty($values['reason'])) {
                    return response()->json([
                        'success' => false,
                        'message' => "Reason is required when selecting 'No' for task {$taskId}"
                    ], 422);
                }

                EventAttendance::updateOrCreate($attendanceData, $values);
            }
            if (in_array($taskId, $doneTasks))
                continue;

            $task = AdvanceJadwal::where('advance_jadwals.id', $taskId)
                ->where('user_id', $userId)
                ->where('org_hier_level_id', $orgLevelId)
                ->leftJoin('jadwal_tasks', 'advance_jadwals.task_id', '=', 'jadwal_tasks.id')
                ->select('advance_jadwals.*', 'jadwal_tasks.reply_option')
                ->first();
            $userRoleLevels = session('user_role_levels');
            $country_id = $userRoleLevels['country_id'] ?? null;
            $client_id = $userRoleLevels['client_id'] ?? null;
            $user_dept_id = $userRoleLevels['user_dept_id'] ?? null;
            $org_hier_level_id = $userRoleLevels['org_hier_level_id'] ?? null;
            $hierarchy_details = $userRoleLevels['hierarchy_details'] ?? [];
            $lastOrgHierId = optional(end($hierarchy_details))['org_hier_id'] ?? null; 
            $role_id = $userRoleLevels['role_id'] ?? null; 
            if (!$task && !empty($data['madni_mashwara_id'])) {
                $mashwara = MadaniMashwara::find($data['madni_mashwara_id']);
                if ($mashwara) {
                    $existingTask = AdvanceJadwal::where('user_id', $userId)
                        ->where('madni_mashwara_id', $mashwara->id)
                        ->where('country_id',$country_id)
                        ->where('client_id',$client_id)
                        ->where('user_dept_id',$user_dept_id)
                        ->where('org_hier_level_id',$org_hier_level_id)
                        ->where('hierarchy_details',$lastOrgHierId)
                        ->where('role_id',$role_id)
                        ->first();
                    if (!$existingTask) {
                        $task = new AdvanceJadwal();
                        $task->user_id            = $userId;
                        $task->role_id            = $role_id ?? null;
                        $task->country_id         = $mashwara->pms_country_id;
                        $task->client_id          = $mashwara->client_id;
                        $task->user_dept_id       = $mashwara->department_id;
                        $task->org_hier_level_id  = $mashwara->level;
                        $task->hierarchy_details  = $data['hierarchy_detail_id'];
                        $task->date               = now()->toDateString();
                        $task->start_time         = $data['start_time'];
                        $task->end_time           = $data['end_time'];
                        $task->more_info          = $mashwara->work_details;
                        $task->place              = $mashwara->location;
                        $task->madni_mashwara_id  = $mashwara->id;
                        $task->is_practical       = 1;
                        $task->save();
                    } else {
                        $task = $existingTask;
                    }
                }
            }
                    
            if (!$task)
                continue;

            // Alternate Work Case
            if (isset($data['alternate_work']) && (($data['reply_value'] ?? null) === '0'
                || ($task->reply_option == 3 && ($data['get'] ?? null) == 0)
            )) {
                $alt = $data['alternate_work'];

                $isChanged = (
                    $task->work != ($alt['work'] ?? null) ||
                    $task->task_id != ($alt['task_id'] ?? null)
                );

                $task->fill([
                    'work'       => $alt['work'] ?? null,
                    'task_id'    => $alt['task_id'] ?? null,
                    'place'      => $alt['place'] ?? null,
                    'start_time' => $alt['start_time'] ?? null,
                    'end_time'   => $alt['end_time'] ?? null,
                    'more_info'  => $alt['more_info'] ?? null,
                    'is_change'  => $isChanged ? 1 : ($task->is_change ?? 0),
                    'history'    => $isChanged ? json_encode([
                        'task_id' => $task->task_id,
                        'work' => $task->work,
                        'updated_at' => now()->toDateTimeString()
                    ]) : $task->history,
                    'reply_value'      => null,
                    'comparison_data'  => null,
                    'question_answers' => null,
                    'is_practical'     => 0,
                ]);

                if ($isChanged && $task->task_id) {
                    $taskCount = TaskUpdateCount::firstOrCreate(
                        ['task_id' => $task->task_id, 'month' => $selectedMonth],
                        ['count' => 0]
                    );
                    $taskCount->increment('count');
                }
            } else {
                // Normal Task Fill
                $task->fill([
                    'is_practical' => 1,
                    'start_time'   => $data['start_time'] ?? null,
                    'end_time'     => $data['end_time'] ?? null,
                    'more_info'    => $data['more_info'] ?? null,
                ]);

                // Reply Option Handling
                if ($task->reply_option == 3) {
                    $total = $data['total'] ?? null;
                    $get = $data['get'] ?? null;

                    if ($total > 0 && $get >= 0) {
                        $task->comparison_data = json_encode(['total' => $total, 'get' => $get]);
                        $task->reply_value = number_format(($get / $total) * 100, 2);
                    }
                } else {
                    $task->reply_value = $data['reply_value'] ?? null;
                    $task->comparison_data = null;
                }

                // Question Handling
                $showQ = ($task->reply_option == 1 && $data['reply_value'] === '1')
                    || ($task->reply_option == 2 && ($data['reply_value'] ?? 0) > 0)
                    || ($task->reply_option == 3 && ($data['total'] ?? 0) > 0);

                $task->question_answers = $showQ && !empty($data['questions'])
                    ? json_encode(array_column(collect($data['questions'])->sortBy('question_index')->toArray(), 'answer'))
                    : null;
            }

            try {
                $task->save();
                $doneTasks[] = $taskId;
            } catch (\Exception $e) {
                Log::error("Task save failed", ['task_id' => $taskId, 'error' => $e->getMessage()]);
            }
        }

        return response()->json(['success' => true, 'message' => 'All tasks updated successfully']);
    }
    public function submitPracticalJadwal(Request $request)
    {
        $user_id = Auth::id();
        $org_hier_level_id = session('user_role_levels')['org_hier_level_id'] ?? null;
        $hierarchy_details = session('user_role_levels')['hierarchy_details'] ?? [];
        $lastOrgHierId = optional(end($hierarchy_details))['org_hier_id'] ?? null;
        $month = $request->input('month');
        $year = substr($month, 0, 4);
        $month_number = substr($month, 5, 2);

        $days_in_month = cal_days_in_month(CAL_GREGORIAN, $month_number, $year);
        $required_days = ($days_in_month == 31) ? 26 : 25;
        $submitted_days = AdvanceJadwal::where('user_id', $user_id)
            ->where('org_hier_level_id', $org_hier_level_id)
            ->where('is_practical', 1)
            ->whereYear('date', $year)
            ->whereMonth('date', $month_number)
            ->distinct('date')
            ->count('date');
        $scheduleDelayPerms = false;
        if ($submitted_days >= $required_days) {
            $scheduleDelay = DB::table('schedule_delay')
                ->where('user_id', $user_id)
                ->orderByDesc('id')
                ->first();
            $alreadySubmitted = DB::table('jadwal_submission_details')
                ->where('jadwal_type', 2)
                ->where('month', $month_number)
                ->where('year', $year)
                ->where('created_by', $user_id)
                ->where('hierarchy_detail_id', $lastOrgHierId)
                ->first();

            if ($alreadySubmitted) {
                if ($scheduleDelay && $scheduleDelay->activated_at) {
                    $scheduleMonth = \Carbon\Carbon::parse($scheduleDelay->activated_at)->format('Y-m');
                    $requestMonthYear = \Carbon\Carbon::parse($month)->format('Y-m');
                    if ($scheduleMonth === $requestMonthYear) {
                        $scheduleDelayPerms = true;
                    }
                }
                if ($scheduleDelayPerms) {
                    DB::table('jadwal_submission_details')
                        ->where('id', $alreadySubmitted->id)
                        ->update([
                            'updated_at' => now()
                        ]);

                    return response()->json([
                        'success' => true,
                        'message' => 'Practical Jadwal updated successfully with permission.'
                    ]);
                }
                return response()->json([
                    'success' => false,
                    'title' => 'Already Submitted',
                    'message' => 'You have already submitted the Practical Jadwal for this month.'
                ]);
            }
            DB::table('jadwal_submission_details')->insert([
                'jadwal_type' => 2,
                'month' => $month_number,
                'year' => $year,
                'ym_index' => $year . str_pad($month_number, 2, '0', STR_PAD_LEFT),
                'numbers' => 3,
                'submission_date' => now()->toDateString(),
                'hierarchy_detail_id' => $lastOrgHierId,
                'created_by' => $user_id,
                'created_at' => now(),
                // 'updated_at' => now(),
            ]);

            return response()->json(['success' => true, 'message' => 'Practical Jadwal submitted successfully.']);
        } else {
            $pending_days = $required_days - $submitted_days;
            return response()->json(['success' => false, 'title' => 'Incomplete Jadwal', 'message' => "Your jadwal for $pending_days days is still pending."]);
        }
    }
    public function saveAttendancePracticalJadwal(Request $request)
    {
        $userId = Auth::id();

        $validated = $request->validate([
            'advance_jd_id' => 'required|integer',
            'madni_mashwara_id' => 'nullable|integer',
            'hierarchy_detail_id' => 'required|integer',
            'status' => 'required|in:1,0',
            'reason' => 'nullable|string'
        ]);

        if ($validated['status'] === '0' && empty($validated['reason'])) {
            return response()->json([
                'success' => false,
                'message' => 'Reason is required when selecting No'
            ], 422);
        }

        // Check if attendance already exists
        $existingAttendance = EventAttendance::where([
            'advance_jd_id' => $validated['advance_jd_id'],
            'madani_mashwara_id' => $validated['madni_mashwara_id'],
            'hierarchy_detail_id' => $validated['hierarchy_detail_id'],
            'created_by' => $userId,
        ])->first();

        if ($existingAttendance) {
            return response()->json([
                'success' => false,
                'message' => 'Attendance already marked for this event.'
            ], 422);
        }

        // Create or update attendance
        $attendance = EventAttendance::updateOrCreate(
            [
                'advance_jd_id' => $validated['advance_jd_id'],
                'madani_mashwara_id' => $validated['madni_mashwara_id'],
                'hierarchy_detail_id' => $validated['hierarchy_detail_id'],
                'created_by' => $userId,
            ],
            [
                'status' => $validated['status'],
                'reason' => $validated['reason'],
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Attendance saved successfully',
            'data' => $attendance
        ]);
    }
}
