<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Services\KeycloakService;

class KpisApiService
{
    protected $baseUrl;
    protected $KeycloakService;
    protected $token;

    public function __construct(KeycloakService $KeycloakService)
    {
        $this->KeycloakService = $KeycloakService;
        $tokenResponse = $this->KeycloakService->generate_keycloak_token();
        $this->token = $tokenResponse ?? null;
        if (!$this->token) {
            Log::error('Access token not found in Keycloak response', ['response' => $tokenResponse]);
        }
        $this->baseUrl = config('services.kpis.base_url');
    }


    private function formatResponse(string $status, string $message, array $data = []): array
    {
        return [
            'status' => $status,
            'message' => $message,
            'data' => $data,
        ];
    }

    private function handleErrorResponse($response): array
    {
        $status = $response->status();

        $errorMessage = match ($status) {
            400 => 'Bad request',
            401 => 'Unauthorized access',
            403 => 'Forbidden',
            404 => 'Resource not found',
            500 => 'Internal server error',
            default => 'Failed to fetch data',
        };

        Log::error('Failed to fetch data', [
            'status' => $status,
            'response' => $response->json(),
        ]);

        return $this->formatResponse('error', $errorMessage);
    }

    public function getOneCountry($id, array $params = [])
    {
        try {
            $response = Http::withToken($this->token)->get($this->baseUrl . 'country/' . $id, $params);

            if ($response->successful()) {
                return $this->formatResponse('success', 'Country fetched successfully', $response->json()['data']['country'] ?? []);
            }

            return $this->handleErrorResponse($response);
        } catch (\Exception $e) {
            Log::error('Error fetching country', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return $this->formatResponse('error', 'Service unavailable. Please try again later.');
        }
    }


    public function getLanguages()
    {
        try {
            $response = Http::withToken($this->token)->get($this->baseUrl . 'language');
            if ($response->successful()) {
                return $this->formatResponse('success', 'Languages fetched successfully', $response->json()['data']['languages'] ?? []);
            }

            return $this->handleErrorResponse($response);
        } catch (\Exception $e) {
            Log::error('Error fetching Languages', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return $this->formatResponse('error', 'Service unavailable. Please try again later.');
        }
    }

    public function getCountries(array $params = [])
    {
        try {
            $response = Http::withToken($this->token)->get($this->baseUrl . 'country', $params);

            if ($response->successful()) {
                return $this->formatResponse('success', 'Countries fetched successfully', $response->json()['data']['countries'] ?? []);
            }

            return $this->handleErrorResponse($response);
        } catch (\Exception $e) {
            Log::error('Error fetching countries', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return $this->formatResponse('error', 'Service unavailable. Please try again later.');
        }
    }

    public function getClientDepartments($id, array $params = [])
    {
        try {
            $response = Http::withToken($this->token)->get($this->baseUrl . 'clientDept', ['client_id' => $id]);
        
            if ($response->successful()) {
                $data = $response->json() ?? [];
                return $this->formatResponse('success', 'Client Departments fetched successfully', $data);
            }
            return $this->handleErrorResponse($response);
        } catch (\Exception $e) {
            Log::error('Error fetching client departments', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return $this->formatResponse('error', 'Service unavailable. Please try again later.');
        }
    }
    public function getOrgHierarchyLevelChild(array $params = [])
    {
        try {
            $response = Http::withToken($this->token)->get($this->baseUrl . 'orgHierLevelChildMapped', $params);

            if ($response->successful()) {
                $data = $response->json()['data'] ?? [];
                if (empty($data)) {
                    Log::warning('No hierarchy levels found in API response', ['params' => $params]);
                }
                return $this->formatResponse('success', 'Child level fetched successfully', $data);
            }

            return $this->handleErrorResponse($response);
        } catch (\Exception $e) {
            Log::error('Error fetching child levels', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return $this->formatResponse('error', 'Service unavailable. Please try again later.');
        }
    }

    public function getOrgHierDetail(array $params = [])
    {
        try {
            $response = Http::withToken($this->token)->get($this->baseUrl . 'orgHierDetail', $params);

            if ($response->successful()) {
                return $this->formatResponse('success', 'Hierarchy details fetched successfully', $response->json()['data'] ?? []);
            }

            return $this->handleErrorResponse($response);
        } catch (\Exception $e) {
            Log::error('Error fetching hierarchy details', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return $this->formatResponse('error', 'Service unavailable. Please try again later.');
        }
    }


    public function getSearchOrgHierDetail(array $params = [])
    {
        try {
            $response = Http::withToken($this->token)->get($this->baseUrl . 'orgHierDetailChild', $params);

            if ($response->successful()) {
                return $this->formatResponse('success', 'Hierarchy details fetched successfully', $response->json()['data'] ?? []);
            }

            return $this->handleErrorResponse($response);
        } catch (\Exception $e) {
            Log::error('Error fetching hierarchy details', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return $this->formatResponse('error', 'Service unavailable. Please try again later.');
        }
    }
    public function getMultipleCountryClients(array $countryIds, array $params = [])
    {
        try {
            $ids = implode(',', $countryIds);
            $response = Http::withToken($this->token)->get($this->baseUrl . 'countryMultiple', [
                'country_ids' => $ids
            ] + $params);
    
            if ($response->successful()) {
                return $this->formatResponse('success', 'Multiple country clients fetched successfully', $response->json()['data'] ?? []);
            }
    
            return $this->handleErrorResponse($response);
        } catch (\Exception $e) {
            Log::error('Error fetching multiple country clients', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
    
            return $this->formatResponse('error', 'Service unavailable. Please try again later.');
        }
    }
    public function getMultipleClientDepartments(array $clientIds, array $params = [])
    {
        try {
            $ids = implode(',', $clientIds);
            $response = Http::withToken($this->token)->get($this->baseUrl . 'clientMultiple', [
                'client_ids' => $ids
            ] + $params);
            if ($response->successful()) {
                $data = $response->json()['data']['departments'] ?? [];
                return $this->formatResponse('success', 'Departments fetched successfully', $data);
            }

            return $this->handleErrorResponse($response);

        } catch (\Exception $e) {
            Log::error('Error fetching multiple client departments', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return $this->formatResponse('error', 'Service unavailable. Please try again later.');
        }
    }
    public function getPlacementTransactions(array $params = [])
    {
        try {
            if (isset($params['org_detail_id']) && is_array($params['org_detail_id'])) {
                $params['org_detail_id'] = implode(',', $params['org_detail_id']);
            }

            $response = Http::withToken($this->token)->get($this->baseUrl . 'placementTransactionscms', $params);

            if ($response->successful()) {
                return $this->formatResponse('success', 'Placement transactions fetched successfully', $response->json()['data'] ?? []);
            }

            return $this->handleErrorResponse($response);
        } catch (\Exception $e) {
            Log::error('Error fetching placement transactions', [

                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return $this->formatResponse('error', 'Service unavailable. Please try again later.');
        }
    }
}
