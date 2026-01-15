<?php

namespace App\Http\Controllers;


use App\Helpers\Helper;
use App\Models\JadwalWork;
use Illuminate\Http\Request;
use App\Helpers\CommonHelper;
use App\Models\AdvanceJadwal;
use App\Models\EventAttendance;
use App\Services\KpisApiService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Requests\PracticalJadwal\UpdatePracticalJadwal;
use Illuminate\Support\Facades\Validator;
use App\Models\{User, JadwalTask, Jadwal, JadwalAssign, JadwalAssignHierarchyDetail, TaskUpdateCount, MadaniMashwara, JadwalSubmissionNumber};

class JDController extends Controller
{
  protected $kpisApiService;

  public function __construct(KpisApiService $kpisApiService)
  {
    $this->kpisApiService = $kpisApiService;
    $this->middleware('permission:jadwal-list', ['only' => ['index']]);
    $this->middleware('permission:jadwal-create', ['only' => ['create']]);
    $this->middleware('permission:jadwal-store', ['only' => ['store']]);
    $this->middleware('permission:jadwal-view', ['only' => ['view']]);
    $this->middleware('permission:jadwal-edit', ['only' => ['edit', 'store']]);
    $this->middleware('permission:check-jd', ['only' => ['check_jd', 'searchSelectedJd']]);
    $this->middleware('permission:jadwal-task-search', ['only' => ['searchJadwalTask']]);
    $this->middleware('permission:jadwal-task-store', ['only' => ['storeSingleTask']]);
    $this->middleware('permission:advance-jadwal-entry', ['only' => ['create_advance_jadwal']]);
    $this->middleware('permission:advance-jadwal-entry-get_dates', ['only' => ['getDates']]);
    // $this->middleware('permission:jadwal-store-advance', ['only' => ['storeAdvanceJadwal']]);
    $this->middleware('permission:jadwal-delete-advance', ['only' => ['deleteAdvanceJadwal']]);
    $this->middleware('permission:practical-jadwal', ['only' => ['practical.jadwal']]);
    $this->middleware('permission:jadwal-get-tasks-by-date', ['only' => ['getTasksByDate']]);
    $this->middleware('permission:practical-jadwal-update-task', ['only' => ['updatePracticalJadwal']]);
    $this->middleware('permission:jadwal-submit-practical-jadwal', ['only' => ['submitPracticalJadwal']]);
    $this->middleware('permission:jd-submission-no', ['only' => ['createJdSubmissionsNo']]);
    $this->middleware('permission:jd-submission-no-store', ['only' => ['storeJdSubmissionNumber']]);
    $this->middleware('permission:list-submission-number', ['only' => ['listJdSubmissionsNo']]);
    $this->middleware('permission:submission-point-settings', ['only' => ['submissionPointSettings']]);
    $this->middleware('permission:bulk-advance-jadwal-entry', ['only' => ['bulk_create_advance_jadwal']]);
    $this->middleware('permission:jadwal-bulk-store-advance-shura', ['only' => ['bulk_storeAdvanceJadwal']]);
    $this->middleware('permission:jadwal-get-work-types', ['only' => ['getWorkTypesAjax']]);
  }
  public function index(Request $request)
  {
    if ($request->ajax()) {
      $query = Jadwal::select('id', 'jadwal_title', 'created_at', 'user_id')
        ->with('user')
        ->whereHas('works', function ($query) {
          $query->where('is_enable', 1);
        })
        ->orderBy('created_at', 'desc');
      if (Auth::id() != 1) {
        $query->where('user_id', Auth::id());
      }
      return DataTables::of($query)
        ->addColumn('user_name', function ($jadwal) {
          return $jadwal->user ? ($jadwal->user->username ?? 'Unknown') : 'Unknown';
        })
        ->addColumn('created_at', function ($jadwal) {
          return $jadwal->created_at ? $jadwal->created_at->format('Y-m-d H:i:s') : 'N/A';
        })
        ->addColumn('action', function ($jadwal) {
          return '<button class="btn btn-light-info icon-btn b-r-4 mr-1 view-jadwal" data-id="' . $jadwal->id . '">
                                <i class="ti ti-eye text-info"></i>
                            </button>
                            <a href="' . route('jadwal.edit', $jadwal->id) . '" class="btn btn-light-success icon-btn b-r-4">
                                <i class="ti ti-edit text-success"></i>
                            </a>';
        })
        ->rawColumns(['action'])
        ->make(true);
    }

    return view('admin.jd.jd-list.list');
  }

  public function create()
  {
    $jadwalTasks = JadwalTask::where('is_enable', 1)
      ->with('point')
      ->get();

    foreach ($jadwalTasks as $task) {
      $points = $task->point;
      $maxNumber = 0;

      if ($points && $points->isNotEmpty()) {
        $maxNumber = $points->pluck('number_obtain')->map(function ($value) {
          return intval($value) ?: 0;
        })->max() ?: 0;
      }

      $task->max_number_obtain = $maxNumber;
    }

    return view('admin.jd.jd-create.create', compact('jadwalTasks'));
  }

  public function searchJadwalTask(Request $request)
  {
    $search = $request->q;

    $query = JadwalTask::where('is_enable', 1)
      ->with('point');

    if ($search) {
      $query->where('heading', 'like', '%' . $search . '%');
    }

    $tasks = $query->limit(20)->get();

    return response()->json($tasks->map(function ($task) {

      $points = $task->point;
      $maxNumber = 0;

      if ($points && $points->isNotEmpty()) {
        $maxNumber = $points->pluck('number_obtain')->map(function ($value) {
          return intval($value) ?: 0;
        })->max() ?: 0;
      }

      return [
        'id' => $task->id,
        'heading' => $task->heading,
        'number_obtain' => $maxNumber,
      ];
    }));
  }


  public function store(Request $request)
  {
    $validatedData = $request->validate([
      'jadwal_title' => 'required|string|max:255|unique:jadwals,jadwal_title',
      'jadwal' => 'required|array|min:1',
      'jadwal.*' => 'integer|exists:jadwal_tasks,id',
    ], [
      'jadwal_title.required' => 'The jadwal title field is required.',
      'jadwal_title.unique' => 'Jadwal title already exists.',
      'jadwal.required' => 'The jadwal field is required.',
      'jadwal.min' => 'At least one jadwal work must be selected.',
    ]);

    $jadwalOptions = JadwalTask::whereIn('id', $validatedData['jadwal'])->where('is_enable', 1)->get();
    $maxNumbers = $jadwalOptions->map(function ($task) {
      $pointSetting = $task->point;
      return $pointSetting->max('number_obtain') ?? 0;
    });

    $overallMax = $maxNumbers->sum();

    $jadwal = Jadwal::create([
      'jadwal_title' => $validatedData['jadwal_title'],
      'total_number' => $overallMax,
      'user_id' => Auth::id(),
    ]);

    $jadwal->works()->sync($validatedData['jadwal']);

    if ($request->input('action') === 'update') {
      return redirect()->route('jadwal.index')->with('success', 'Jadwal updated successfully');
    }

    return redirect()->back()->with('success', 'Jadwal saved successfully');
  }

  public function check_jd()
  {
    try {
      $years = Helper::getYears();
      $months = Helper::getMonths();
      $users = User::all();

      $getUserWiseHierarchyData = CommonHelper::getUserWiseHierarchyData($this->kpisApiService);

      return view('admin.jd.check_jd.view', array_merge([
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
      return view('admin.finance', compact('countries', 'selections'))
        ->with('error', 'Failed to fetch data: ' . $e->getMessage());
    }
  }
  public function searchSelectedJd(Request $request)
  {
    $year = $request->year;
    $month = $request->month;

    $date = \Carbon\Carbon::createFromFormat('Y-m', "$year-$month");
    $records = collect();

    for ($i = 0; $i < 12; $i++) {
      $records = JadwalAssign::where([
        'year' => $date->year,
        'month' => $date->month,
        'role_selection' => $request->role_selection,
        'pms_country_id' => $request->pms_country_id,
        'client_id' => $request->client_id,
        'level' => $request->level,
        'is_latest' => 0,
      ])->get();

      if ($records->isNotEmpty())
        break;

      $date->subMonth();
    }

    if ($records->isEmpty()) {
      return response()->json(['success' => false, 'message' => 'No record found.']);
    }

    $hierarchyLevels = array_values(array_filter($request->hierarchy_levels ?? []));
    if (empty($hierarchyLevels)) {
      return response()->json(['success' => false, 'message' => 'No hierarchy levels provided.']);
    }

    $lastLevel = end($hierarchyLevels);

    $base = DB::table('jadwal_assigns as ja')
      ->join('jadwals as j', 'j.id', '=', 'ja.jadwal_id')
      ->select('j.jadwal_title', 'ja.hierarchy_levels', 'ja.hierarchy_detail_id', 'ja.year', 'ja.month', 'ja.created_at')
      ->where([
        'ja.year' => $date->year,
        'ja.month' => $date->month,
        'ja.role_selection' => $request->role_selection,
        'ja.pms_country_id' => $request->pms_country_id,
        'ja.client_id' => $request->client_id,
        'ja.level' => $request->level,
        'ja.is_latest' => 0,
      ])->get();

    // Exact match
    $userLevels = collect($hierarchyLevels)->sort()->values();

    $exact = $base->filter(function ($item) use ($userLevels) {
      $itemLevels = collect(json_decode($item->hierarchy_levels ?? '[]'))->sort()->values();
      return $userLevels->diff($itemLevels)->isEmpty();
    });

    if ($exact->isNotEmpty()) {
      return response()->json([
        'success' => true,
        'data' => $exact,
        'match_type' => 'exact'
      ]);
    }

    // Fallback: last level in detail IDs
    $fallback = $base->first(
      fn($item) =>
      collect(json_decode($item->hierarchy_detail_id ?? '[]'))->contains($lastLevel)
    );

    return $fallback
      ? response()->json(['success' => true, 'data' => [$fallback], 'match_type' => 'fallback'])
      : response()->json(['success' => false, 'message' => 'No records found.']);
  }

  public function view($id)
  {
    $jadwal = Jadwal::with([
      'works' => function ($query) {
        $query->where('is_enable', 1)->with('point');
      }
    ])->find($id);

    if (!$jadwal) {
      return response()->json(['error' => 'Jadwal not found'], 404);
    }

    return response()->json([
      'jadwal' => $jadwal,
      'user_name' => $jadwal->user->name ?? 'N/A',
    ]);
  }

  public function edit($id)
  {
    $jadwal = Jadwal::with('works')->findOrFail($id);

    $jadwalTasks = JadwalTask::where('is_enable', 1)
      ->with('point')
      ->get();

    foreach ($jadwalTasks as $task) {
      $points = $task->point;
      $maxNumber = 0;

      if ($points && $points->isNotEmpty()) {
        $maxNumber = $points->pluck('number_obtain')->map(function ($value) {
          return intval($value) ?: 0;
        })->max() ?: 0;
      }

      $task->max_number_obtain = $maxNumber;
    }

    $selectedWorks = $jadwal->works->pluck('id')->toArray();

    return view('admin.jd.jd-list.edit', compact('jadwal', 'jadwalTasks', 'selectedWorks'));
  }


  public function create_advance_jadwal(Request $request)
  {
    $userRoleLevels = session('user_role_levels');
    $role_id = $userRoleLevels['role_id'] ?? '';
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
    //	'print'_r($ad_month); print_R($ad_year);exit;
    // 🔹 Permission check
    $result = $this->checkJadwalPermission($country_id, $client_id, $user_dept_id, $user_type, $org_hier_level_id, $hierarchyDetails, $ad_month, $ad_year);

    // if (empty($result)) {
    //     return view('advance-jadwal.create', [
    //         'workTypes' => [],
    //         'dates' => [],
    //         'savedEntries' => [],
    //         'usedWorkTypes' => [],
    //     ])->with('error', 'Your schedule has not been set. Please contact the admin!');
    // }
    if (!empty($result)) {

      if ($result->jadwal_permission == 2) {
        return view('advance-jadwal.create', [
          'workTypes' => [],
          'dates' => [],
          'bulk' => 0,
          'savedEntries' => [],
          'usedWorkTypes' => [],
        ])->with('error', 'You don’t have permission to fill this!');
      }
    }

    // 🔹 WorkTypes load
    $workTypes = $this->getWorkTypes($country_id, $client_id, $org_hier_level_id, $user_type, $hierarchyDetails, $user_dept_id, $work_time = null);

    // 🔹 Month + Dates + Saved Entries
    $user_id = Auth::id();
    $monthOptions = Helper::getMonthOptions($user_id);
    $selectedOption = collect($monthOptions)->firstWhere('value', $selectedMonth);
    $month = $selectedOption ? $selectedOption['value'] : $selectedMonth;
    $dates = Helper::getDatesInMonth($month);
    $savedEntries = $this->getSavedEntries($user_id, $role_id, $org_hier_level_id, $month, $hierarchyDetails, $user_dept_id);

    // Extract used work types
    $usedWorkTypes = $this->extractUsedWorkTypes($savedEntries);
    $madaniMashwaraEntries = $this->getMadaniMashwaraEntries($user_id, $org_hier_level_id, $month, $hierarchyDetails, $user_type);
    $selectedHierarchyEntries = $this->getSelectedHierarchyEntries($user_id, $role_id, $country_id, $client_id, $org_hier_level_id, $user_dept_id, $hierarchyDetails, $month);
    return view('advance-jadwal.create', compact('workTypes', 'dates', 'savedEntries', 'usedWorkTypes', 'madaniMashwaraEntries', 'selectedHierarchyEntries'));
  }


  public function getDates(Request $request)
  {
    $userRoleLevels = session('user_role_levels');
    $role_id = $userRoleLevels['role_id'] ?? '';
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
    $result = $this->checkJadwalPermission($country_id, $client_id, $user_dept_id, $user_type, $org_hier_level_id, $hierarchyDetails, $ad_month, $ad_year);


    // 🔹 WorkTypes load
    $workTypes = $this->getWorkTypes($country_id, $client_id, $org_hier_level_id, $user_type, $hierarchyDetails, $user_dept_id, $work_time = null);

    // 🔹 Dates + Saved Entries
    $user_id = Auth::id();
    $dates = Helper::getDatesInMonth($selectedMonth);
    $savedEntries = $this->getSavedEntries($user_id, $role_id, $org_hier_level_id, $selectedMonth, $hierarchyDetails, $user_dept_id);

    // Extract used work types
    $usedWorkTypes = $this->extractUsedWorkTypes($savedEntries);
    $selectedHierarchyEntries = $this->getSelectedHierarchyEntries($user_id, $role_id, $country_id, $client_id, $org_hier_level_id, $user_dept_id, $hierarchyDetails, $selectedMonth);
    $madaniEntries = $this->getMadaniMashwaraEntries(
      $user_id,
      $org_hier_level_id,
      $selectedMonth,
      $hierarchyDetails,
      $user_type
    );

    $viewData = [
      'workTypes'    => $workTypes,
      'dates'        => $dates,
      'savedEntries' => $savedEntries,
      'usedWorkTypes' => $usedWorkTypes,
      'madaniEntries' => $madaniEntries,
      'selectedHierarchyEntries' => $selectedHierarchyEntries,
    ];
    // if (empty($result)) {
    //     return response()->json([
    //         'html'  => view('advance-jadwal.create-advance-jadwal-partial', $viewData)->render(),
    //         'error' => 'Your schedule has not been set. Please contact the admin!',
    //     ]);
    // }
    if (!empty($result)) {
      if ($result->jadwal_permission == 2) {
        return response()->json(data: [
          'html'  => view('advance-jadwal.create-advance-jadwal-partial', $viewData)->render(),
          'error' => 'You don’t have permission to fill this!',
        ]);
      }
    }
    return response()->json(data: [
      'html'  => view('advance-jadwal.create-advance-jadwal-partial', $viewData)->render(),
      'error' => null,
    ]);
  }

  private function checkJadwalPermission($country_id, $client_id, $user_dept_id, $user_type, $org_hier_level_id, $hierarchyDetails, $ad_month, $ad_year)
  {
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

    if ($user_type) {
      $query->where('role_selection', $user_type);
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

    return $query->first();
  }

  private function getWorkTypes($country_id, $client_id, $org_hier_level_id, $user_type, $hierarchyDetails, $user_dept_id,$work_time)
  {
    $query = JadwalAssign::where('jadwal_assigns.pms_country_id', $country_id)
      ->where('jadwal_assigns.client_id', $client_id)
      ->where('jadwal_assigns.level', $org_hier_level_id)
      ->where('jadwal_assigns.role_selection', $user_type)
      ->whereJsonContains('jadwal_assigns.hierarchy_levels', $hierarchyDetails)
      ->where('jadwal_assigns.is_latest', 0);
    if (is_null($user_dept_id)) {
      $query->whereNull('jadwal_assigns.department_id');
    } else {
      $query->where('jadwal_assigns.department_id', $user_dept_id);
    }

    return $query->join('jadwal_works', 'jadwal_assigns.jadwal_id', '=', 'jadwal_works.jadwal_id')
      ->join('jadwal_tasks', 'jadwal_works.jadwal_task_id', '=', 'jadwal_tasks.id')
      ->when($work_time, function ($q) use ($work_time) {
        $q->where('jadwal_tasks.work_time', $work_time);
      })
      ->leftJoin('task_departments', 'task_departments.jadwal_task_id', '=', 'jadwal_tasks.id')
      ->selectRaw('jadwal_tasks.id,jadwal_tasks.heading,jadwal_tasks.target,jadwal_tasks.pms_country_id,jadwal_tasks.client_id,
      jadwal_tasks.level,jadwal_tasks.level_task,jadwal_tasks.meeting_type,GROUP_CONCAT(DISTINCT task_departments.department_id ORDER BY task_departments.department_id SEPARATOR ",") AS department_ids
      ')
      ->groupBy(
        'jadwal_tasks.id',
        'jadwal_tasks.heading',
        'jadwal_tasks.target',
        'jadwal_tasks.pms_country_id',
        'jadwal_tasks.client_id',
        'jadwal_tasks.level',
        'jadwal_tasks.level_task',
        'jadwal_tasks.meeting_type'
      )
      ->get()
      ->map(function ($item) {
        return ['heading' => $item->heading, 'target' => $item->target, 'id' => $item->id, 'client_id' => $item->client_id, 'pms_country_id' => $item->pms_country_id, 'level_task' => $item->level_task, 'meeting_type' => $item->meeting_type, 'level' => $item->level, 'department_id' => $item->department_ids];
      })
      ->toArray();
  }
  private function getWorkTypesShura($country_id, $client_id, $hierarchyDetails, $user_dept_id, $month = null, $work_time = null)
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
    $role_id = session('user_role_levels')['role_id'] ?? null;
    //  Extract year and month (if provided)
    $year = null;
    $monthNum = null;
    if (!empty($month) && preg_match('/^(\d{4})-(\d{2})$/', $month, $matches)) {
      $year = $matches[1];
      $monthNum = ltrim($matches[2], '0');
    }
    //  Base query
    $query = JadwalAssign::query()->where('is_latest', 0)->where('role_id', $role_id);
    // Filters
    // if ($year && $monthNum) {
    //   $query->where('jadwal_assigns.year', $year)
    //     ->where('jadwal_assigns.month', $monthNum);
    // }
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
    // Final join + select
    return  $query->join('jadwal_works', 'jadwal_assigns.jadwal_id', '=', 'jadwal_works.jadwal_id')
      ->join('jadwal_tasks', 'jadwal_works.jadwal_task_id', '=', 'jadwal_tasks.id')
      ->when($work_time, function ($q) use ($work_time) {
        $q->where('jadwal_tasks.work_time', $work_time);
      })
      ->leftJoin('task_departments', 'task_departments.jadwal_task_id', '=', 'jadwal_tasks.id')
      ->selectRaw('
                jadwal_tasks.id,
                jadwal_tasks.heading,
                jadwal_tasks.target,
                jadwal_tasks.pms_country_id,
                jadwal_tasks.client_id,
                jadwal_tasks.level,
                jadwal_tasks.level_task,
                jadwal_tasks.meeting_type,
                GROUP_CONCAT(DISTINCT task_departments.department_id ORDER BY task_departments.department_id SEPARATOR ",") AS department_ids
                ')
      ->groupBy(
        'jadwal_tasks.id',
        'jadwal_tasks.heading',
        'jadwal_tasks.target',
        'jadwal_tasks.pms_country_id',
        'jadwal_tasks.client_id',
        'jadwal_tasks.level',
        'jadwal_tasks.level_task',
        'jadwal_tasks.meeting_type'
      )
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
          'department_id'    => $item->department_ids
        ];
      })
      ->toArray();
  }
  private function getSavedEntries($user_id, $role_id, $org_hier_level_id, $month, $hierarchyDetails, $user_dept_id)
  {
    if (!$user_id)
      return [];
    $lastOrgHdId = end($hierarchyDetails);
    return AdvanceJadwal::select([
      'advance_jadwals.id',
      'advance_jadwals.date',
      'advance_jadwals.work',
      'advance_jadwals.place',
      'advance_jadwals.start_time',
      'advance_jadwals.end_time',
      'advance_jadwals.more_info',
      'advance_jadwals.task_id',
      'advance_jadwals.task_selected_hd_id',
      'advance_jadwals.task_dept_id',
      'jadwal_tasks.pms_country_id',
      'jadwal_tasks.client_id',
      'jadwal_tasks.level',
      'jadwal_tasks.level_task',
      'jadwal_tasks.meeting_type',
      DB::raw('GROUP_CONCAT(task_departments.department_id) AS department_ids'),
    ])
      ->join('jadwal_tasks', 'advance_jadwals.task_id', '=', 'jadwal_tasks.id')
      ->leftJoin('task_departments', 'jadwal_tasks.id', '=', 'task_departments.jadwal_task_id')
      ->where('advance_jadwals.user_id', $user_id)
      ->where('advance_jadwals.role_id', $role_id)
      ->where('advance_jadwals.hierarchy_details', $lastOrgHdId)
      ->where('advance_jadwals.org_hier_level_id', $org_hier_level_id)
      ->where('advance_jadwals.is_practical', 0)
      ->whereYear('advance_jadwals.date', substr($month, 0, 4))
      ->whereMonth('advance_jadwals.date', substr($month, 5, 2))
      ->when($user_dept_id, fn($q) => $q->where('advance_jadwals.user_dept_id', $user_dept_id))
      ->whereNotNull('advance_jadwals.task_id')
      ->groupBy([
        'advance_jadwals.id',
        'advance_jadwals.date',
        'advance_jadwals.work',
        'advance_jadwals.place',
        'advance_jadwals.start_time',
        'advance_jadwals.end_time',
        'advance_jadwals.more_info',
        'advance_jadwals.task_id',
        'advance_jadwals.task_selected_hd_id',
        'advance_jadwals.task_dept_id',
        'jadwal_tasks.pms_country_id',
        'jadwal_tasks.client_id',
        'jadwal_tasks.level',
        'jadwal_tasks.level_task',
        'jadwal_tasks.meeting_type',
      ])
      ->orderBy('advance_jadwals.id', 'asc')
      ->get()
      ->groupBy('date')
      ->map(function ($group) {
        return $group->map(fn($entry) => [
          'id' => $entry->id,
          'work' => $entry->work,
          'place' => $entry->place,
          'start_time' => $entry->start_time,
          'end_time' => $entry->end_time,
          'more_info' => $entry->more_info,
          'task_id' => $entry->task_id,
          'task_selected_hd_id' => $entry->task_selected_hd_id,
          'task_dept_id' => $entry->task_dept_id,
          'pms_country_id' => $entry->pms_country_id,
          'client_id' => $entry->client_id,
          'level' => $entry->level,
          'level_task' => $entry->level_task,
          'meeting_type' => $entry->meeting_type,
          'department_id' => $entry->department_ids,
        ])->values();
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
  private function getMadaniMashwaraEntries($user_id, $org_hier_level_id, $month, $hierarchyDetails, $user_type)
  {
    if (!$user_id) return [];
    $lastId = end($hierarchyDetails);
    return MadaniMashwara::where('is_enable', 1)
      ->where(function ($q) use ($lastId) {
        // $q->whereJsonContains('hierarchy_levels', $lastId)
        $q->WhereJsonContains('hierarchy_detail_id', $lastId);
      })
      ->where('role_selection', $user_type)
      ->whereYear('time_date', substr($month, 0, 4))
      ->whereMonth('time_date', substr($month, 5, 2))
      ->orderBy('id', 'asc')
      ->get()
      ->groupBy(function ($entry) {
        return date('Y-m-d', strtotime($entry->time_date));
      })
      ->map(function ($group) {
        return $group->map(function ($entry) {
          return [
            'id' => $entry->id,
            'work' => $entry->subject,
            'place' => $entry->location,
            'start_time' => date('H:i:s', strtotime($entry->time_date)),
            'end_time' => null,
            'more_info' => $entry->work_details,
            'madni_mashwara_id' => $entry->id,
            'role_selection' => $entry->role_selection
          ];
        })->values();
      })
      ->toArray();
  }
  private function getSelectedHierarchyEntries($user_id, $role_id, $country_id, $client_id, $org_hier_level_id, $user_dept_id, $hierarchyDetails, $month)
  {
    $selectedHlId = end($hierarchyDetails);
    // dd($selectedHlId);
    if (!$selectedHlId)
      return [];

    return AdvanceJadwal::with('role')
    ->select(
      'advance_jadwals.*',
      'jadwal_tasks.pms_country_id',
      'jadwal_tasks.client_id',
      'jadwal_tasks.level_task',
      'jadwal_tasks.level',
      'jadwal_tasks.meeting_type',
      DB::raw('(
          SELECT GROUP_CONCAT(td.department_id)
          FROM task_departments td
          WHERE td.jadwal_task_id = advance_jadwals.task_id
      ) as department_ids')
      )
      ->leftJoin('jadwal_tasks', 'advance_jadwals.task_id', '=', 'jadwal_tasks.id')
      ->whereYear('date', substr($month, 0, 4))
      //only for those which dept id match with task dept id
      ->whereMonth('date', substr($month, 5, 2))
      ->whereNotNull('task_id')
      // Exclude entries created by the same user with same context
      ->where(function ($q) use ($user_id, $role_id, $country_id, $client_id, $org_hier_level_id, $selectedHlId, $user_dept_id) {
        $q->where(function ($sub) use ($user_id, $role_id, $country_id, $client_id, $org_hier_level_id, $selectedHlId) {
            $sub->where('advance_jadwals.country_id', '!=', $country_id)
                ->orWhere('advance_jadwals.client_id', '!=', $client_id)
                ->orWhere('advance_jadwals.org_hier_level_id', '!=', $org_hier_level_id)
                ->orWhere('advance_jadwals.hierarchy_details', '!=', $selectedHlId)
                ->orWhere('advance_jadwals.user_id', '!=', $user_id)
                ->orWhere('advance_jadwals.role_id', '!=', $role_id);
        });
        // Dept check, handle NULLs
        if ($user_dept_id) {
            $q->orWhere(function ($subDept) use ($user_dept_id) {
                $subDept->where('advance_jadwals.user_dept_id', '!=', $user_dept_id)
                        ->orWhereNull('advance_jadwals.user_dept_id');
            });
        }
    })
      ->where(function ($q) use ($selectedHlId, $country_id, $client_id, $user_dept_id, $org_hier_level_id) {
        // ---- Tasks for the same hierarchy ----
        $q->where(function ($q1) use ($selectedHlId, $country_id, $client_id, $user_dept_id, $org_hier_level_id) {
          $q1->where('advance_jadwals.task_selected_hd_id', $selectedHlId)
            ->where('jadwal_tasks.level', $org_hier_level_id)
            ->whereRaw("FIND_IN_SET(?, advance_jadwals.task_dept_id) > 0", [$user_dept_id])
            ->where(function ($f1) use ($country_id, $client_id, $user_dept_id) {
              $f1->where(function ($x) use ($country_id) {
                $x->whereRaw('JSON_CONTAINS(advance_jadwals.country_id, ?)', ['"' . $country_id . '"'])
                  ->orWhere('advance_jadwals.country_id', $country_id);
                })
                ->where(function ($x) use ($client_id) {
                  $x->whereRaw('JSON_CONTAINS(advance_jadwals.client_id, ?)', ['"' . $client_id . '"'])
                    ->orWhere('advance_jadwals.client_id', $client_id);
                })
                ->where(function ($x) use ($user_dept_id) {
                  $x->whereRaw('JSON_CONTAINS(advance_jadwals.user_dept_id, ?)', ['"' . $user_dept_id . '"'])
                    ->orWhere('advance_jadwals.user_dept_id', $user_dept_id)
                    ->orWhereRaw("FIND_IN_SET(?, advance_jadwals.task_dept_id) > 0", [$user_dept_id]);
                });
            });
        })
        // ---- Tasks for everyone (task_selected_hd_id = 0) ----
        ->orWhere(function ($q2) use ($country_id, $client_id, $user_dept_id, $org_hier_level_id) {
          $q2->where('advance_jadwals.task_selected_hd_id', 0)
            ->where('jadwal_tasks.level', $org_hier_level_id)
            ->where(function ($f2) use ($country_id, $client_id, $user_dept_id) {
              // Country filter
              $f2->where(function ($x) use ($country_id) {
                $x->where(function ($c) use ($country_id) {
                  $c->where('advance_jadwals.role_id', RUKNE_SHURA)
                    ->whereRaw('JSON_CONTAINS(advance_jadwals.country_id, ?)', ['"' . $country_id . '"']);
                })
                ->orWhere(function ($c) use ($country_id) {
                  $c->where('advance_jadwals.role_id', '!=', RUKNE_SHURA)
                    ->where(function ($y) use ($country_id) {
                      $y->where('advance_jadwals.country_id', $country_id)
                        ->orWhere('jadwal_tasks.pms_country_id', $country_id);
                  });
                });
              });
              // Client filter
              $f2->where(function ($x) use ($client_id) {
                $x->where(function ($c) use ($client_id) {
                  $c->where('advance_jadwals.role_id', RUKNE_SHURA)
                    ->whereRaw('JSON_CONTAINS(advance_jadwals.client_id, ?)', ['"' . $client_id . '"']);
                })
                ->orWhere(function ($c) use ($client_id) {
                  $c->where('advance_jadwals.role_id', '!=', RUKNE_SHURA)
                  ->where(function ($y) use ($client_id) {
                    $y->where('advance_jadwals.client_id', $client_id)
                      ->orWhere('jadwal_tasks.client_id', $client_id);
                  });
                });
              });
              //Department filter
              $f2->where(function ($x) use ($user_dept_id) {
                // ROLE = RUKNE_SHURA (44) → match from user_dept_id (JSON)
                $x->where(function ($c) use ($user_dept_id) {
                  $c->where('advance_jadwals.role_id', RUKNE_SHURA)
                    ->whereRaw(
                      'JSON_CONTAINS(advance_jadwals.user_dept_id, ?)',
                      ['"' . $user_dept_id . '"']
                    );
                })
                // ROLE != RUKNE_SHURA → match ONLY from task_dept_id
                ->orWhere(function ($c) use ($user_dept_id) {
                  $c->where('advance_jadwals.role_id', '!=', RUKNE_SHURA)
                    ->whereRaw(
                      'FIND_IN_SET(?, advance_jadwals.task_dept_id) > 0',
                      [$user_dept_id]
                    );
                });
              });
            });
        });
      })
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
            'task_selected_hd_id' => $entry->task_selected_hd_id,
            'role_name' => $entry->role ? $entry->role->name : null,
            'role_id'   => $entry->role ? $entry->role->id : null,
            'pms_country_id' => $entry->pms_country_id,
            'client_id'      => $entry->client_id,
            'level_task'     => $entry->level_task,
            'level'          => $entry->level,
            'meeting_type'   => $entry->meeting_type,
            'department_id' => (string) ($entry->department_ids ?? ''),
          ];
        })->values();
      })
      ->toArray();
    // dd(DB::getQueryLog());
  }

  public function storeAdvanceJadwal(Request $request)
  {
    $userRoleLevels = session('user_role_levels');
    $country_id = $userRoleLevels['country_id'] ?? null;
    $client_id = $userRoleLevels['client_id'] ?? null;
    $user_dept_id = $userRoleLevels['user_dept_id'] ?? null;
    $user_type = $userRoleLevels['user_type'] ?? null;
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

    if ($user_type) {
      $query->where('role_selection', $user_type);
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

    // if (empty($result)) {
    //     return redirect()->back()->with('error', 'Your schedule has not been set. Please contact the admin!');
    // }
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
      $madani_places = $request->input('madani_place', []);
      $madani_start_times = $request->input('madani_start_time', []);
      $madani_end_times = $request->input('madani_end_time', []);
      $madani_more_infos = $request->input('madani_more_info', []);
      $madni_mashwara_ids = $request->input('madni_mashwara_id', []);
      $madani_ids = $request->input('madani_id', []);
      $task_selected_hd_id = $request->input('org_hierarchy', []);
      $task_dept_id = $request->input('department', []);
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
            'task_selected_hd_id' => (($task_selected_hd_id[$date][$index] ?? null) === 'everyone') ? 0 : ($task_selected_hd_id[$date][$index] ?? null),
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
                  'place' => $existingEntry->place,
                  'updated_at' => now()->toDateTimeString()
                ]);

                if ($existingEntry->task_id) {
                  $taskCount = TaskUpdateCount::firstOrCreate(
                    [
                      'task_id'            => $existingEntry->task_id,
                      'month'              => $selectedMonth,
                      'user_id'            => $user_id,
                      'role_id'            => $role_id,
                      'country_id'         => $country_id,
                      'client_id'          => $client_id,
                      'user_dept_id'       => $user_dept_id,
                      'org_hier_level_id'  => $org_hier_level_id,
                      'hierarchy_details'  => $lastOrgHierId,
                    ],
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
              ->where('task_selected_hd_id', $entryData['task_selected_hd_id'])
              ->where('task_dept_id', $entryData['task_dept_id'])
              ->first();

            if (!$existingEntry) {
              AdvanceJadwal::create($entryData);
            }
          }
        }
      }
      if (!empty($madni_mashwara_ids) && is_array($madni_mashwara_ids)) {
        foreach ($madni_mashwara_ids as $date => $madniArray) {
          if (!is_array($madniArray) || empty($madniArray)) {
            continue;
          }
          foreach ($madniArray as $index => $madni_mashwara_id) {
            if (empty($madni_mashwara_id)) {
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
              'work' => null,
              'place' => $madani_places[$date][$index] ?? 'default_place',
              'start_time' => $madani_start_times[$date][$index] ?? null,
              'end_time' => $madani_end_times[$date][$index] ?? null,
              'more_info' => $madani_more_infos[$date][$index] ?? null,
              'task_id' => null,
              'is_change' => 0,
              'madni_mashwara_id' => $madni_mashwara_id,
            ];

            $entryId = $madani_ids[$date][$index] ?? null;
            if ($entryId) {
              $existingEntry = AdvanceJadwal::where('id', $entryId)->where('user_id', operator: $user_id)->first();
              if ($existingEntry) {
                $isChanged = (
                  $existingEntry->start_time != ($madani_start_times[$date][$index] ?? null) ||
                  $existingEntry->end_time != ($madani_end_times[$date][$index] ?? null) ||
                  $existingEntry->more_info != ($madani_more_infos[$date][$index] ?? null) ||
                  $existingEntry->madni_mashwara_id != $madni_mashwara_id
                );


                if ($isChanged) {
                  $entryData['is_change'] = 1;
                  $entryData['history'] = json_encode([
                    'start_time' => $existingEntry->start_time,
                    'end_time' => $existingEntry->end_time,
                    'more_info' => $existingEntry->more_info,
                    'madni_mashwara_id' => $existingEntry->madni_mashwara_id,
                    'updated_at' => now()->toDateTimeString()
                  ]);
                } else {
                  $entryData['is_change'] = $existingEntry->is_change;
                  $entryData['history'] = $existingEntry->history;
                }

                AdvanceJadwal::where('id', $entryId)->where('user_id', $user_id)->update($entryData);
              } else {
                if (!$existingEntry) {
                  $alreadyExists = AdvanceJadwal::where('user_id', $user_id)
                    ->where('date', $date)
                    ->where('madni_mashwara_id', $madni_mashwara_id)
                    ->where('start_time', $madani_start_times[$date][$index] ?? null)
                    ->exists();

                  if (!$alreadyExists) {
                    AdvanceJadwal::create($entryData);
                  }
                }
              }
            }
          }
        }
      }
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
        ->when(!is_null($user_dept_id), function ($query) use ($user_dept_id) {
          return $query->where('user_dept_id', $user_dept_id);
        })
        ->distinct('date')
        ->count('date');

      if ($submitted_days >= $required_days) {

        $exists = DB::table('jadwal_submission_details')
          ->where('month', $month)
          ->where('year', $year)
          ->where('jadwal_type', 1)
          ->where('role_id', $role_id)
          ->where('country_id', $country_id)
          ->where('client_id', $client_id)
          ->where('user_dept_id', $user_dept_id)
          ->where('org_hier_level_id', $org_hier_level_id)
          ->where('hierarchy_detail_id', $lastOrgHierId)
          ->exists();

        if (!$exists) {
          $latestSubmission = JadwalSubmissionNumber::where([
            'role_selection' => $user_type,
            'pms_country_id' => $country_id,
            'client_id' => $client_id,
            'department_id' => $user_dept_id,
            'level' => $org_hier_level_id,
            'jadwal_type' => 1,
            'is_latest' => 1,
          ])->first();
          $numberToAssign = 0;
          if ($latestSubmission) {
            $currentDay = now()->day;
            $currentDate = \Carbon\Carbon::now();
            $currentDay = $currentDate->day;
            $currentMonth = $currentDate->month;
            $currentYear = $currentDate->year;
            $submittedMonth = $month;
            $submittedYear = $year;
            // Get all point settings for this submission
            $points = $latestSubmission->pointSettings()->orderByDesc('number_obtain')->get();
            $numberToAssign = 0;
            $isNextMonth = $submittedYear > $currentYear || ($submittedYear == $currentYear && $submittedMonth > $currentMonth);
            if ($isNextMonth) {
              //  next month range-based
              $pointSetting = $points->firstWhere(function ($point) use ($currentDay) {
                return $currentDay >= $point->day_from && $currentDay <= $point->day_to;
              });
              $numberToAssign = $pointSetting->number_obtain ?? 0;
            } else {
              // Current month submission, last category (min number)
              $numberToAssign = $points->last()->number_obtain ?? 0;
            }
          }
          DB::table('jadwal_submission_details')->insert([
            'jadwal_type' => 1,
            'month' => $month,
            'year' => $year,
            'ym_index' => $year . str_pad($month, 2, '0', STR_PAD_LEFT),
            'numbers' => $numberToAssign ?? 0,
            'submission_date' => now()->toDateString(),
            'created_by' => $user_id,
            'role_id' => $role_id,
            'country_id' => $country_id,
            'client_id' => $client_id,
            'user_dept_id' => $user_dept_id,
            'org_hier_level_id' => $org_hier_level_id,
            'hierarchy_detail_id' => $lastOrgHierId,
            'created_at' => now(),
            'updated_at' => now(),
          ]);
        }
      }
      return redirect()->route('advance.jadwal.entry', ['month' => $selectedMonth])
        ->with('success', 'Jadwal entries saved successfully!');
    } catch (\Exception $e) {
      return redirect()->back()->withErrors(['error' => 'Failed to save entries: ' . $e->getMessage()]);
    }
  }

  public function deleteAdvanceJadwal(Request $request)
  {
    try {
      $entryId = $request->input('id');
      $userId = Auth::id();

      if ($entryId && $userId) {
        $entry = AdvanceJadwal::where('id', $entryId)->where('user_id', $userId)->first();
        if ($entry) {
          $entry->delete();
          return response()->json(['success' => true, 'message' => 'Entry Deleted Successfully']);
        }
      }
      return response()->json(['success' => false, 'message' => 'Entry not found or unauthorized'], 404);
    } catch (\Exception $e) {
      return response()->json(['success' => false, 'message' => 'Error deleting entry: ' . $e->getMessage()], 500);
    }
  }
  public function practicalJadwal()
  {
    $userRoleLevels = session('user_role_levels');
    $country_id = $userRoleLevels['country_id'] ?? null;
    $client_id = $userRoleLevels['client_id'] ?? null;
    $user_dept_id = $userRoleLevels['user_dept_id'] ?? null;
    $user_type = $userRoleLevels['user_type'] ?? null;
    $org_hier_level_id = $userRoleLevels['org_hier_level_id'] ?? null;
    $hierarchy_details = $userRoleLevels['hierarchy_details'] ?? [];
    $hierarchyDetails = is_array($hierarchy_details) ? array_column($hierarchy_details, 'org_hier_id') : [];

    $month = now()->format('Y-m');
    $dates = Helper::getDatesInMonth($month);


    // Query to fetch heading and target from jadwal_tasks
    $query = JadwalAssign::where('jadwal_assigns.pms_country_id', $country_id)
      ->where('jadwal_assigns.client_id', $client_id)
      ->where('jadwal_assigns.level', $org_hier_level_id)
      ->where('jadwal_assigns.role_selection', $user_type)
      ->whereJsonContains('jadwal_assigns.hierarchy_levels', $hierarchyDetails)
      ->where('jadwal_assigns.is_latest', 0);
    // Handle department_id null case
    if (is_null($user_dept_id)) {
      $query->whereNull('jadwal_assigns.department_id');
    } else {
      $query->where('jadwal_assigns.department_id', $user_dept_id);
    }
    // DB::enableQueryLog();
    // $workTypes = $query->join('jadwal_works', 'jadwal_assigns.jadwal_id', '=', 'jadwal_works.jadwal_id')
    //   ->join('jadwal_tasks', 'jadwal_works.jadwal_task_id', '=', 'jadwal_tasks.id')
    //   ->select('jadwal_tasks.heading', 'jadwal_tasks.target', 'jadwal_tasks.id')
    //   ->distinct()
    //   ->get()
    //   ->map(function ($item) {
    //     return ['heading' => $item->heading, 'target' => $item->target, 'id' => $item->id];
    //   })
    //   ->toArray();
    $workTypes = $this->getWorkTypes($country_id, $client_id, $org_hier_level_id, $user_type, $hierarchyDetails, $user_dept_id, $work_time = null);
    $workTypes = !empty($workTypes) ? $workTypes : [];

    $dates = [];

    $usedWorkTypes = [];

    return view('advance-jadwal.practical-jadwal', compact('dates',  'workTypes', 'usedWorkTypes'));
  }
  public function getTasksByDate(Request $request)
  {
    $userRoleLevels = session('user_role_levels');
    $hierarchyDetails = $userRoleLevels['hierarchy_details'];
    $lastHierarchy = end($hierarchyDetails);
    $orgHierId = $lastHierarchy['org_hier_id'] ?? null;
    $org_hier_level_id = $userRoleLevels['org_hier_level_id'] ?? null;
    $user_type = $userRoleLevels['user_type'] ?? null;
    $client_id = $userRoleLevels['client_id'] ?? null;
    $dept_id = $userRoleLevels['user_dept_id'] ?? null;
    $hierarchy_details = $userRoleLevels['hierarchy_details'] ?? [];
    $lastOrgHierId = optional(end($hierarchy_details))['org_hier_id'] ?? null;
    $date = $request->input('date');
    $user_id = Auth::id();
    $country_id = $userRoleLevels['country_id'];
    $role_id = $userRoleLevels['role_id'];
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
      ->where('hierarchy_detail_id', $lastOrgHierId)
      ->where('role_id', $role_id)
      ->where('country_id', $country_id)
      ->where('client_id', $client_id)
      ->where('user_dept_id', $dept_id)
      ->where('org_hier_level_id', $org_hier_level_id)
      ->exists();
    if ($isJadwalSubmitted) {
      if ($this->hasScheduleDelayPermission($scheduleDelay)) {
        $scheduleDelayPerms = true;
      }
    } else {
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
    // Step 1: Get all task_ids the user already has for this date
    $userTaskIds = AdvanceJadwal::where('user_id', $user_id)
      ->where('org_hier_level_id', $org_hier_level_id)
      ->where('country_id', $country_id)
      ->where('client_id', $client_id)
      ->where('hierarchy_details', $lastOrgHierId)
      ->whereNotNull('task_id'); //exclude madani_mshwara
    if ($dept_id) {
      $userTaskIds->where('user_dept_id', $dept_id);
    }
    $userTaskIds = $userTaskIds->whereDate('date', $date)
      ->pluck('task_id')
      ->toArray();
    // Step 2: Fetch user’s own tasks + assigned tasks (excluding duplicates)
    $rawTasks = AdvanceJadwal::query()->with('role')
      ->whereDate('advance_jadwals.date', $date)
      ->where(function ($q) use ($user_id, $org_hier_level_id, $lastOrgHierId, $userTaskIds, $country_id, $client_id, $dept_id) {
        //  Current user’s own tasks
        $q->where(function ($sub) use ($user_id, $org_hier_level_id, $lastOrgHierId, $country_id, $client_id, $dept_id) {
          $sub->where('advance_jadwals.user_id', $user_id)
            ->where('advance_jadwals.org_hier_level_id', $org_hier_level_id)
            ->where('hierarchy_details', $lastOrgHierId)
            ->where('advance_jadwals.country_id', $country_id)
            ->where('advance_jadwals.client_id', $client_id)
            ->when($dept_id, fn($q) => $q->where('advance_jadwals.user_dept_id', $dept_id));
        })
          //  Assigned tasks (for same hierarchy or "everyone")
          ->orWhere(function ($sub) use ($lastOrgHierId, $userTaskIds, $country_id, $client_id, $dept_id, $org_hier_level_id) {

            // Tasks for same hierarchy ---
            $sub->where(function ($q1) use ($lastOrgHierId, $userTaskIds, $country_id, $client_id, $dept_id,$org_hier_level_id) {
              $q1->where('advance_jadwals.task_selected_hd_id', $lastOrgHierId)
                ->where('jadwal_tasks.level', $org_hier_level_id)
                // ->whereRaw("FIND_IN_SET(?, advance_jadwals.task_dept_id) > 0", [$dept_id])
                ->whereNotIn('advance_jadwals.task_id', $userTaskIds)
                ->where(function ($f1) use ($country_id, $client_id, $dept_id) {
                  $f1->where(function ($x) use ($country_id) {
                    $x->whereRaw('JSON_CONTAINS(advance_jadwals.country_id, ?)', ['"' . $country_id . '"'])
                      ->orWhere('advance_jadwals.country_id', $country_id);
                  })
                  ->where(function ($x) use ($client_id) {
                    $x->whereRaw('JSON_CONTAINS(advance_jadwals.client_id, ?)', ['"' . $client_id . '"'])
                    ->orWhere('advance_jadwals.client_id', $client_id);
                  })
                  ->where(function ($x) use ($dept_id) {
                    $x->whereRaw('JSON_CONTAINS(advance_jadwals.user_dept_id, ?)', ['"' . $dept_id . '"'])
                    ->orWhere('advance_jadwals.user_dept_id', $dept_id)
                    ->orWhere('task_departments.department_id', $dept_id);
                  });
                });
            })
            //  "Everyone" tasks but level-based ---
            ->orWhere(function ($q2) use ($userTaskIds,$country_id, $client_id,$dept_id,$org_hier_level_id) {
              $q2->where('advance_jadwals.task_selected_hd_id', 0)
                ->where('jadwal_tasks.level', $org_hier_level_id)
                ->whereNotIn('advance_jadwals.task_id', $userTaskIds)
                ->where(function ($f2) use ($country_id, $client_id, $dept_id) {
                  /* ================= COUNTRY ================= */
                  $f2->where(function ($x) use ($country_id) {
                    $x->where(function ($c) use ($country_id) {
                      $c->where('advance_jadwals.role_id', RUKNE_SHURA)
                      ->whereRaw(
                        'JSON_CONTAINS(advance_jadwals.country_id, ?)',
                        ['"' . $country_id . '"']
                      );
                    })
                    ->orWhere(function ($c) use ($country_id) {
                      $c->where('advance_jadwals.role_id', '!=', RUKNE_SHURA)
                        ->where(function ($y) use ($country_id) {
                          $y->where('advance_jadwals.country_id', $country_id)
                          ->orWhere('jadwal_tasks.pms_country_id', $country_id);
                        });
                    });
                  });
                  /* ================= CLIENT ================= */
                  $f2->where(function ($x) use ($client_id) {
                    $x->where(function ($c) use ($client_id) {
                      $c->where('advance_jadwals.role_id', RUKNE_SHURA)
                      ->whereRaw(
                        'JSON_CONTAINS(advance_jadwals.client_id, ?)',
                        ['"' . $client_id . '"']
                      );
                    })
                    ->orWhere(function ($c) use ($client_id) {
                      $c->where('advance_jadwals.role_id', '!=', RUKNE_SHURA)
                      ->where(function ($y) use ($client_id) {
                          $y->where('advance_jadwals.client_id', $client_id)
                            ->orWhere('jadwal_tasks.client_id', $client_id);
                      });
                    });
                  });
                  /* ================= DEPARTMENT ================= */
                  $f2->where(function ($x) use ($dept_id) {
                    $x->where(function ($c) use ($dept_id) {
                      $c->where('advance_jadwals.role_id', RUKNE_SHURA)
                        ->whereRaw(
                          'JSON_CONTAINS(advance_jadwals.user_dept_id, ?)',
                          ['"' . $dept_id . '"']
                        );
                    })
                    ->orWhere(function ($c) use ($dept_id) {
                      $c->where('advance_jadwals.role_id', '!=',RUKNE_SHURA)
                        ->where(function ($y) use ($dept_id) {
                            $y->where('task_departments.department_id', $dept_id);
                        });
                    });
                  });
              });
            });
          });
      })
      ->where('advance_jadwals.date', $date)
      ->leftJoin('jadwal_tasks', 'advance_jadwals.task_id', '=', 'jadwal_tasks.id')
      ->leftJoin('task_departments', 'task_departments.jadwal_task_id', '=', 'jadwal_tasks.id')
      ->leftJoin('task_questions', 'jadwal_tasks.id', '=', 'task_questions.jadwal_task_id')
      ->leftJoin('jadwal_questions', 'task_questions.question_id', '=', 'jadwal_questions.id')
      ->leftJoin('madani_mashwaras', 'advance_jadwals.madni_mashwara_id', '=', 'madani_mashwaras.id')
      ->leftJoin('event_attendance', 'madani_mashwaras.id', '=', 'event_attendance.madani_mashwara_id')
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
        'jadwal_tasks.pms_country_id',
        'jadwal_tasks.client_id',
        'jadwal_tasks.level',
        'jadwal_tasks.level_task',
        'jadwal_tasks.meeting_type',
        'task_departments.department_id',
        'jadwal_questions.question',
        'advance_jadwals.hierarchy_details',
        'madani_mashwaras.subject as mashwara_subject',
        'event_attendance.status as event_attendance_status',
        'event_attendance.reason',
        'advance_jadwals.task_selected_hd_id',
        'advance_jadwals.task_assigned_hd_id',
        'role_id'
      )
      ->get();
    $tasks = $rawTasks->groupBy('id')->map(function ($group) use ($lastOrgHierId) {
      $first = $group->first();
      $comparison_data = json_decode($first->comparison_data, true);
      $hierarchy_details = $first->hierarchy_details ?? null;
      //  Only include reply data if hierarchy_details matches user's lastOrgHierId
      $isSameHierarchy = ($hierarchy_details == $lastOrgHierId);
      return [
        'id' => $first->id,
        'work' => $first->work,
        'place' => $first->place,
        'start_time' => $first->start_time,
        'end_time' => $first->end_time,
        'more_info' => $first->more_info,
        'task_id' => $first->task_id,
        'pms_country_id' => $first->pms_country_id,
        'client_id'      => $first->client_id,
        'level'          => $first->level,
        'level_task'     => $first->level_task,
        'meeting_type'   => $first->meeting_type,
        'department_ids' => $group
        ->pluck('department_id')
        ->filter()
        ->unique()
        ->values()
        ->toArray(),
        'reply_option' => $first->reply_option,
        'reply_value' => $isSameHierarchy ?  $first->reply_value : null,
        'total' => $isSameHierarchy ?  $comparison_data['total'] ?? null : null,
        'get' => $isSameHierarchy ? $comparison_data['get'] ?? null : null,
        'question_answers' => $isSameHierarchy ? ($first->question_answers ? json_decode($first->question_answers, true) : []) : [],
        'questions' => $group->pluck('question')->filter()->unique()->values()->toArray(),
        'madni_mashwara_id' => $first->madni_mashwara_id,
        'mashwara_subject' => $first->mashwara_subject,
        'hierarchy_details' => $first->hierarchy_details,
        'event_attendance_status' => $first->event_attendance_status,
        'task_selected_hd_id'     => $first->task_selected_hd_id,
        'task_assigned_hd_id'     => $first->task_assigned_hd_id,
        'role_id' => $first->role_id,
        'reason' => $first->reason,
        'created_at' => $first->created_at, //for soting
      ];
    })->values()->toArray();
    // dd($tasks);
    $usedMashwaraIds = array_filter(array_column($tasks, 'madni_mashwara_id'));

    $missingMashwaras = DB::table('madani_mashwaras')
      ->leftJoin('event_attendance', function ($join) use ($user_id, $orgHierId) {
        $join->on('madani_mashwaras.id', '=', 'event_attendance.madani_mashwara_id')
          ->where('event_attendance.hierarchy_detail_id', $orgHierId);
      })
      ->whereNotIn('madani_mashwaras.id', $usedMashwaraIds)
      ->whereDate('madani_mashwaras.time_date', $date)
      ->where('madani_mashwaras.is_enable', 1)
      ->whereJsonContains('madani_mashwaras.hierarchy_detail_id', $orgHierId)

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
        'event_attendance.status as event_attendance_status',
        'event_attendance.reason',
        'madani_mashwaras.created_at',
      )
      ->get()
      ->map(function ($mashwara) use ($orgHierId) {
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
          'hierarchy_details' => (int) $orgHierId,
          'event_attendance_status' => $mashwara->event_attendance_status,
          'reason' => $mashwara->reason,
          'created_at' => $mashwara->created_at,
        ];
      })->toArray();
    $allTasks = array_merge($tasks, $missingMashwaras);
    usort($allTasks, function ($a, $b) {
      return strtotime($b['created_at']) <=> strtotime($a['created_at']);
    });
    // dd($tasks);
    return response()->json(['success' => true, 'tasks' => $allTasks, 'scheduleDelayPerms' => $scheduleDelayPerms, 'isJadwalSubmitted' => $isJadwalSubmitted, 'jadwalSubmittedDateCross' => $jadwalSubmittedDateCross]);
  }

  private function hasScheduleDelayPermission($scheduleDelay): bool
  {
    if ($scheduleDelay && $scheduleDelay->activated_at && is_null($scheduleDelay->deactivated_at)) {
      $scheduleMonth = \Carbon\Carbon::parse($scheduleDelay->activated_at)->format('Y-m');
      $currentMonthYear = now()->format('Y-m');
      return $scheduleMonth >= $currentMonthYear;
    }
    return false;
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
      $incomingHierarchyId = $data['hierarchy_detail_id'] ?? null;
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
      $task = AdvanceJadwal::where('advance_jadwals.id', $taskId);
      if (isset($data['task_selected_hd_id']) && $data['task_selected_hd_id'] !== '') {
        $task->where('advance_jadwals.task_selected_hd_id', $data['task_selected_hd_id']);
      } else {
        $task = $task->where('user_id', $userId)
          ->where('org_hier_level_id', $orgLevelId);
      }
      $task = $task->leftJoin('jadwal_tasks', 'advance_jadwals.task_id', '=', 'jadwal_tasks.id')
        ->select('advance_jadwals.*', 'jadwal_tasks.reply_option')
        ->first();
    // //  HIERARCHY LOCK SECURITY CHECK
    //   if ($task && $task->task_selected_hd_id !== null) {
    //     if ($incomingHierarchyId !== null && (int)$incomingHierarchyId !== (int)$task->task_selected_hd_id) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Hierarchy modification is not allowed for this task'
    //         ], 403);
    //     }
    //     // extra safety → force correct value
    //     $data['hierarchy_detail_id'] = $task->task_selected_hd_id;
    //   }
      if ($task) {
        $replyOption = $task->reply_option;
      } else {
        $replyOption = null;
      }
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
            ->where('country_id', $country_id)
            ->where('client_id', $client_id)
            ->where('user_dept_id', $user_dept_id)
            ->where('org_hier_level_id', $org_hier_level_id)
            ->where('hierarchy_details', $lastOrgHierId)
            ->where('role_id', $role_id)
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
      if ($task && $task->task_selected_hd_id !== null && $task->task_selected_hd_id !== '') {
        $existingForUser = AdvanceJadwal::where('task_id', $task->task_id)
          ->where('hierarchy_details', $lastOrgHierId)
          ->whereDate('date', $task->date)
          ->where('user_id', $userId)
          ->first();

        if (!$existingForUser) {
          //  Temporarily store reply_option
          // $replyOption = $task->reply_option;

          //  Clean copy (only AdvanceJadwal columns)
          $newTask = new AdvanceJadwal($task->only([
            'date',
            'work',
            'task_id',
            'madni_mashwara_id',
            'place',
            'start_time',
            'end_time',
            'more_info',
            'reply_value',
            'comparison_data',
            'question_answers',
            'is_practical',
            'is_change',
            'history',
            'deleted_at'
          ]));

          // Replace with current user’s data
          $newTask->user_id           = $userId;
          $newTask->role_id           = $role_id;
          $newTask->country_id        = $country_id;
          $newTask->client_id         = $client_id;
          $newTask->user_dept_id      = $user_dept_id;
          $newTask->org_hier_level_id = $org_hier_level_id;
          $newTask->hierarchy_details = $lastOrgHierId;
          $newTask->is_practical      = 0;
          $newTask->task_selected_hd_id = null;
          $newTask->task_assigned_hd_id = $task->task_selected_hd_id;
          $newTask->task_dept_id = null;
          $newTask->save();

          // 🔹 Keep reply_option in memory
          $task = $newTask;
          // $task->reply_option = $replyOption;
        }
      }
      if (!$task)
        continue;

      // Alternate Work Case
      if (isset($data['alternate_work']) && (($data['reply_value'] ?? null) === '0'
        || ($task->reply_option == 3 && ($data['get'] ?? null) == 0))) {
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
            'place' => $task->place,
            'updated_at' => now()->toDateTimeString()
          ]) : $task->history,
          'reply_value'      => null,
          'comparison_data'  => null,
          'question_answers' => null,
          'is_practical'     => 0,
        ]);

        if ($isChanged && $task->task_id) {
          $taskCount = TaskUpdateCount::firstOrCreate(
            [
              'task_id'           => $task->task_id,
              'month'             => $selectedMonth,
              'user_id'           => $userId,
              'role_id'           => $role_id,
              'country_id'        => $country_id,
              'client_id'         => $client_id,
              'user_dept_id'      => $user_dept_id,
              'org_hier_level_id' => $org_hier_level_id,
              'hierarchy_details' => $lastOrgHierId,
            ],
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
        if ($replyOption == 3) {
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
        // dd($task->reply_option);
        // Question Handling
        $showQ = ($replyOption == 1 && $data['reply_value'] === '1')
          || ($replyOption == 2 && ($data['reply_value'] ?? 0) > 0)
          || ($replyOption == 3 && ($data['total'] ?? 0) > 0);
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
    $client_id = session('user_role_levels')['client_id'] ?? null;
    $dept_id = session('user_role_levels')['user_dept_id'] ?? null;
    $country_id = session('user_role_levels')['country_id'];
    $role_id = session('user_role_levels')['role_id'];
    $user_type = session('user_role_levels')['user_type'];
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
        ->where('role_id', $role_id)
        ->where('country_id', $country_id)
        ->where('client_id', $client_id)
        ->where('user_dept_id', $dept_id)
        ->where('org_hier_level_id', $org_hier_level_id)
        ->first();

      if ($alreadySubmitted) {
        if ($scheduleDelay && $scheduleDelay->activated_at && is_null($scheduleDelay->deactivated_at)) {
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
      $latestSubmission = JadwalSubmissionNumber::where([
        'role_selection' => $user_type,
        'pms_country_id' => $country_id,
        'client_id' => $client_id,
        'department_id' => $dept_id,
        'level' => $org_hier_level_id,
        'jadwal_type' => 2, // practical
        'is_latest' => 1,
      ])->first();
      if ($latestSubmission) {
        // get all point settings ordered by number_obtain descending (max first)
        $points = $latestSubmission->pointSettings()->orderByDesc('number_obtain')->get();
        if ($points->isEmpty()) {
          $numbersToAssign = 0;
        } else {
          $currentDate = \Carbon\Carbon::now();
          $currentDay = $currentDate->day;
          $currentMonth = $currentDate->month;
          $currentYear = $currentDate->year;
          $submittedMonth = (int) $month_number; // from request
          $submittedYear = (int) $year;
          if ($submittedYear === $currentYear && $submittedMonth === $currentMonth) {
            // Current month → assign max number
            $numbersToAssign = (int) $points->first()->number_obtain;
          } else {
            // Next or previous month → match day_from / day_to dynamically
            $pointSetting = $points->firstWhere(function ($point) use ($currentDay) {
              return $currentDay >= $point->day_from && $currentDay <= $point->day_to;
            });
            if ($pointSetting) {
              $numbersToAssign = (int) $pointSetting->number_obtain;
            } else {
              // Beyond all ranges → assign minimum number
              $numbersToAssign = (int) $points->last()->number_obtain;
            }
          }
        }
      } else {
        // No JadwalSubmissionNumber found → assign default
        $numbersToAssign = 0;
      }
      DB::table('jadwal_submission_details')->insert([
        'jadwal_type' => 2,
        'month' => $month_number,
        'year' => $year,
        'ym_index' => $year . str_pad($month_number, 2, '0', STR_PAD_LEFT),
        'numbers' => $numbersToAssign,
        'submission_date' => now()->toDateString(),
        'role_id' => $role_id,
        'country_id' => $country_id,
        'client_id' => $client_id,
        'user_dept_id' => $dept_id,
        'org_hier_level_id' => $org_hier_level_id,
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

  public function storeSingleTask(Request $request)
  {
    // dd($request->all());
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
        'place' => 'nullable|string|required_without:hd_id',
        'task_id' => 'nullable|integer',
        'more_info' => 'nullable|string|max:1000',
        'date' => 'required|date',
        'start_time' => 'nullable',
        'end_time' => 'nullable',
        'reply_value' => 'nullable|string',
        'comparison_data' => 'nullable|string',
        'question_answers' => 'nullable|string',
        'is_practical' => 'nullable|integer',
        'hd_id' => 'nullable|integer',
        'task_dept_id' => 'nullable|string',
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
        'task_selected_hd_id' => $validated['hd_id'] ?? null,
        'task_dept_id' => $validated['task_dept_id'] ?? null,
      ];

      // $existingEntry = AdvanceJadwal::where('user_id', $user_id)
      //   ->where('date', $validated['date'])
      //   ->where('work', $validated['work'])
      //   ->where('place', $validated['place'])
      //   ->first();
      $existingEntryQuery = AdvanceJadwal::where('user_id', $user_id)
      ->where('date', $validated['date'])
      ->where('work', $validated['work']);

      if (!empty($validated['place'])) {
          $existingEntryQuery->where('place', $validated['place']);
      } else {
          $existingEntryQuery->whereNull('place');
      }

      if (!empty($validated['hd_id'])) {
          $existingEntryQuery->where('task_selected_hd_id', $validated['hd_id']);
      } else {
          $existingEntryQuery->whereNull('task_selected_hd_id');
      }

      $existingEntry = $existingEntryQuery->first();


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

  public function bulk_create_advance_jadwal(Request $request)
  {
    $userRoleLevels = session('user_role_levels');
    $role_id = $userRoleLevels['role_id'] ?? '';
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
    $work_time = $request->input('work_time');
    $result = $this->checkJadwalPermission($country_id, $client_id, $user_dept_id, $user_type, $org_hier_level_id, $hierarchyDetails, $ad_month, $ad_year);
    if (!empty($result)) {
      if ($result->jadwal_permission == 2) {
        return view('advance-jadwal.create', [
          'workTypes' => [],
          'dates' => [],
          'savedEntries' => [],
          'usedWorkTypes' => [],
        ])->with('error', 'You don’t have permission to fill this!');
      }
    }
    // 🔹 Month + Dates + Saved Entries
    $user_id = Auth::id();
    $monthOptions = Helper::getMonthOptions($user_id);
    $selectedOption = collect($monthOptions)->firstWhere('value', $selectedMonth);
    $month = $selectedOption ? $selectedOption['value'] : $selectedMonth;
    $dates = Helper::getDatesInMonth($month);
    $savedEntries = $this->getSavedEntries($user_id, $role_id, $org_hier_level_id, $month, $hierarchyDetails, $user_dept_id);

    // Extract used work types
    $usedWorkTypes = $this->extractUsedWorkTypes($savedEntries);
    $madaniMashwaraEntries = $this->getMadaniMashwaraEntries($user_id, $org_hier_level_id, $month, $hierarchyDetails, $user_type);
    $selectedHierarchyEntries = $this->getSelectedHierarchyEntries($user_id, $role_id, $country_id, $client_id, $org_hier_level_id, $user_dept_id, $hierarchyDetails, $month);
    return view(
      'bulk-advance-jadwal.create',
      compact(
        'dates',
        'savedEntries',
        'usedWorkTypes',
        'madaniMashwaraEntries',
        'selectedHierarchyEntries'
      )
    );
  }

  public function bulk_storeAdvanceJadwal(Request $request)
  {
    $userRoleLevels = session('user_role_levels');
    $country_id = $userRoleLevels['country_id'] ?? null;
    $client_id = $userRoleLevels['client_id'] ?? null;
    $user_dept_id = $userRoleLevels['user_dept_id'] ?? null;
    $user_type = $userRoleLevels['user_type'] ?? null;
    $org_hier_level_id = $userRoleLevels['org_hier_level_id'] ?? null;
    $hierarchy_details = $userRoleLevels['hierarchy_details'] ?? [];
    $hierarchyDetails = is_array($hierarchy_details) ? array_column($hierarchy_details, 'org_hier_id') : [];
    $role_id = $userRoleLevels['role_id'] ?? null;

    $selectedMonth = $request->input('selected_month', now()->format('Y-m'));
    $ad_month = substr($selectedMonth, 5, 2);
    $ad_year = substr($selectedMonth, 0, 4);

    // Permission check (same as existing)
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

    if ($user_type) $query->where('role_selection', $user_type);
    if ($org_hier_level_id) $query->where('level', $org_hier_level_id);

    if (!empty($hierarchyDetails)) {
      $query->where(function ($q) use ($hierarchyDetails) {
        foreach ($hierarchyDetails as $hier) {
          $q->orWhereJsonContains('hierarchy_levels', $hier);
        }
      });
    }

    $result = $query->first();

    if (!empty($result) && $result->jadwal_permission == 2) {
      return redirect()->back()->with('error', 'You don’t have permission to fill this!');
    }

    $lastOrgHierId = optional(end($hierarchy_details))['org_hier_id'] ?? null;
    $user_id = Auth::id();

    // **Get submitted arrays**
    $works = $request->input('work', []);         // ["work name1", "work name2"]
    $taskIds = $request->input('task_id', []);    // ["4", "5"]
    $dates = $request->input('dates', []);       // ["2025-11-01", "2025-11-02", ...]
    $place = $request->input('place');
    $startTime = $request->input('start_time');
    $endTime = $request->input('end_time');
    $moreInfo = $request->input('more_info');

    foreach ($dates as $date) {
      foreach ($works as $index => $work) {
        $taskId = $taskIds[$index] ?? null;

        $query = AdvanceJadwal::where('user_id', $user_id)
          ->where('date', $date)
          ->where('work', $work);

        // Check role id and apply country filter
        if (in_array($role_id, [44, 45, 111])) {
          $query->whereJsonContains('country_id', $country_id);
        }

        $existingEntry = $query->first();

        if (!$existingEntry) {

          AdvanceJadwal::create([
            'user_id' => $user_id,
            'role_id' => $role_id,
            'country_id' => $country_id,
            'client_id' => $client_id,
            'user_dept_id' => $user_dept_id,
            'org_hier_level_id' => $org_hier_level_id,
            'hierarchy_details' => $lastOrgHierId,
            'date' => $date,
            'work' => $work,
            'task_id' => $taskId,
            'place' => $place,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'more_info' => $moreInfo,
            'is_practical' => 0,
            'is_change' => 0,
          ]);
        }
      }
    }


    return redirect()->back()->with('success', 'All entries saved successfully!');
  }
  public function getWorkTypesAjax(Request $request)
  {
    $work_time = $request->input('work_time');
    $userRoleLevels = session('user_role_levels');

    $role_id = $userRoleLevels['role_id'] ?? '';
    $country_id = $userRoleLevels['country_id'] ?? null;
    $client_id = $userRoleLevels['client_id'] ?? null;
    $user_dept_id = $userRoleLevels['user_dept_id'] ?? null;
    $user_type = $userRoleLevels['user_type'] ?? null;
    $org_hier_level_id = $userRoleLevels['org_hier_level_id'] ?? null;
    $hierarchy_details = $userRoleLevels['hierarchy_details'] ?? [];
    $hierarchyDetails = is_array($hierarchy_details) ? array_column($hierarchy_details, 'org_hier_id') : [];

    $workTypes = [];
    $work_time = $work_time === 'all' ? null : $work_time;
    // if (!empty($work_time)) {
    if (in_array($role_id, [44, 45, 111])) {
        $workTypes = $this->getWorkTypesShura($country_id, $client_id, $hierarchyDetails, $user_dept_id, now()->format('m'), $work_time);
    } else {
        $workTypes = $this->getWorkTypes($country_id, $client_id, $org_hier_level_id, $user_type, $hierarchyDetails, $user_dept_id, $work_time);
    }
    // }

      return response()->json($workTypes);
  }
  public function createJdSubmissionsNo()
  {
    $params = [
      'activate' => 1,
      'order_by' => 'id',
      'order_type' => 'asc',
    ];
    $years = Helper::getYears();
    $months = Helper::getMonths();
    $response = $this->kpisApiService->getCountries($params);
    $countries = $response['status'] === 'success' ? $response['data'] : [];
    return view('admin.jd-submission-number.create', compact('countries', 'years', 'months'));
  }
  public function storeJdSubmissionNumber(Request $request)
  {
    $request->validate([
      'year' => 'required|integer',
      'month' => 'required|integer',
      'role_selection' => 'required|string',
      'pms_country_id' => 'nullable|integer',
      'client_id' => 'nullable|integer',
      'department_id' => 'nullable|integer',
      'level' => 'nullable|integer',
      'jadwal_type' => 'nullable|integer',
      'point_settings' => 'required|array|min:1',
      'point_settings.*.day_to' => 'required|integer',
      'point_settings.*.day_from' => 'required|integer',
      'point_settings.*.number_obtain' => 'required|integer',
      'point_settings.*.status' => 'required|integer',
    ]);
    $baseData = [
      'year'           => $request->year,
      'month'          => $request->month,
      'role_selection' => $request->role_selection,
      'pms_country_id' => $request->pms_country_id,
      'client_id'      => $request->client_id,
      'department_id'  => $request->department_id,
      'level'          => $request->level,
      'jadwal_type'    => $request->jadwal_type,
    ];
    $matchData = $baseData;
    unset($matchData['year'], $matchData['month']); 
    $user_id = Auth::id();
    DB::beginTransaction();
    try {
      //  Mark previous records as not latest
      JadwalSubmissionNumber::where($matchData)->update(['is_latest' => 0]);
      //  Create the new latest record
      $submission = JadwalSubmissionNumber::create($baseData + ['is_latest' => 1, 'created_by' => $user_id]);
      // Save point settings
      foreach ($request->point_settings as $point) {
        $submission->pointSettings()->create([
          'day_to' => $point['day_to'],
          'day_from' => $point['day_from'],
          'number_obtain' => $point['number_obtain'],
          'status' => $point['status'],
        ]);
      }
      DB::commit();
      return redirect()->back()->with('success', 'Jadwal Submission Number saved successfully.');
    } catch (\Exception $e) {
      DB::rollBack();
      return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
  }
  public function listJdSubmissionsNo(Request $request)
  {
    if ($request->ajax()) {
        $query = JadwalSubmissionNumber::with('createdByUser')
            ->select('id','year','month','role_selection','pms_country_id','client_id',
                    'department_id','level','jadwal_type','is_latest','created_by','created_at')
            ->orderBy('is_latest','desc')
            ->orderBy('created_at','desc');
        if (Auth::id() != 1) {
            $query->where('created_by', Auth::id());
        }
        //  PRE-LOAD LOOKUP DATA (ONLY ONCE)
        $countries = collect(
            $this->kpisApiService->getCountries(['activate' => 1])['data'] ?? []
        );
        $clientsByCountry = [];
        $departmentsByClient = [];
        $levelsByClient = [];
        return DataTables::of($query)
            ->addColumn('country_name', function ($row) use ($countries) {
                return optional(
                    $countries->firstWhere('id', $row->pms_country_id)
                )['name'] ?? $row->pms_country_id;
            })
            ->addColumn('client_name', function ($row) use (&$clientsByCountry) {
                if (! isset($clientsByCountry[$row->pms_country_id])) {
                    $clientsByCountry[$row->pms_country_id] =
                        collect($this->kpisApiService->getOneCountry($row->pms_country_id)['data']['clients'] ?? []);
                }
                $client = $clientsByCountry[$row->pms_country_id]
                    ->firstWhere('id', $row->client_id);
                return $client['client_name'] ?? $row->client_id;
            })
            ->addColumn('department_name', function ($row) use (&$departmentsByClient) {
                if (! isset($departmentsByClient[$row->client_id])) {
                    $departmentsByClient[$row->client_id] =
                        $this->kpisApiService->getClientDepartments($row->client_id)['data']['data']['clientDepartments'] ?? [];
                }
                foreach ($departmentsByClient[$row->client_id] as $dept) {
                    if ($dept['department']['id'] == $row->department_id) {
                        return $dept['department']['dept_name'];
                    }
                }
                return $row->department_id;
            })
            ->addColumn('level_name', function ($row) use (&$levelsByClient) {
                if (! isset($levelsByClient[$row->client_id])) {
                    $levelsByClient[$row->client_id] =
                        collect($this->kpisApiService->getOrgHierarchyLevelChild([
                                'client_id' => $row->client_id,
                                'order_by' => 'order',
                                'order_type' => 'asc',
                                'activate' => 1
                            ])['data'] ?? []
                        );
                }
                $level = $levelsByClient[$row->client_id]->firstWhere('id', $row->level);
                return $level['hl_name'] ?? $row->level;
            })
            ->addColumn('jadwal_type_name', fn($row) => match ($row->jadwal_type) {
                1 => 'Advance Schedule',
                2 => 'Practical Schedule',
                default => 'Unknown',
            })
            ->addColumn('year_month', fn($row) =>
                $row->year.'-'.str_pad($row->month,2,'0',STR_PAD_LEFT)
            )
            ->addColumn('status', fn($row) =>
                $row->is_latest
                    ? '<span class="badge bg-success">Latest</span>'
                    : '<span class="badge bg-secondary">Old</span>'
            )
            ->addColumn('created_by', fn($row) =>
                $row->createdByUser->account_title ?? 'Unknown'
            )
            ->addColumn('action', fn($row) =>
                '<button type="button" class="btn btn-light-primary icon-btn b-r-4 view-btn"
                    data-id="'.$row->id.'"
                    data-bs-toggle="modal"
                    data-bs-target="#submissionDetailModal">
                    <i class="ti ti-eye text-primary"></i>
                </button>'
            )
            ->rawColumns(['status','action'])
            ->editColumn('created_at', fn($row) =>
                $row->created_at->format('Y-m-d H:i')
            )
            ->make(true);
    }
    return view('admin.jd-submission-number.list');
  }
  public function submissionPointSettings(Request $request)
  {
    $submissionId = $request->query('id');
    if (!$submissionId) {
        return response()->json([
            'success' => false,
            'message' => 'Submission ID is required.'
        ]);
    }
    $submission = JadwalSubmissionNumber::with('pointSettings')->find($submissionId);
    if (!$submission) {
        return response()->json([
            'success' => false,
            'message' => 'Submission not found.'
        ]);
    }
    return response()->json([
        'success' => true,
        'point_settings' => $submission->pointSettings ?? []
    ]);
  }
}
