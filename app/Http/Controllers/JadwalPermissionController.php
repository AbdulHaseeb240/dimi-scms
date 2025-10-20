<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\CommonHelper;
use App\Services\KpisApiService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\HierarchyController;
use Illuminate\Support\Facades\{Log, Auth, Cache};
use App\Models\{JadwalPermission, JadwalPermissionLog};
use App\Http\Requests\jadwalPermission\JadwalPermissionRequest;

class JadwalPermissionController extends Controller
{
    protected $kpisApiService;
    protected $hierarchyController;

    public function __construct(KpisApiService $kpisApiService, HierarchyController $hierarchyController)
    {
        $this->kpisApiService = $kpisApiService;
        $this->hierarchyController = $hierarchyController;

        $this->middleware('permission:jadwal-permission-list', ['only' => ['index']]);
        $this->middleware('permission:jadwal-permission-create', ['only' => ['create']]);
        $this->middleware('permission:jadwal-permission-store', ['only' => ['store']]);
        $this->middleware('permission:jadwal-permission-show', ['only' => ['show']]);
        $this->middleware('permission:jadwal-permission-edit', ['only' => ['edit']]);
        $this->middleware('permission:jadwal-permission-update', ['only' => ['update']]);
        $this->middleware('permission:jadwal-permission-duplicate-entry', ['only' => ['duplicate_permission_entry']]);
    }

    public function index(Request $request)
    {
        
        if ($request->ajax()) {
            $userSession = session('user_role_levels');
            $hierarchyDetails = $userSession['hierarchy_details'];

            // Check if hierarchy_details is a string (JSON) or already an array
            if (is_string($hierarchyDetails)) {
                $hierarchyDetails = json_decode($hierarchyDetails, true); // Decode JSON string to array
            }

            $orgHierIds = array_column($hierarchyDetails, 'org_hier_id'); // Extract org_hier_id values
            $orgHierIdsJson = json_encode($orgHierIds); // Convert to JSON array format: ["29681", "29784"]

            $query = JadwalPermission::select(
                'id',
                'pms_country_id',
                'client_id',
                'department_id',
                'level',
                'ad_month',
                'ad_year',
                'jadwal_permission',
                'reason',
                'hierarchy_levels',
                'created_at'
            )
                ->whereRaw('JSON_CONTAINS(hierarchy_levels, ?)', [$orgHierIdsJson]) // Ensure session org_hier_ids are in hierarchy_levels
                ->orderBy('created_at', 'desc');

            return DataTables::of($query)
                ->editColumn('department_id', function ($permission) {
                    if (!$permission->department_id)
                        return '';
                    return Cache::remember("department_name_{$permission->client_id}_{$permission->department_id}", now()->addHours(24), function () use ($permission) {
                        try {
                            $request = Request::create('/client-departments', 'GET', ['clientId' => $permission->client_id]);
                            $response = $this->hierarchyController->getClientDepartments($request)->getData(true);

                            if (is_array($response) && ($response['success'] ?? false)) {
                                return $response['data'][$permission->department_id] ?? 'Unknown';
                            }
                            return 'Unknown';
                        } catch (\Exception $e) {
                            Log::error('Failed to fetch department name: ' . $e->getMessage());
                            return 'Unknown';
                        }
                    });
                })
                ->editColumn('pms_country_id', function ($permission) {
                    return Cache::remember("country_name_{$permission->pms_country_id}", now()->addHours(24), function () use ($permission) {
                        try {
                            $response = $this->kpisApiService->getOneCountry($permission->pms_country_id);
                            if (is_array($response) && ($response['status'] ?? null) === 'success') {
                                return $response['data']['name'] ?? 'Unknown';
                            }
                            return 'Unknown';
                        } catch (\Exception $e) {
                            Log::error('Failed to fetch country name: ' . $e->getMessage());
                            return 'Unknown';
                        }
                    });
                })
                ->editColumn('client_id', function ($permission) {
                    return Cache::remember("client_name_{$permission->client_id}", now()->addHours(24), function () use ($permission) {
                        try {
                            $request = Request::create('/clients', 'GET', ['countryId' => $permission->pms_country_id]);
                            $response = $this->hierarchyController->getCountryClients($request)->getData(true);

                            if (is_array($response) && ($response['success'] ?? false)) {
                                return $response['data'][$permission->client_id] ?? 'Unknown';
                            }
                            return 'Unknown';
                        } catch (\Exception $e) {
                            Log::error('Failed to fetch client name: ' . $e->getMessage());
                            return 'Unknown';
                        }
                    });
                })
                ->editColumn('level', function ($permission) {
                    return Cache::remember("level_name_{$permission->client_id}_{$permission->level}", now()->addHours(24), function () use ($permission) {
                        try {
                            $request = Request::create('/hierLevels', 'GET', ['clientId' => $permission->client_id]);
                            $response = $this->hierarchyController->getClientHierLevels($request)->getData(true);

                            if (is_array($response) && ($response['success'] ?? false) && is_array($response['data'] ?? null)) {
                                foreach ($response['data'] as $level) {
                                    if (($level['id'] ?? null) == $permission->level) {
                                        return $level['hl_name'] ?? 'Unknown';
                                    }
                                }
                            }
                            return 'Unknown';
                        } catch (\Exception $e) {
                            Log::error('Failed to fetch level name: ' . $e->getMessage());
                            return 'Unknown';
                        }
                    });
                })
                ->editColumn('ad_month', function ($permission) {
                    return config('constants.AD_MONTHS.' . $permission->ad_month, '');
                })
                ->editColumn('ad_year', function ($permission) {
                    return $permission->ad_year;
                })
                ->editColumn('jadwal_permission', function ($permission) {
                    return config('constants.JADWAL_PERMISSION_OPTIONS.' . $permission->jadwal_permission, '');
                })
                ->editColumn('created_at', function ($row) {
                    return \Carbon\Carbon::parse($row->created_at)->format('d-m-Y h:i A');
                })
                ->addColumn('action', function ($permission) {
                    return '<button type="button" 
                class="btn btn-light-primary icon-btn b-r-4 view-btn" 
                data-id="' . $permission->id . '"
                style="margin:2px;"
                data-bs-toggle="modal" 
                data-bs-target="#showPermissionDetail">
                <i class="ti ti-eye text-primary"></i>
            </button>
            <a href="' . route('jadwal-permission.edit', $permission->id) . '" 
                class="btn btn-light-success icon-btn b-r-4 edit-btn" style="margin:2px;"> 
                <i class="ti ti-edit text-success"></i>
            </a>
            <a href="' . route('jadwal.permission.duplicate', $permission->id) . '" 
                class="btn btn-light-secondary icon-btn b-r-4 duplicate-btn" style="margin:2px;">
                <i class="ti ti-copy text-secondary"></i>
            </a>';
                })
                ->rawColumns(['action'])
                ->make(true);

        }
        return view('admin.jadwal-permission.list');
    }

    public function create()
    {
        try {
            $getUserWiseHierarchyData = CommonHelper::getUserWiseHierarchyData($this->kpisApiService);

            return view('admin.jadwal-permission.create', array_merge([], $getUserWiseHierarchyData));
        } catch (\Exception $e) {
            return view('admin.jadwal-permission.create', compact('countries', 'selections'))
                ->with('error', 'Failed to fetch countries: ' . $e->getMessage());
        }
    }

    public function store(JadwalPermissionRequest $request)
    {
        $validated = $request->validated();
        $jadwalPermission = JadwalPermission::create([
            'role_selection' => $validated['role_selection'],
            'pms_country_id' => $validated['pms_country_id'],
            'client_id' => $validated['client_id'],
            'department_id' => $validated['department_id'] ?? null,
            'level' => $validated['level'],
            'hierarchy_levels' => $validated['hierarchy_levels'],
            'ad_month' => $validated['ad_month'],
            'ad_year' => $validated['ad_year'],
            'jadwal_permission' => $validated['jadwal_permission'],
            'reason' => $validated['reason'],
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('jadwal-permission.index')
            ->with('success', 'Jadwal Permission created successfully!');
    }

    public function show($id)
    {
        try {
            $permission = JadwalPermission::findOrFail($id);

            $hierarchyNames = $permission->hierarchy_levels ? Cache::remember("hierarchy_names_{$permission->id}", now()->addHours(24), function () use ($permission) {
                try {
                    $hierarchy_levels = is_array($permission->hierarchy_levels)
                        ? $permission->hierarchy_levels
                        : json_decode($permission->hierarchy_levels, true);
                    $names = [];
                    $request = Request::create('/hierLevels', 'GET', ['clientId' => $permission->client_id]);
                    $levels_response = $this->hierarchyController->getClientHierLevels($request)->getData(true);
                    $levels = $levels_response['success'] ? $levels_response['data'] : [];
                    $level_ids = array_column($levels, 'id');

                    foreach ($hierarchy_levels as $index => $hd_id) {
                        $hl_id = $index < count($level_ids) ? $level_ids[$index] : $permission->level;
                        $parent_hd_id = $index > 0 ? $hierarchy_levels[$index - 1] : null;
                        $request = Request::create('/orgHierDetail', 'GET', [
                            'hl_id' => $hl_id,
                            'parent_hd_id' => $parent_hd_id,
                            'clientId' => $permission->client_id,
                            'countryId' => $permission->pms_country_id,
                        ]);
                        $response = $this->hierarchyController->orgHierDetail($request)->getData(true);
                        $names[] = $response['success'] && isset($response['hlDetails'][$hd_id])
                            ? $response['hlDetails'][$hd_id]
                            : 'Unknown';
                    }
                    return implode(' ، ', $names);
                } catch (\Exception $e) {
                    Log::error('Failed to fetch hierarchy names: ' . $e->getMessage());
                    return 'Unknown';
                }
            }) : '';

            return response()->json([
                'success' => true,
                'data' => [
                    'hierarchy' => $hierarchyNames,
                    'reason' => $permission->reason ?? '',
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch permission details: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Jadwal permission details not found or error occurred.'
            ], 404);
        }
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $selections = config('constants.ROLE_SELECTIONS');
        $permission = JadwalPermission::findOrFail($id);

        $countryName = Cache::remember("country_name_{$permission->pms_country_id}", now()->addHours(24), function () use ($permission) {
            try {
                $response = $this->kpisApiService->getOneCountry($permission->pms_country_id);
                return $response['status'] === 'success' && isset($response['data']['name'])
                    ? $response['data']['name']
                    : 'Unknown';
            } catch (\Exception $e) {
                Log::error('Failed to fetch country name: ' . $e->getMessage());
                return 'Unknown';
            }
        });

        $clientName = Cache::remember("client_name_{$permission->client_id}", now()->addHours(24), function () use ($permission) {
            try {
                $request = Request::create('/clients', 'GET', ['countryId' => $permission->pms_country_id]);
                $response = $this->hierarchyController->getCountryClients($request)->getData(true);
                return $response['success'] && isset($response['data'][$permission->client_id])
                    ? $response['data'][$permission->client_id]
                    : 'Unknown';
            } catch (\Exception $e) {
                Log::error('Failed to fetch client name: ' . $e->getMessage());
                return 'Unknown';
            }
        });

        $departmentName = $permission->department_id ? Cache::remember("department_name_{$permission->client_id}_{$permission->department_id}", now()->addHours(24), function () use ($permission) {
            try {
                $request = Request::create('/client-departments', 'GET', ['clientId' => $permission->client_id]);
                $response = $this->hierarchyController->getClientDepartments($request)->getData(true);
                return $response['success'] && isset($response['data'][$permission->department_id])
                    ? $response['data'][$permission->department_id]
                    : 'Unknown';
            } catch (\Exception $e) {
                Log::error('Failed to fetch department name: ' . $e->getMessage());
                return 'Unknown';
            }
        }) : '';

        $levelName = Cache::remember("level_name_{$permission->client_id}_{$permission->level}", now()->addHours(24), function () use ($permission) {
            try {
                $request = Request::create('/hierLevels', 'GET', ['clientId' => $permission->client_id]);
                $response = $this->hierarchyController->getClientHierLevels($request)->getData(true);
                if ($response['success'] && is_array($response['data'])) {
                    foreach ($response['data'] as $level) {
                        if ($level['id'] == $permission->level) {
                            return $level['hl_name'];
                        }
                    }
                }
                return 'Unknown';
            } catch (\Exception $e) {
                Log::error('Failed to fetch level name: ' . $e->getMessage());
                return 'Unknown';
            }
        });

        $hierarchyNames = $permission->hierarchy_levels ? Cache::remember("hierarchy_names_{$permission->id}", now()->addHours(24), function () use ($permission) {
            try {
                $hierarchy_levels = is_array($permission->hierarchy_levels)
                    ? $permission->hierarchy_levels
                    : json_decode($permission->hierarchy_levels, true);
                $names = [];
                $request = Request::create('/hierLevels', 'GET', ['clientId' => $permission->client_id]);
                $levels_response = $this->hierarchyController->getClientHierLevels($request)->getData(true);
                $levels = $levels_response['success'] ? $levels_response['data'] : [];
                $level_ids = array_column($levels, 'id');

                foreach ($hierarchy_levels as $index => $hd_id) {
                    $hl_id = $index < count($level_ids) ? $level_ids[$index] : $permission->level;
                    $parent_hd_id = $index > 0 ? $hierarchy_levels[$index - 1] : null;
                    $request = Request::create('/orgHierDetail', 'GET', [
                        'hl_id' => $hl_id,
                        'parent_hd_id' => $parent_hd_id,
                        'clientId' => $permission->client_id,
                        'countryId' => $permission->pms_country_id,
                    ]);
                    $response = $this->hierarchyController->orgHierDetail($request)->getData(true);
                    $names[] = $response['success'] && isset($response['hlDetails'][$hd_id])
                        ? $response['hlDetails'][$hd_id]
                        : 'Unknown';
                }
                return implode(' > ', $names);
            } catch (\Exception $e) {
                Log::error('Failed to fetch hierarchy names: ' . $e->getMessage());
                return 'Unknown';
            }
        }) : '';

        return view('admin.jadwal-permission.edit', compact(
            'permission',
            'selections',
            'countryName',
            'clientName',
            'departmentName',
            'levelName',
            'hierarchyNames'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $permissionOptions = array_keys(config('constants.JADWAL_PERMISSION_OPTIONS'));
        $rules = [
            'jadwal_permission' => ['required', 'integer', 'in:' . implode(',', $permissionOptions)],
            'reason' => ['required_if:jadwal_permission,2', 'nullable', 'string'],
        ];

        $validated = $request->validate($rules);

        $permission = JadwalPermission::findOrFail($id);

        $oldPermission = $permission->jadwal_permission;
        $oldReason = $permission->reason;

        $permission->update([
            'jadwal_permission' => $validated['jadwal_permission'],
            'reason' => $validated['reason'],
            'updated_by' => Auth::id(),
        ]);

        JadwalPermissionLog::create([
            'jadwal_permission_id' => $permission->id,
            'old_permission' => $oldPermission,
            'old_reason' => $oldReason,
            'new_permission' => $permission->jadwal_permission,
            'new_reason' => $permission->reason,
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('jadwal-permission.index')
            ->with('success', 'Jadwal Permission updated successfully!');
    }

    public function duplicate_permission_entry($id)
    {
        $permission = JadwalPermission::findOrFail($id);
        $pms_country_id = $permission->pms_country_id;
        $role_selection = $permission->role_selection;
        $allSelections = Config::get('constants.ROLE_SELECTIONS');

        $selections = [];
        if (strtolower($role_selection) === 'nigran') {
            $selections = array_filter($allSelections, function ($value) {
                return in_array(strtolower($value), ['nigran', 'shuba zimadar']);
            });
        } else {
            $selections = array_filter($allSelections, function ($value) {
                return strtolower($value) === 'shuba zimadar';
            });
        }

        $params = [
            'activate' => 1,
            'order_by' => 'id',
            'order_type' => 'asc',
        ];

        $response = $this->kpisApiService->getCountries($params);
        $countriesData = $response['status'] === 'success' ? $response['data'] : [];

        $countries = null;
        foreach ($countriesData as $country) {
            if ($country['id'] == $pms_country_id) {
                $countries = $country;
                break;
            }
        }
        return view('admin.jadwal-permission.duplicate-permission-create', compact('permission', 'selections', 'countries'));
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JadwalPermission $jadwalPermission)
    {
        //
    }
}
