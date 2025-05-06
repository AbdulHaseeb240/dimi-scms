<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TaskDepartment;
use App\Models\TaskPointSetting;
use App\Services\KpisApiService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\{jadwalQuestion, JadwalTask};
use App\Http\Requests\JadwalTask\JadwalTasksRequest;



class jadwalTaskController extends Controller
{
    protected $kpisApiService;

    public function __construct(KpisApiService $kpisApiService)
    {
        $this->kpisApiService = $kpisApiService;
    }
    public function createQuestion()
    {
        return view('jadwal-task.form.create-question');
    }

    public function storeQuestion(Request $request)
    {
        $user_id = Auth::user()->id;
        $validated = $request->validate([
            'question' => 'required',
        ]);

        jadwalQuestion::create([
            'question' => $validated['question'],
            'is_enable' => true,
            'created_by' => $user_id ?? null,
            'updated_by' => $user_id ?? null,
            'deleted_by' => $user_id ?? null,
        ]);
        return redirect()->route('jadwal.list-question')->with('success', 'Question added successfully!');
    }

    public function listQuestion(Request $request)
    {
        if ($request->ajax()) {
            $query = jadwalQuestion::select('id', 'question', 'is_enable as status');

            return DataTables::of($query)
                ->addColumn('status', function ($question) {
                    $checked = $question->status ? 'checked' : '';
                    $id = 'check_' . $question->id;
                    return '<div class="card-body main-switch main-switch-color">
                                <div class="switch-warning swich-size2 my-3">
                                    <input class="toggle" id="' . $id . '" ' . $checked . ' data-id="' . $question->id . '"
                                        type="checkbox">
                                    <label class="text-dark" for="' . $id . '"></label>
                                </div>
                            </div>';
                })
                ->rawColumns(['status'])
                ->make(true);
        }
        return view('jadwal-task.form.question-list');
    }

    public function questionUpdateStatus(Request $request, $id)
    {
        try {
            $status = $request->input('status');

            $question = jadwalQuestion::find($id);
            if (!$question) {
                Log::warning('Question not found', ['id' => $id]);
                return response()->json(['message' => 'Question not found'], 404);
            }

            $question->is_enable = $status;
            $question->save();

            Log::info('Question status updated', ['id' => $id, 'status' => $status]);
            return response()->json(['message' => 'Status updated successfully']);
        } catch (\Exception $e) {
            Log::error('Error updating question status', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['message' => 'Error updating status'], 500);
        }
    }

    public function create()
    {
        $params = [
            'activate' => 1,
            'order_by' => 'id',
            'order_type' => 'asc',
        ];
        $response = $this->kpisApiService->getCountries($params);
        $countries = $response['status'] === 'success' ? $response['data'] : [];
        $question_list = jadwalQuestion::all();
        return view('jadwal-task.form.create', compact('question_list', 'countries'));
    }

    public function store(JadwalTasksRequest $request)
    {
        dd($request->all());
        $user_id = Auth::user()->id;
        $validated = $request->validated();

        $task = JadwalTask::create([
            'heading' => $validated['heading'],
            'work_type' => $validated['work_type'],
            'level_task' => $validated['level_task'],
            'meeting_type' => $validated['meeting_type'] ?? null,
            'pms_country_id' => $validated['pms_country_id'] ?? null,
            'client_id' => $validated['client_id'] ?? null,
            'level' => $validated['level'] ?? null,
            'work_time' => $validated['work_time'],
            'reply_option' => $validated['reply_option'],
            'target' => $validated['target'] ?? null,
            'travel_expenses' => $validated['travel_expenses'],
            'numbering_formula' => $validated['numbering_formula'],
            'duration' => $validated['duration'],
            'is_enable' => true,
            'created_by' => $user_id ?? null,
            'updated_by' => $user_id ?? null,
            'deleted_by' => $user_id ?? null,
        ]);

        $departmentIds = $request->input('department_id');
        if ($request->meeting_type === '2') {
            $departmentIds = $request->input('department_id', []);
        }
        if ($departmentIds) {
            $departments = is_array($departmentIds) ? $departmentIds : [$departmentIds];
            foreach ($departments as $deptId) {
                TaskDepartment::create([
                    'jadwal_task_id' => $task->id,
                    'department_id' => $deptId,
                ]);
            }
        }

        if (!empty($validated['point_settings'])) {
            foreach ($validated['point_settings'] as $setting) {
                TaskPointSetting::create([
                    'jadwal_task_id' => $task->id,
                    'start' => $setting['start'],
                    'end' => $setting['end'],
                    'number_obtain' => $setting['number_obtain'],
                    'status' => $setting['status'],
                ]);
            }
        }

        if (!empty($validated['selected_question'])) {
            $task->questions()->sync($validated['selected_question']);
        }

        return redirect()->route('jadwal-form.index')->with('success', 'Task created successfully!');
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = JadwalTask::with('enrollerUser')->select('id', 'heading', 'work_type', 'work_time', 'created_by', 'is_enable as status', 'created_at');

            return DataTables::of($query)
                ->editColumn('work_type', function ($task) {
                    return config('constants.WORK_TYPE_OPTIONS.' . $task->work_type, '');
                })
                ->editColumn('work_time', function ($task) {
                    return config('constants.WORK_TIME_OPTIONS.' . $task->work_time, '');
                })
                ->editColumn('created_by', function ($task) {
                    return $task->enrollerUser->account_title ?? 'Unknown';
                })
                ->editColumn('created_at', function($row) {
                    return \Carbon\Carbon::parse($row->created_at)->format('d-m-Y h:i A');
                })
                ->addColumn('status', function ($task) {
                    $checked = $task->status ? 'checked' : '';
                    $id = 'check_' . $task->id;
                    return '<div class="card-body main-switch main-switch-color">
                            <div class="switch-warning swich-size2 my-3">
                                <input class="toggle" id="' . $id . '" ' . $checked . ' data-id="' . $task->id . '"
                                    type="checkbox">
                                <label class="text-dark" for="' . $id . '"></label>
                            </div>
                        </div>';
                })
                ->addColumn('action', function ($task) {
                    return '<button type="button" 
                    class="btn btn-light-primary icon-btn b-r-4 view-btn" 
                    data-id="' . $task->id . '" 
                    data-bs-toggle="modal" 
                    data-bs-target="#exampleModalFullscreenXxl">
                    <i class="ti ti-eye text-primary"></i>
                </button>
                <a href="' . route('jadwal-form.edit', $task->id) . '" 
                            class="btn btn-light-success icon-btn b-r-4 edit-btn" 
                            data-id="' . $task->id . '">
                            <i class="ti ti-pencil text-success"></i>
                        </a>';
                })


                ->rawColumns(['status', 'action'])
                ->make(true);
        }
        return view('jadwal-task.form.list');
    }

    public function taskUpdateStatus(Request $request, $id)
    {
        try {
            $status = $request->input('status');

            $task = jadwalTask::find($id);
            if (!$task) {
                Log::warning('Task not found', ['id' => $id]);
                return response()->json(['message' => 'Task not found'], 404);
            }

            $task->is_enable = $status;
            $task->save();

            Log::info('Task status updated', ['id' => $id, 'status' => $status]);
            return response()->json(['message' => 'Status updated successfully']);
        } catch (\Exception $e) {
            Log::error('Error updating task status', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['message' => 'Error updating status'], 500);
        }
    }
    public function show($id)
    {
        try {
            $task = JadwalTask::with('pointSettings')->findOrFail($id);

            $pointSettings = $task->pointSettings->map(function ($setting) {
                return [
                    'start' => $setting->start,
                    'end' => $setting->end,
                    'number' => $setting->number_obtain,
                    'status' => config('constants.POINT_SETTING_STATUS_OPTIONS.' . $setting->status, $setting->status),
                ];
            })->toArray();

            return response()->json([
                'success' => true,
                'data' => [
                    'heading' => $task->heading,
                    'work_type' => config('constants.WORK_TYPE_OPTIONS.' . $task->work_type, ''),
                    'level_task' => config('constants.LEVEL_OF_TASK_OPTIONS.' . $task->level_task, ''),
                    'meeting_type' => config('constants.MEETING_TYPE_OPTIONS.' . $task->meeting_type, ''),
                    'work_time' => config('constants.WORK_TIME_OPTIONS.' . $task->work_type, ''),
                    'reply_option' => config('constants.REPLY_OPTION_OPTIONS.' . $task->reply_option, ''),
                    'target' => $task->target,
                    'duration' => config('constants.DURATION_OPTIONS.' . $task->duration, ''),
                    'travel_expenses' => config('constants.TRAVEL_EXPENSES_OPTIONS.' . $task->travel_expenses, ''),
                    'numbering_formula' => config('constants.NUMBERING_FORMULA_OPTIONS.' . $task->numbering_formula, ''),
                    'point_settings' => $pointSettings,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Task not found or error occurred.'
            ], 404);
        }
    }

    public function edit($id)
    {
        $params = [
            'activate' => 1,
            'order_by' => 'id',
            'order_type' => 'asc',
        ];
        $response = $this->kpisApiService->getCountries($params);
        $countries = $response['status'] === 'success' ? $response['data'] : [];

        $task = JadwalTask::with('questions', 'departments', 'pointSettings')->findOrFail($id);
        $questions = JadwalQuestion::where('is_enable', true)->get();
        $questions = JadwalQuestion::where('is_enable', true)->get();
        return view('jadwal-task.form.edit', compact('task', 'questions', 'countries'));
    }
}
