<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\KpisApiService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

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

        try {
            $params = [
                'activate' => 1,
                'order_by' => 'id',
                'order_type' => 'asc',
            ];
            $response = $this->kpisApiService->getCountries($params);
            $countries = $response['status'] === 'success' ? $response['data'] : [];
            Log::info('Countries fetched', ['countries' => $countries]);

            return view('admin.finance', compact('countries', 'selections'));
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
            if ($response['status'] === 'success') {
                $departments = isset($response['data']['departments'])
                    ? array_column($response['data']['departments'], 'dept_name', 'id')
                    : [];
                return response()->json(['success' => true, 'data' => $departments]);
            }
            return response()->json(['success' => false, 'message' => $response['message'] ?? 'Failed to fetch departments']);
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

    public function getSelectionOptions()
    {
        $options = [
            ['value' => 'Nigran', 'text' => 'Nigran'],
            ['value' => 'Finance', 'text' => 'Finance'],
            ['value' => 'Admin', 'text' => 'Admin'],
            // Add other dynamic options as needed
        ];

        return response()->json([
            'success' => true,
            'data' => $options
        ]);
    }
}
