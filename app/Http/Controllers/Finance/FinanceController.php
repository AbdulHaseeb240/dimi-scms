<?php

namespace App\Http\Controllers\Finance;

use App\Models\Country;
use Illuminate\Http\Request;
use App\Services\KpisApiService;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

class FinanceController extends Controller
{
    protected $kpisApiService;

    public function __construct(KpisApiService $kpisApiService)
    {
        $this->kpisApiService = $kpisApiService;
    }

    public function create()
    {
        $selections = ['Nigran', 'Shuba Zimadar'];
        try {
            $params = [
                'activate' => 1,
                'order_by' => 'id',
                'order_type' => 'asc',
            ];
            $response = $this->kpisApiService->getCountries($params);
            Log::info('API Response for Countries: ', $response);

            if ($response['status'] === 'success') {
                $countries = $response['data'];
            } else {
                return view('admin.finance', compact('selections'))->with('error', 'Failed to fetch countries from API.');
            }

            return view('admin.finance', compact('countries', 'selections'));
        } catch (\Exception $e) {
            Log::error('Error fetching countries: ' . $e->getMessage());
            return view('admin.finance', compact('selections'))->with('error', 'Failed to fetch countries: ' . $e->getMessage());
        }
    }

    public function getCountryClients(Request $request)
    {
        try {
            $response = $this->kpisApiService->getOneCountry($request->countryId);
            Log::info('API Response for Clients in Controller: ', $response);

            if ($response['status'] === 'success') {
                $countryData = $response['data'];

                // Check for different possible keys for clients
                if (isset($countryData['clients'])) {
                    $clients = array_column($countryData['clients'], 'client_name', 'id');
                } elseif (isset($countryData['clients_list'])) { // Adjust based on actual API response
                    $clients = array_column($countryData['clients_list'], 'client_name', 'id');
                } else {
                    Log::error('Clients not found in API response', ['response' => $response]);
                    return response()->json([
                        'success' => false,
                        'message' => 'Clients not found in API response.',
                        'data' => []
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Clients fetched successfully.',
                    'data' => $clients
                ]);
            } else {
                Log::error('API response status is not success', ['response' => $response]);
                return response()->json([
                    'success' => false,
                    'message' => $response['message'] ?? 'Failed to fetch clients from API.',
                    'data' => []
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error fetching clients: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching clients: ' . $e->getMessage(),
                'data' => []
            ]);
        }
    }

    public function getClientDepartments(Request $request)
    {
        try {
            $response = $this->kpisApiService->getClientDepartments($request->clientId);
            Log::info('API Response for Departments in Controller: ', $response);

            if ($response['status'] === 'success') {
                $departmentsData = $response['data'];

                // Check for different possible keys for departments
                if (isset($departmentsData['departments'])) {
                    $departments = array_column($departmentsData['departments'], 'dept_name', 'id');
                } elseif (isset($departmentsData['department_list'])) { // Adjust based on actual API response
                    $departments = array_column($departmentsData['department_list'], 'dept_name', 'id');
                } else {
                    Log::error('Departments not found in API response', ['response' => $response]);
                    return response()->json([
                        'success' => false,
                        'message' => 'Departments not found in API response.',
                        'data' => []
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Departments fetched successfully.',
                    'data' => $departments
                ]);
            } else {
                Log::error('API response status is not success', ['response' => $response]);
                return response()->json([
                    'success' => false,
                    'message' => $response['message'] ?? 'Failed to fetch departments from API.',
                    'data' => []
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error fetching departments: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching departments: ' . $e->getMessage(),
                'data' => []
            ]);
        }
    }


    public function getClientHierLevels(Request $request)
    {
        try {
            $department_id = $request->department_id;
            $client_id = $request->client_id; // Client ID request se le rahe hain

            if (!$department_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Department ID is required!',
                ]);
            }

            if (!$client_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client ID is required!',
                ]);
            }

            // Same API call sab departments ke liye
            $params = [
                'client_id'     => $client_id,
                'order_by'      => 'order',
                'order_type'    => 'asc',
                'activate'      => 1
            ];
            $response = $this->kpisApiService->getOrgHierarchyLevelChild($params);

            Log::info('API Response for Hierarchy Levels: ', $response);

            if ($response['status'] != 'success') {
                return response()->json([
                    'success' => false,
                    'message' => $response['message'] ?? 'Failed to fetch levels!',
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Data fetched successfully!',
                'data' => $response['data']
            ]);
        } catch (\Exception $e) {
            Log::error('Error in getClientHierLevels: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ]);
        }
    }
}
