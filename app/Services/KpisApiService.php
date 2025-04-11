<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KpisApiService
{
    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.kpis.base_url'); // Using configuration for the base URL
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
            404 => 'Countries not found',
            500 => 'Internal server error',
            default => 'Failed to fetch countries',
        };

        Log::error('Failed to fetch countries', [
            'status' => $status,
            'response' => $response->json(),
        ]);

        return $this->formatResponse('error', $errorMessage);
    }

    public function getOneCountry($id, array $params = [])
    {
        try {
            $response = Http::get($this->baseUrl . 'country/' . $id, $params);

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

    public function getCountries(array $params = [])
    {
        try {
            $response = Http::get($this->baseUrl . 'country', $params);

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

    public function getClientHierarchyLevels(array $params = [])
    {
        try {
            $response = Http::get($this->baseUrl . 'clientOrgHierLevel', $params);

            if ($response->successful()) {
                return $this->formatResponse('success', 'Hierarchy levels of country fetched successfully', $response->json()['data'] ?? []);
            }

            return $this->handleErrorResponse($response);
        } catch (\Exception $e) {
            Log::error('Error fetching country hierarcy levels', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return $this->formatResponse('error', 'Service unavailable. Please try again later.');
        }
    }

    public function getClientDepartments($id, array $params = [])
    {
        try {
            $response = Http::get($this->baseUrl . 'client/' . $id, $params);

            if ($response->successful()) {
                return $this->formatResponse('success', 'Client Departments fetched successfully', $response->json()['data']['client'] ?? []);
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

    public function getOrgHierarchyLevelParents($id, array $params = [])
    {
        try {
            $response = Http::get($this->baseUrl . 'orgHierLevelParents/' . $id, $params);

            if ($response->successful()) {
                return $this->formatResponse('success', 'Parent levels fetched successfully', $response->json()['data'] ?? []);
            }

            return $this->handleErrorResponse($response);
        } catch (\Exception $e) {
            Log::error('Error fetching parent levels', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return $this->formatResponse('error', 'Service unavailable. Please try again later.');
        }
    }

    public function getOrgHierarchyLevelChild(array $params = [])
    {
        // fetch client hierarchy levels and child levels
        try {
            $response = Http::get($this->baseUrl . 'orgHierLevelChildMapped', $params);

            if ($response->successful()) {
                return $this->formatResponse('success', 'Child level fetched successfully', $response->json()['data'] ?? []);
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
            $response = Http::get($this->baseUrl . 'orgHierDetail', $params);

            if ($response->successful()) {
                return $this->formatResponse('success', 'Parent levels fetched successfully', $response->json()['data'] ?? []);
            }

            return $this->handleErrorResponse($response);
        } catch (\Exception $e) {
            Log::error('Error fetching parent levels', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return $this->formatResponse('error', 'Service unavailable. Please try again later.');
        }
    }

    public function getOneClient($id, array $params = [])
    {
        try {
            $response = Http::get($this->baseUrl . 'client/' . $id, $params);

            if ($response->successful()) {
                return $this->formatResponse('success', 'Client fetched successfully', $response->json()['data']['client'] ?? []);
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
}
