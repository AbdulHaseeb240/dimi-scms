<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MadaniMashwara;
use App\Models\EventAttendance;
use App\Services\KpisApiService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Yajra\DataTables\Facades\DataTables;

class EventAttendanceController extends Controller
{
    protected $kpisApiService;
    protected $hierarchyController;

    public function __construct(KpisApiService $kpisApiService, HierarchyController $hierarchyController)
    {
        $this->kpisApiService   = $kpisApiService;
        $this->hierarchyController = $hierarchyController;

        $this->middleware('permission:event-attendance-show', ['only' => ['show']]);
        $this->middleware('permission:event-attendance-update-attendance', ['only' => ['update']]);
        $this->middleware('permission:attendance-practical-jadwal', ['only' => ['saveAttendancePracticalJadwal']]);
    }

    private function getHierarchyNames($mashwara, $responsibilityIds = null): array|string
    {

        if (!is_array($responsibilityIds)) {
            $hd_id = $mashwara->hierarchy_detail_id;

            if (!$hd_id) {
                Log::warning('getHierarchyNames: Empty hierarchy_detail_id', ['mashwara_id' => $mashwara->id]);
                return 'Unknown';
            }

            $responsibilityIds = [$hd_id];
        }

        if (empty($responsibilityIds)) {
            Log::warning('getHierarchyNames: Empty responsibility IDs', ['mashwara_id' => $mashwara->id]);
            return [];
        }
        $cacheKey = 'hierarchy_names_' . md5(json_encode([
            'level' => $mashwara->level,
            'client_id' => $mashwara->client_id,
            'country_id' => $mashwara->pms_country_id,
            'ids' => $responsibilityIds
        ]));
        try {
            $cachedNames = Cache::get($cacheKey);
            if ($cachedNames !== null) {
                Log::info('getHierarchyNames: Cache hit', ['cache_key' => $cacheKey, 'mashwara_id' => $mashwara->id]);
                return is_array($responsibilityIds) ? $cachedNames : ($cachedNames[$responsibilityIds[0]] ?? 'Unknown');
            }
        } catch (\Exception $e) {
            Log::warning('getHierarchyNames: Cache fetch failed', [
                'error' => $e->getMessage(),
                'mashwara_id' => $mashwara->id
            ]);
        }

        $names = [];
        try {

            $req = Request::create('/orgHierDetail', 'GET', [
                'hl_id'        => $mashwara->level,
                'parent_hd_id' => null,
                'clientId'     => $mashwara->client_id,
                'countryId'    => $mashwara->pms_country_id,
                'hd_ids'       => $responsibilityIds,
            ]);

            $res = $this->hierarchyController->orgHierDetail($req)->getData(true);
            Log::debug('getHierarchyNames: orgHierDetail response', [
                'response' => json_encode($res),
                'mashwara_id' => $mashwara->id,
                'ids_count' => count($responsibilityIds)
            ]);

            if ($res['success'] && isset($res['hlDetails']) && is_array($res['hlDetails'])) {
                foreach ($responsibilityIds as $id) {
                    $names[$id] = $res['hlDetails'][$id] ?? 'Unknown';
                }
            } else {
                Log::warning('getHierarchyNames: orgHierDetail failed or invalid response', [
                    'response' => json_encode($res),
                    'mashwara_id' => $mashwara->id
                ]);

                foreach ($responsibilityIds as $id) {
                    try {
                        $req = Request::create('/orgHierDetail', 'GET', [
                            'hl_id'        => $mashwara->level,
                            'parent_hd_id' => null,
                            'clientId'     => $mashwara->client_id,
                            'countryId'    => $mashwara->pms_country_id,
                            'hd_id'        => $id,
                        ]);
                        $res = $this->hierarchyController->orgHierDetail($req)->getData(true);
                        $names[$id] = ($res['success'] && isset($res['hlDetails'][$id])) ? $res['hlDetails'][$id] : 'Unknown';
                    } catch (\Exception $e) {
                        Log::error('getHierarchyNames: Single ID request failed', [
                            'id' => $id,
                            'error' => $e->getMessage(),
                            'mashwara_id' => $mashwara->id
                        ]);
                        $names[$id] = 'Unknown';
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error('getHierarchyNames: Exception occurred', [
                'error' => $e->getMessage(),
                'mashwara_id' => $mashwara->id,
                'responsibility_ids_count' => count($responsibilityIds),
                'trace' => $e->getTraceAsString()
            ]);
            foreach ($responsibilityIds as $id) {
                $names[$id] = 'Unknown';
            }
        }
        try {
            Cache::put($cacheKey, $names, 3600);
            Log::info('getHierarchyNames: Cached names', ['cache_key' => $cacheKey, 'mashwara_id' => $mashwara->id]);
        } catch (\Exception $e) {
            Log::warning('getHierarchyNames: Cache store failed', [
                'error' => $e->getMessage(),
                'mashwara_id' => $mashwara->id
            ]);
        }

        return is_array($responsibilityIds) ? $names : ($names[$responsibilityIds[0]] ?? 'Unknown');
    }

    public function show(Request $request, $id)
    {
        try {
            $mashwara = MadaniMashwara::findOrFail($id);
            $madni_mashwar_dept_id = $mashwara->department_id;
            $set_mm_dept_id = empty($madni_mashwar_dept_id) ? 1 : $madni_mashwar_dept_id;

            $responsibilities = json_decode($mashwara->hierarchy_detail_id, true) ?? [];
            $placementParams = [
                'client_id'     => $mashwara->client_id,
                'org_level_id'  => $mashwara->level,
                'org_detail_id' => $responsibilities,
                'dept_id'       => $set_mm_dept_id,
                'is_nigran'     => $mashwara->role_selection === 'Nigran' ? 1 : 0,
            ];

            $placementResponse = $this->kpisApiService->getPlacementTransactions($placementParams);

            if ($placementResponse['status'] === 'success') {
                $placementData = $placementResponse['data'];
            } else {
                $placementData = [];
            }

            $attendanceRecords = EventAttendance::where('madani_mashwara_id', $id)
                ->get()
                ->keyBy('hierarchy_detail_id');

            $req = Request::create('/hierLevels', 'GET', ['clientId' => $mashwara->client_id]);
            $levels_response = $this->hierarchyController->getClientHierLevels($req)->getData(true);
            $levels = $levels_response['success'] ? $levels_response['data'] : [];
            $levelMap = collect($levels)->pluck('hl_name', 'id')->toArray();

            $levelId = $mashwara->level;
            $levelName = $levelMap[$levelId] ?? 'Unknown';

            if ($request->ajax()) {
                $draw = $request->input('draw');
                $start = (int) $request->input('start', 0);
                $length = (int) $request->input('length', 10);
                $search = $request->input('search.value');
                $orderColumn = (int) $request->input('order.0.column', 0);
                $orderDir = $request->input('order.0.dir', 'asc');

                $total = count($responsibilities);

                if ($search) {
                    $filteredResponsibilities = [];
                    $allNames = $this->getHierarchyNames($mashwara, $responsibilities);
                    foreach ($responsibilities as $respId) {
                        $responsibility_name = ($allNames[$respId] ?? 'Unknown') . ' - ' . $mashwara->role_selection;
                        if (stripos($responsibility_name, $search) !== false || stripos($levelName, $search) !== false) {
                            $filteredResponsibilities[] = $respId;
                        }
                    }
                    $filtered = count($filteredResponsibilities);
                } else {
                    $filteredResponsibilities = $responsibilities;
                    $filtered = $total;
                }
                if ($orderColumn == 0) {
                    if ($orderDir == 'desc') {
                        $filteredResponsibilities = array_reverse($filteredResponsibilities);
                    }
                }
                $paginatedResp = array_slice($filteredResponsibilities, $start, $length);
                $respNames = $this->getHierarchyNames($mashwara, $paginatedResp);
                $placementData = $placementResponse['data']['placementTransactions'] ?? [];
                $placementNames = collect($placementData)->mapWithKeys(function ($item) {
                    return [
                        $item['org_detail_id'] => $item['placement_profile']['name'] ?? 'Name Not Set',
                    ];
                })->toArray();
                $participants = collect($paginatedResp)->map(function ($respId, $index) use (
                    $attendanceRecords,
                    $levelId,
                    $levelName,
                    $mashwara,
                    $start,
                    $respNames,
                    $placementNames,
                ) {
                    $rec = $attendanceRecords->get($respId);

                    $placementName = $placementNames[$respId] ?? 'Name Not Set';
                    return [
                        'responsibility_id' => $respId,
                        'placement_profile_name' => $placementName,

                        'attendance_status' => optional($rec)->status,
                        'level_id' => $levelId,
                        'level_name' => $levelName,
                        'role_selection' => $mashwara->role_selection,
                        'responsibility_name' => ($respNames[$respId] ?? 'Unknown') . ' - ' . $mashwara->role_selection,
                        'clarification' => optional($rec)->reason ?? '',
                        'row_index' => $start + $index + 1,
                    ];
                });

                return response()->json([
                    "draw" => $draw,
                    "recordsTotal" => $total,
                    "recordsFiltered" => $filtered,
                    "data" => $participants->values()->all()
                ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            }

            return view('admin.event-attendance.list', compact('mashwara'));
        } catch (\Exception $e) {
            Log::error('show: Exception occurred', [
                'error' => $e->getMessage(),
                'mashwara_id' => $id,
                'trace' => $e->getTraceAsString()
            ]);
            if ($request->ajax()) {
                return response()->json([
                    'error' => 'Server error occurred. Please check logs for details.',
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ], 500);
            }
            throw $e;
        }
    }

    public function updateAttendance(Request $request)
    {
        try {
            $validated = $request->validate([
                'madani_mashwara_id' => 'required|integer|exists:madani_mashwaras,id',
                'status' => 'required|in:0,1',
                'reason' => 'nullable|string|max:255',
            ]);

            $mashwara = MadaniMashwara::findOrFail($request->madani_mashwara_id);
            $hierarchyDetailId = json_decode($mashwara->hierarchy_detail_id, true) ?? [];
            $hierarchyDetailId = in_array($request->responsibility_id, $hierarchyDetailId)
                ? $request->responsibility_id
                : null;

            $attendance = EventAttendance::firstOrNew([
                'madani_mashwara_id' => $request->madani_mashwara_id,
                'hierarchy_detail_id'  => $request->responsibility_id,
            ]);

            $attendance->status = $request->status;
            $attendance->reason = $request->status == 1 ? null : $request->reason;
            $attendance->hierarchy_detail_id = $hierarchyDetailId;
            $attendance->created_by = Auth::id();
            $attendance->save();

            return response()->json([
                'success' => true,
                'message' => 'Attendance saved successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error saving attendance: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error saving attendance: ' . $e->getMessage()
            ], 500);
        }
    }

    public function scanAttendance(Request $request, $mashwara_id, $responsibility_id)
    {
        try {
            $mashwara = MadaniMashwara::find($mashwara_id);
            if (!$mashwara) {
                return redirect()->back()->with('error', 'Invalid QR code or mashwara not found');
            }

            $attendance = EventAttendance::where([
                'madani_mashwara_id' => $mashwara_id,
                'hierarchy_detail_id' => $responsibility_id,
            ])->first();

            if ($attendance && $attendance->status !== null) {
                return redirect()->route('event-attendance.show', $mashwara_id)
                    ->with('error', 'Attendance already marked');
            }
            $attendance = EventAttendance::updateOrCreate(
                [
                    'madani_mashwara_id' => $mashwara_id,
                    'hierarchy_detail_id' => $responsibility_id,
                ],
                [
                    'status' => 1,
                    'reason' => null,
                    'created_by' => Auth::id(),
                ]
            );
            return redirect()->route('event-attendance.show', $mashwara_id)
                ->with('success', 'Attendance saved successfully');
        } catch (\Exception $e) {
            Log::error('Error scanning attendance: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error scanning attendance: ' . $e->getMessage());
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
