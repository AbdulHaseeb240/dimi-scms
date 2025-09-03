<?php

namespace App\Http\Controllers;

use App\Helpers\CommonHelper;
use App\Models\Jadwal;
use App\Models\MadaniMashwara;
use App\Models\User;
use App\Services\KpisApiService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class MadaniMashwaraController extends Controller
{
    protected $kpisApiService;

    public function __construct(KpisApiService $kpisApiService)
    {
        $this->kpisApiService = $kpisApiService;
        // $this->middleware('permission:madani-mashwara-list', ['only' => ['index']]);
        $this->middleware('permission:madani-mashwara-create', ['only' => ['create']]);
        $this->middleware('permission:madani-mashwara-store', ['only' => ['store']]);
        $this->middleware('permission:update-status-madani-mashwara', ['only' => ['update']]);
        $this->middleware('permission:madani-mashwara-edit', ['only' => ['edit', 'store']]);
        $this->middleware('permission:madani-mashwara-update', ['only' => [ 'update']]);
    }

    public function index(Request $request)
    {
        if ($request->ajax() || $request->wantsJson()) {
            $query = MadaniMashwara::select('id', 'subject', 'location', 'is_enable', 'time_date', 'admin_id')
                ->with('user')
                ->orderBy('created_at', 'desc');

            return DataTables::of($query)
                ->addColumn('user_name', function ($madanimashwara) {
                    return $madanimashwara->user
                        ? ($madanimashwara->user->username ?? 'Unknown')
                        : 'Unknown';
                })
                ->addColumn('time_date', function ($madanimashwara) {
                    return $madanimashwara->time_date
                        ? $madanimashwara->time_date->format('d-m-Y H:i:s')
                        : 'N/A';
                })
                ->addColumn('is_enable', function ($madanimashwara) {
                    if ($madanimashwara->time_date && $madanimashwara->time_date->isPast()) {
                        return '';
                    }
                    $checked = $madanimashwara->is_enable ? 'checked' : '';
                    $id = 'check_' . $madanimashwara->id;
                    return '<div class="card-body main-switch main-switch-color switch-unchecked switch_border">
                  <div class="switch-primary switch-unchecked-primary switch-border-primary swich-size2">
                 <input class="toggle" id="' . $id . '" ' . $checked . ' data-id="' . $madanimashwara->id . '" type="checkbox">
                  <label class="text-dark" for="' . $id . '"></label>
                 </div>
                 </div>';
                })
                ->addColumn('action', function ($madanimashwara) {
                    return '
                    <a href="' . route('madani-mashwara.show', $madanimashwara->id) . '" class="btn btn-light-info icon-btn b-r-4 mr-1" >
                        <i class="ti ti-eye text-info"></i>
                    </a>
                    <a href="' . route('madani-mashwara.edit', $madanimashwara->id) . '" class="btn btn-light-success icon-btn b-r-4">
                        <i class="ti ti-edit text-success"></i>
                    </a>';
                })
                ->rawColumns(['is_enable', 'action'])
                ->make(true);
        }

        return view('admin.madani-mashwara.list');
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

            $validated = $request->validate(
                [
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
                ]                
            );

            DB::beginTransaction();
            $adminId = Auth::id();
            $hierarchyIds = array_filter($request->input('hierarchy_ids', []));
            $sortedHierarchyIds = $hierarchyIds;
            sort($sortedHierarchyIds);
            $encodedHierarchyIds = json_encode($sortedHierarchyIds);

            $hierarchy_levels = array_filter($request->input('hierarchy_levels', []));

            $madanimashwara = MadaniMashwara::create([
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

    public function update_status(Request $request)
    {
        $id = $request->input('id');
        $status = $request->input('status');

        $madanimashwara = MadaniMashwara::find($id);
        if ($madanimashwara) {
            $madanimashwara->is_enable = $status;
            $madanimashwara->save();

            return response()->json(['message' => 'Status updated successfully']);
        }

        return response()->json(['message' => 'Madani Mashwara not found'], 404);
    }


    public function edit($id)
    {
        $madanimashwara = MadaniMashwara::findOrFail($id);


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
            return view('admin.madani-mashwara.edit', array_merge([
                'countries' => $countries,
                'selections' => $selections,
                'madanimashwara' => $madanimashwara
            ], $getUserWiseHierarchyData));
        } catch (\Exception $e) {
            Log::error('Error in MadaniMashwara create method', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $countries = [];
            return view('admin.madani-mashwara.edit', compact('countries', 'selections', 'madanimashwara'))
                ->with('error', 'Failed to fetch data: ' . $e->getMessage());
        }
    }


    // public function update(Request $request, $id)
    // {
    //     try {
    //         $madanimashwara = MadaniMashwara::findOrFail($id);

    //         $validated = $request->validate(
    //             [
    //                 'subject' => 'required|string|max:255',
    //                 'work_details' => 'required|string|max:255',
    //                 'location' => 'required|string|max:255',
    //                 'time_date' => 'required|date',
    //                 'role_selection' => 'required|string',
    //                 'pms_country_id' => 'required|integer',
    //                 'client_id' => 'required|integer',
    //                 'department_id' => 'nullable|integer',
    //                 'level' => 'required|integer',
    //                 'hierarchy_ids' => 'required|array',
    //                 'hierarchy_levels' => 'required|array'
    //             ]
    //         );

    //         $exists = MadaniMashwara::where('subject', $request->subject)
    //             ->where('location', $request->location)
    //             ->where('work_details', $request->work_details)
    //             ->where('time_date', $request->time_date)
    //             ->where('id', '!=', $id) 
    //             ->exists();

    //         if ($exists) {
    //             return redirect()->back()->with('error', 'Record already exists');
    //         }

    //         DB::beginTransaction();

    //         $adminId = Auth::id();
    //         $hierarchyIds = array_filter($request->input('hierarchy_ids', []));
    //         $sortedHierarchyIds = $hierarchyIds;
    //         sort($sortedHierarchyIds);
    //         $encodedHierarchyIds = json_encode($sortedHierarchyIds);

    //         $hierarchy_levels = array_filter($request->input('hierarchy_levels', []));

    //         $madanimashwara->update([
    //             'subject' => $request->subject,
    //             'work_details' => $request->work_details,
    //             'location' => $request->location,
    //             'time_date' => $request->time_date,
    //             'role_selection' => $request->role_selection,
    //             'pms_country_id' => $request->pms_country_id,
    //             'client_id' => $request->client_id,
    //             'department_id' => $request->input('department_id', null),
    //             'level' => $request->level,
    //             'hierarchy_levels' => json_encode($hierarchy_levels),
    //             'hierarchy_detail_id' => $encodedHierarchyIds,
    //             'admin_id' => $adminId,
    //             'updated_at' => now(),
    //         ]);

    //         DB::commit();

    //         return redirect()->back()->with('success', 'Madani Mashwara updated successfully');
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
    //     }
    // }

    public function update(Request $request, $id)
    {
        try {
            $madanimashwara = MadaniMashwara::findOrFail($id);

            $validated = $request->validate(
                [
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
                ]
            );

            $exists = MadaniMashwara::where('subject', $request->subject)
                ->where('work_details', $request->work_details)
                ->where('location', $request->location)
                ->where('time_date', $request->time_date)
                ->where('role_selection', $request->role_selection)
                ->where('pms_country_id', $request->pms_country_id)
                ->where('client_id', $request->client_id)
                ->where(function ($query) use ($request) {
                    if ($request->department_id) {
                        $query->where('department_id', $request->department_id);
                    } else {
                        $query->whereNull('department_id');
                    }
                })
                ->where('level', $request->level)
                ->where('hierarchy_levels', json_encode(array_filter($request->hierarchy_levels)))
                ->where('hierarchy_detail_id', json_encode(array_values($request->hierarchy_ids)))
                // ->where('id', '!=', $id)
                ->exists();

            if ($exists) {
                return redirect()->back()->with('error', 'Record already exists with the same details');
            }

            DB::beginTransaction();

            $adminId = Auth::id();
            $hierarchyIds = array_filter($request->input('hierarchy_ids', []));
            $sortedHierarchyIds = $hierarchyIds;
            sort($sortedHierarchyIds);
            $encodedHierarchyIds = json_encode($sortedHierarchyIds);

            $hierarchy_levels = array_filter($request->input('hierarchy_levels', []));

            $madanimashwara->update([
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
                'updated_at' => now(),
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'Madani Mashwara updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
