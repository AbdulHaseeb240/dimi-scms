<?php

namespace App\Http\Controllers;

use App\Helpers\CommonHelper;
use App\Models\MadaniMashwara;
use App\Models\User;
use App\Services\KpisApiService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MadaniMashwaraController extends Controller
{
    protected $kpisApiService;

    public function __construct(KpisApiService $kpisApiService)
    {
        $this->kpisApiService = $kpisApiService;
        $this->middleware('permission:madani-mashwara-create', ['only' => ['create']]);
        $this->middleware('permission:madani-mashwara-store', ['only' => ['store']]);
    }

    public function create(Request $request)
    {
        $selections = config('constants.ROLE_SELECTIONS');

        try {
            $params = [
                'activate' => 1,
                'order_by' => 'id',
                'order_type' => 'asc',
            ];
            $getUserWiseHierarchyData = CommonHelper::getUserWiseHierarchyData($this->kpisApiService);

            $response = $this->kpisApiService->getCountries($params);
            $countries = $response['status'] === 'success' ? $response['data'] : [];
            return view('admin.madani-mashwara.create', array_merge([
                'countries' => $countries,
                'selections' => $selections,
            ], $getUserWiseHierarchyData));
        } catch (\Exception $e) {
            Log::error('Error in MadaniMashwara create method', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $countries = [];
            return view('admin.madani-mashwara.create', compact('countries', 'selections'))
                ->with('error', 'Failed to fetch data: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            Log::info('Store request data:', $request->all());

            $validated = $request->validate([
                'subject' => 'required|string|max:255',
                'work_details' => 'required|string|max:255',
                'location' => 'required|string|max:255',
                'time_date' => 'required|date',
                'role_selection' => 'required|string',
                'pms_country_id' => 'required|integer',
                'client_id' => 'required|integer',
                'department_id' => 'nullable|integer',
                'level' => 'required|integer',
                'hierarchy_ids' => 'required|array',
                'hierarchy_levels' => 'required|array'

            ]);

            DB::beginTransaction();
            $adminId = Auth::id();
            $hierarchyIds = array_filter($request->input('hierarchy_ids', []));
            $sortedHierarchyIds = $hierarchyIds;
            sort($sortedHierarchyIds);
            $encodedHierarchyIds = json_encode($sortedHierarchyIds);

            $hierarchy_levels = array_filter($request->input('hierarchy_levels', []));

            $jadwalAssign = MadaniMashwara::create([
                'subject' => $request->subject,
                'work_details' => $request->work_details,
                'location' => $request->location,
                'time_date' => $request->time_date,
                'role_selection' => $request->role_selection,
                'pms_country_id' => $request->pms_country_id,
                'client_id' => $request->client_id,
                'department_id' => $request->input('department_id', null),
                'level' => $request->level,
                'hierarchy_levels' => json_encode($hierarchy_levels),
                'hierarchy_detail_id' => $encodedHierarchyIds,
                'admin_id' => $adminId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'Madani Mashwara created successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
