<?php

namespace App\Http\Controllers;


use App\Models\User;
use App\Models\Jadwal;
use App\Helpers\Helper;
use App\Models\JadwalTask;
use App\Models\JadwalWork;
use App\Models\JadwalAssign;
use App\Models\JadwalOption;
use Illuminate\Http\Request;
use App\Services\KpisApiService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;


class JDController  extends Controller
{

    public function index()
    {
        $jadwalTask = JadwalTask::where('is_enable', 1)->get();
        return view('admin.jd-create.create', compact('jadwalTask'));
    }

    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'jadwal_title' => 'required|string|max:255',
            'jadwal' => 'required|array|min:1',
            'jadwal.*' => 'integer|exists:jadwal_tasks,id',
        ], [
            'jadwal_title.required' => 'The jadwal title field is required.',
            'jadwal.required' => 'The jadwal field is required.',
            'jadwal.min' => 'At least one jadwal work must be selected.',
            'jadwal.*.integer' => 'Invalid jadwal work selected.',
            'jadwal.*.exists' => 'Selected jadwal work does not exist.',
        ]);

        $jadwalOptions = JadwalTask::whereIn('id', $validatedData['jadwal'])->where('is_enable', 1)->get();

        $maxNumbers = $jadwalOptions->map(function ($task) {
            $maxNumber = DB::table('task_point_settings')
                ->where('jadwal_task_id', $task->id)
                ->max('number_obtain');
            return (int)$maxNumber ?? 0;
        });

        $overallMax = $maxNumbers->sum();

        $jadwal = Jadwal::create([
            'jadwal_title' => $validatedData['jadwal_title'],
            'total_number' => $overallMax,
            'user_id' => Auth::id(),
        ]);

        $jadwal->works()->sync($validatedData['jadwal']);

        if ($request->input('action') === 'update') {
            return redirect()->route('jadwal.index')->with('success', 'Jadwal saved successfully');
        }

        return redirect()->back()->with('success', 'Jadwal saved successfully');
    }

    public function create(Request $request)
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

        return view('admin.jd-list.list');
    }

    public function view($id)
    {
        $jadwal = Jadwal::with(['works' => function ($query) {
            $query->where('is_enable', 1)->with('pointSettings');
        }])->find($id);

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
        $jadwalTask = JadwalTask::where('is_enable', 1)->get();

        return view('admin.jd-list.edit', compact('jadwal', 'jadwalTask'));
    }

    public function save(Request $request)
    {
        $request->validate([
            'jadwal_title' => 'required|string|max:255',
            'jadwal_task_id' => 'required|exists:jadwal_tasks,ids',
        ]);

        $jadwal = Jadwal::create([
            'jadwal_title' => $request->jadwal_title,
            'user_id' => Auth::id(),
            'created_at' => now(),
        ]);

        JadwalWork::create([
            'jadwal_id' => $jadwal->id,
            'jadwal_task_id' => $request->jadwal_task_id,
        ]);

        return redirect()->route('jadwal.index')->with('success', 'New Jadwal and Work added successfully');
    }
}
