<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Services\KpisApiService;
use App\Models\FinancePermission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class FinanceController extends Controller
{
    protected $kpisApiService;

    public function __construct(KpisApiService $kpisApiService)
    {
        $this->kpisApiService = $kpisApiService;
    }

    public function create(Request $request)
    {
        $selections = ['Nigran', 'Shuba Zimadar'];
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

            return view('admin.finance-permission.create', compact('countries', 'selections', 'users'));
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

    public function store(Request $request)
    {
        $validated = $request->validate([

            'role_selection' => 'required|string',
            'pms_country_id' => 'required|integer',
            'client_id' => 'required|integer',
            'department_id' => 'nullable|integer',
            'level' => 'required|integer',
            'finance_user' => 'required|exists:users,id',
            'hierarchy_ids' => 'required|array',
            'hierarchy_ids.*' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            $adminId = Auth::id();
            $hierarchyIds = $request->input('hierarchy_ids', []);

            foreach ($hierarchyIds as $hierarchyId) {
                FinancePermission::create([

                    'role_selection' => $request->role_selection,
                    'pms_country_id' => $request->pms_country_id,
                    'client_id' => $request->client_id,
                    'department_id' => $request->input('department_id', null),
                    'level' => $request->level,
                    'finance_user_id' => $request->finance_user,
                    'hierarchy_detail_id' => $hierarchyId,
                    'admin_id' => $adminId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();

            return redirect()->back()->with('success', 'Data save successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function getCountryClients(Request $request)
    {
        try {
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

            Log::info('Controller received response for client departments', [
                'clientId' => $request->clientId,
                'response' => $response
            ]);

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
            $clientId = $request->client_id;
            $hlId = $request->hl_id;
            $hierarchyLevels = $request->hierarchy_levels;

            if (!$clientId || !$hlId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client ID and Level ID are required.'
                ]);
            }

            if (empty($hierarchyLevels) || !is_array($hierarchyLevels)) {
                $params = [
                    'hl_id' => $hlId,
                    'client_id' => $clientId,
                    'activate' => 1
                ];
                $response = $this->kpisApiService->getOrgHierDetail($params);

                if ($response['status'] !== 'success') {
                    return response()->json([
                        'success' => false,
                        'message' => $response['message'] ?? 'Failed to fetch hierarchy data.',
                    ]);
                }

                $results = array_column($response['data']['orgHierarchyDetails'], 'h_detail', 'id');
                return response()->json([
                    'success' => true,
                    'data' => $results
                ]);
            }

            // If hierarchy levels are selected, fetch specific data
            $lastHierarchyId = end($hierarchyLevels);
            $params = [
                'hl_id' => $hlId,
                'parent_hd_id' => $lastHierarchyId,
                'client_id' => $clientId,
                'activate' => 1
            ];
            $response = $this->kpisApiService->getOrgHierDetail($params);

            if ($response['status'] !== 'success') {
                return response()->json([
                    'success' => false,
                    'message' => $response['message'] ?? 'Failed to fetch specific hierarchy data.',
                ]);
            }

            $results = array_column($response['data']['orgHierarchyDetails'], 'h_detail', 'id');
            return response()->json([
                'success' => true,
                'data' => $results
            ]);
        } catch (\Exception $e) {
            Log::error('Error in searchHierarchy', [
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
