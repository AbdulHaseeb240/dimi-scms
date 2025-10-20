<?php

namespace App\Http\Controllers;

use App\Models\FinancePermission;
use App\Models\JadwalAssign;
use App\Models\JadwalAssignHierarchyDetail;
use App\Models\User;
use App\Services\KpisApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HierarchyController extends Controller
{
    protected $kpi_link;
    protected $kpisApiService;


    public function __construct(KpisApiService $kpisApiService)
    {
        $this->kpi_link = env('KPI_LINK');
        $this->kpisApiService = $kpisApiService;
    }


    public function getCountryClients(Request $request)
    {
        try {
            $countryIds = $request->input('countryId');
            $isRukneShura = $request->boolean('isRukneShura');
            // Case: multiple countries (array with more than 1 id)
            if ($isRukneShura && is_array($countryIds)){
                $response = $this->kpisApiService->getMultipleCountryClients($countryIds);
    
                if ($response['status'] === 'success') {
                    $clients = isset($response['data']['clients'])
                        ? array_column($response['data']['clients'], 'client_name', 'id')
                        : [];
    
                    return response()->json(['success' => true, 'data' => $clients]);
                }
    
                return response()->json([
                    'success' => false,
                    'message' => $response['message'] ?? 'Failed to fetch clients',
                ]);
            }
            $response = $this->kpisApiService->getOneCountry($request->countryId);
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

            $departments = [];

            if (
                $response['status'] === 'success' &&
                isset($response['data']['data']['clientDepartments']) &&
                is_array($response['data']['data']['clientDepartments'])
            ) {
                foreach ($response['data']['data']['clientDepartments'] as $item) {
                    if (isset($item['department'])) {
                        $department = $item['department'];
                        $departments[$department['id']] = $department['dept_name'];
                    }
                }
            }

            return response()->json(['success' => true, 'data' => $departments]);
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
            ]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ]);
        }
    }

    public function orgHierDetail(Request $request)
    {
        try {
            $parentHdId = $request->parent_hd_id;
            $hlId = $request->hl_id;

            $params = [
                'parent_hd_id' => $parentHdId,
                'hl_id' => $hlId,
                'activate' => 1
            ];
            $response = $this->kpisApiService->getOrgHierDetail($params);

            $hlDetails = array_column($response['data']['orgHierarchyDetails'], 'h_detail', 'id');

            return response()->json([
                'success' => true,
                'message' => 'Fetched successfully.',
                'hlDetails' => $hlDetails,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ]);
        }
    }

    public function searchHierarchy(Request $request)
    {
        try {
            $levelId = $request->hl_id_limit;
            $hierarchyLevels = $request->hd_id;
            $hl_id = $request->hl_id;
            $clientId = $request->client_id;
            $jadwalId = $request->jadwal_id;
            $roleSelection = $request->role_selection; 
            $departmentId = $request->department_id;
            $year = $request->year;   
            $month = $request->month; 


            if (!$clientId || !$levelId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client ID and Level ID are required.'
                ]);
            }
            if (empty($hierarchyLevels) || !is_array($hierarchyLevels)) {
                $params = [
                    'hl_id' => $hl_id,
                    'hd_id' => $hierarchyLevels,
                    'hl_id_limit' => $levelId,
                    'client_id' => $clientId,
                    'activate' => 1
                ];
                $response = $this->kpisApiService->getSearchOrgHierDetail($params);

                if ($response['status'] !== 'success') {
                    return response()->json([
                        'success' => false,
                        'message' => $response['message'] ?? 'Failed to fetch hierarchy data.',
                    ]);
                }
                $results = array_column($response['data']['orgHierarchyDetails'], 'h_detail', 'id');
            } else {
                $lastHierarchyId = end($hierarchyLevels);
                $params = [
                    'hl_id' => $hl_id,
                    'hd_id' => $lastHierarchyId,
                    'hl_id_limit' => $levelId,
                    'client_id' => $clientId,
                    'activate' => 1
                ];
                $response = $this->kpisApiService->getSearchOrgHierDetail($params);
                if ($response['status'] !== 'success') {
                    return response()->json([
                        'success' => false,
                        'message' => $response['message'] ?? 'Failed to fetch specific hierarchy data.',
                    ]);
                }
                $results = array_column($response['data']['orgHierarchyDetails'], 'h_detail', 'id');
            }

            $assignedHierarchyIds = [];

            if ($jadwalId) {
                $assignedRows = JadwalAssign::where('jadwal_id', $jadwalId)
                    ->when( $roleSelection , function ($q) use ( $roleSelection ) {
                        $q->where('role_selection',  $roleSelection );
                    })
                    ->when($departmentId, function ($q) use ($departmentId) {
                        $q->where('department_id', $departmentId);
                    })

                    ->when($year, function ($q) use ($year) {
                        $q->where('year', $year); 
                    })
                    ->when($month, function ($q) use ($month) {
                        $q->where('month', $month); 
                    })
                    ->get();            

                foreach ($assignedRows as $row) {
                    $decoded = json_decode($row->hierarchy_detail_id, true);

                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        foreach ($decoded as $id) {
                            if ($id) {
                                $assignedHierarchyIds[] = (int) $id;
                            }
                        }
                    }
                }
                $assignedHierarchyIds = array_unique($assignedHierarchyIds);
            }
            return response()->json([
                'success' => true,
                'data' => $results,
                'assigned_hierarchy_ids' => $assignedHierarchyIds
            ]);
        } catch (\Exception $e) {
            Log::error('Error in searchHierarchy', [
                'message' => $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ]);
        }
    }

    public function getLanguages(Request $request)
    {
        $response = $this->kpisApiService->getLanguages();
        return response()->json([
            'success' => true,
            'data' => $response,
        ]);
    }
    public function getMultipleClientsDepts(Request $request)
    {
        $clientIds = $request->input('client_ids', []);
       
        if (empty($clientIds)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Client IDs are required',
                'data' => []
            ], 400);
        }

        $departments = $this->kpisApiService->getMultipleClientDepartments($clientIds);

        return response()->json($departments);
    }
}
