<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{jadwalQuestion, JadwalTask};
use App\Services\KpisApiService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\JadwalTask\JadwalTasksRequest;
use Yajra\DataTables\DataTables;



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

        return redirect()->back()->with('success', 'Question created successfully!');
    }

    public function listQuestion(Request $request)
    {
        if ($request->ajax()) {
            $query = jadwalQuestion::whereNotIn('id', [0]);
            return DataTables::of($query)
                ->addColumn('status', function ($question) {
                    $checked = $question->is_enable ? 'checked' : '';
                    return '<label class="switch">
                            <input type="checkbox" class="toggle-status" data-id="' . $question->id . '" ' . $checked . '>
                            <span class="slider round"></span>
                        </label>';
                })
                ->rawColumns(['status'])
                ->make(true);
        }
        // Return the view for non-AJAX requests
        return view('jadwal-task.form.list-question');
    }

    public function questionToggleStatus(Request $request, $id)
    {
        $question = jadwalQuestion::findOrFail($id);
        $question->is_enable = $request->is_enable;
        $question->save();
        return response()->json(['success' => true]);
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
        $jadwal_question_list = jadwalQuestion::all();
        // dd($jadwal_question_list);
        return view('jadwal-task.form.create', compact('jadwal_question_list', 'countries'));
    }

    public function store(JadwalTasksRequest $request)
    {
        dd($request->all());
        $user_id = Auth::user()->id;
        $validated = $request->validated();
        // Transform point_settings to desired JSON format
        $pointSettings = [
            'start' => array_column($validated['point_settings'], 'start'),
            'end' => array_column($validated['point_settings'], 'end'),
            'number' => array_column($validated['point_settings'], 'number_obtain'),
            'status' => array_column($validated['point_settings'], 'status'),
        ];

        JadwalTask::create([
            'heading' => $validated['heading'],
            'work_type' => $validated['work_type'],
            'level_task' => $validated['level_task'],
            'meeting_type' => $validated['meeting_type'] ?? null,
            'countries' => $validated['countries'] ?? null,
            'client' => $validated['client'] ?? null,
            'department' => $validated['department'] ?? null,
            'level' => $validated['level'] ?? null,
            'work_time' => $validated['work_time'],
            'reply_option' => $validated['reply_option'],
            'target' => $validated['target'] ?? null,
            'travel_expenses' => $validated['travel_expenses'],
            'numbering_formula' => $validated['numbering_formula'],
            'duration' => $validated['duration'],
            'point_settings' => json_encode($pointSettings),
            'selected_question' => json_encode($validated['selected_question'] ?? []),
            'is_enable' => true,
            'created_by' => $user_id ?? null,
            'updated_by' => $user_id ?? null,
            'deleted_by' => $user_id ?? null,
        ]);

        return redirect()->back()->with('success', 'Jadwal created successfully!');
    }

    public function getCountryClients(Request $request)
    {
        try {
            $response = $this->kpisApiService->getOneCountry($request->countryId);
            return $response;

            if ($response['status'] === 'success') {
                $clients = isset($response['data']['clients'])
                    ? array_column($response['data']['clients'], 'client_name', 'id')
                    : [];
                return response()->json(['success' => true, 'data' => $clients]);
            }
            return response()->json(['success' => false, 'message' => $response['message'] ?? 'Failed to fetch clients']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function getClientDepartments(Request $request)
    {
        try {
            $response = $this->kpisApiService->getClientDepartments($request->clientId);
            return $response;
            Log::info('Controller received response for client departments', [
                'clientId' => $request->clientId,
                'response' => $response
            ]);
            if ($response['status'] === 'success') {
                $departments = [];
                foreach ($response['data'] as $item) {
                    if (isset($item['clientDepartment']['department'])) {
                        $department = $item['clientDepartment']['department'];
                        $departments[$department['id']] = $department['dept_name'];
                    }
                }
                return response()->json(['success' => true, 'data' => $departments]);
            }
            return response()->json(['success' => true, 'data' => []]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function getClientHierLevels(Request $request)
    {
        try {
            $clientId = $request->clientId;
            $params = [
                'client_id' => $clientId,
                'order_by' => 'order',
                'order_type' => 'asc',
                'activate' => 1
            ];
            $response = $this->kpisApiService->getOrgHierarchyLevelChild($params);

            if ($response['status'] !== 'success') {
                Log::error('Failed to fetch hierarchy levels', ['response' => $response]);
                return response()->json([
                    'success' => false,
                    'message' => $response['message'] ?? 'Failed to fetch hierarchy levels.',
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Data fetched successfully!',
                'data' => $response['data']
            ]);
        } catch (\Exception $e) {
            Log::error('Error in getClientHierLevels', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ]);
        }
    }
}
