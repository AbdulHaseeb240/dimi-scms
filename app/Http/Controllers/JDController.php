<?php

namespace App\Http\Controllers;


use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\JadwalWork;
use App\Models\{User, JadwalTask, Jadwal, JadwalAssign, JadwalAssignHierarchyDetail};
use App\Services\KpisApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;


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
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Jadwal::select('id', 'jadwal_title', 'created_at', 'user_id')
                ->with('user')
                ->whereHas('works', function ($query) {
                    $query->where('is_enable', 1);
                })->orderBy('created_at', 'desc');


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

        $tasks = $query->limit(10)->get();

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
        $selections = ['Nigran', 'Shuba Zimadar'];
        $years = Helper::getYears();
        $months = Helper::getMonths();
        $users = User::all();
        try {
            $params = [
                'activate' => 1,
                'order_by' => 'id',
                'order_type' => 'asc',
            ];
            $response = $this->kpisApiService->getCountries($params);
            $countries = $response['status'] === 'success' ? $response['data'] : [];
            Log::info('Countries fetched', ['countries' => $countries]);

            return view('admin.jd.check_jd.view', compact('years', 'months', 'countries', 'selections', 'users'));
        } catch (\Exception $e) {
            Log::error('Error in FinanceController create method', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $countries = [];
            return view('admin.finance', compact('countries', 'selections'))
                ->with('error', 'Failed to fetch data: ' . $e->getMessage());
        }
    }
    // public function searchSelectedJd(Request $request)
    // {

    //     // 2. Check if master (jadwal_assigns) record exists
    //     $master = JadwalAssign::where([
    //         ['year', '=', $request->year],
    //         ['month', '=', $request->month],
    //         ['role_selection', '=', $request->role_selection],
    //         ['pms_country_id', '=', $request->pms_country_id],
    //         ['client_id', '=', $request->client_id],
    //         ['level', '=', $request->level],
    //     ])->first();

    //     if (!$master) {
    //         return response()->json(['message' => 'No master record found.'], 404);
    //     }

    //     if ($master && $master->jadwal_id) {
    //         $hierarchyLevels = array_filter($request->input('hierarchy_levels'), function ($item) {
    //             return !is_null($item) && $item !== '';
    //         });
    //         $cleanedJsonLevels = collect($hierarchyLevels)->sort()->values()->toJson();
    //         $results = DB::table('jadwal_assigns as ja')
    //             ->join('jadwals as j', 'j.id', '=', 'ja.jadwal_id')
    //             ->select('j.jadwal_title', 'ja.hierarchy_levels') // also select levels for debug
    //             ->where('ja.year', $request->year)
    //             ->where('ja.month', $request->month)
    //             ->where('ja.role_selection', $request->role_selection)
    //             ->where('ja.pms_country_id', $request->pms_country_id)
    //             ->where('ja.client_id', $request->client_id)
    //             ->where('ja.level', $request->level)
    //             ->whereRaw('JSON_LENGTH(ja.hierarchy_levels) = ?', [count($hierarchyLevels)])
    //             ->get()
    //             ->filter(function ($item) use ($cleanedJsonLevels) {
    //                 $dbLevels = collect(json_decode($item->hierarchy_levels))->sort()->values()->toJson();
    //                 return $dbLevels === $cleanedJsonLevels;
    //             });
    //     }

    //     if ($results->isEmpty()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'No records found.'
    //         ]);
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'data' => $results,
    //     ]);
    // }

    public function searchSelectedJd(Request $request)
    {

        // 2. Check if master (jadwal_assigns) record exists
        $master = JadwalAssign::where([
            ['year', '=', $request->year],
            ['month', '=', $request->month],
            ['role_selection', '=', $request->role_selection],
            ['pms_country_id', '=', $request->pms_country_id],
            ['client_id', '=', $request->client_id],
            ['level', '=', $request->level],
        ])->first();

        if (!$master) {
            return response()->json(['message' => 'No master record found.'], 404);
        }

        if ($master && $master->jadwal_id) {
            $hierarchyLevels = array_filter($request->input('hierarchy_levels'), function ($item) {
                return !is_null($item) && $item !== '';
            });
            $cleanedJsonLevels = collect($hierarchyLevels)->sort()->values()->toJson();
            $results = DB::table('jadwal_assigns as ja')
                ->join('jadwals as j', 'j.id', '=', 'ja.jadwal_id')
                ->select('j.jadwal_title', 'ja.hierarchy_levels')
                ->where('ja.year', $request->year)
                ->where('ja.month', $request->month)
                ->where('ja.role_selection', $request->role_selection)
                ->where('ja.pms_country_id', $request->pms_country_id)
                ->where('ja.client_id', $request->client_id)
                ->where('ja.level', $request->level)
                ->get()
                ->filter(function ($item) use ($hierarchyLevels) {
                    $dbLevels = collect(json_decode($item->hierarchy_levels));
                    foreach ($hierarchyLevels as $level) {
                        if (!$dbLevels->contains($level)) {
                            return false;
                        }
                    }
                    return true;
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
}
