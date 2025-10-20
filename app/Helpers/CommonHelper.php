<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Config;

class CommonHelper
{
    public static function getUserWiseHierarchyData($kpisApiService)
    {
        $session_selections = Session::get('user_role_levels.user_type');  // e.g., "Nigran" or "Zimedara"
        $allSelections = Config::get('constants.ROLE_SELECTIONS');

        $selections = [];
        if (strtolower($session_selections) === 'nigran') {
            $selections = array_filter($allSelections, function ($value) {
                return in_array(strtolower($value), ['nigran', 'shuba zimadar']);
            });
        } else {
            $selections = array_filter($allSelections, function ($value) {
                return strtolower($value) === 'shuba zimadar';
            });
        }

        $session_country_id = Session::get('user_role_levels.country_id');
        $hierarchyDetails = [];
        $hierarchyDetails = Session::get('user_role_levels.hierarchy_details', []);
        $hierarchyDetails = array_column($hierarchyDetails, 'org_hier_id');

        $params = [
            'activate' => 1,
            'order_by' => 'id',
            'order_type' => 'asc',
        ];

        $response = $kpisApiService->getCountries($params);
        $countriesData = $response['status'] === 'success' ? $response['data'] : [];

        $countries = null;
        foreach ($countriesData as $country) {
            if ($country['id'] == $session_country_id) {
                $countries = $country;
                break;
            }
        }

        return [
            'countries' => $countries,
            'selections' => $selections,
            'hierarchyDetails' => $hierarchyDetails,
        ];
    }
    public static function getShuraWiseHierarchyData($kpisApiService)
    {
        $session_selections = Session::get('user_role_levels.user_type');  // e.g., "Nigran" or "Zimedara"
        $allSelections = Config::get('constants.ROLE_SELECTIONS');
        $role_id = Session::get('user_role_levels.role_id');
        $selections = [];
        if (strtolower($session_selections) === 'nigran') {
            $selections = array_filter($allSelections, function ($value) {
                return in_array(strtolower($value), ['nigran', 'shuba zimadar']);
            });
        } else {
            $selections = array_filter($allSelections, function ($value) {
                return strtolower($value) === 'shuba zimadar';
            });
        }

        $session_country_id = Session::get('user_role_levels.country_id');
        $hierarchyDetails = [];
        $hierarchyDetails = Session::get('user_role_levels.hierarchy_details', []);
        $hierarchyDetails = array_column($hierarchyDetails, 'org_hier_id');

        $params = [
            'activate' => 1,
            'order_by' => 'id',
            'order_type' => 'asc',
        ];

        $response = $kpisApiService->getCountries($params);
        $countriesData = $response['status'] === 'success' ? $response['data'] : [];
        $countries = null;
        if ($role_id == 30) {
            $countries = $countriesData;
        } elseif (!empty($session_country_id)) {
            
                // Normalize to array
                if (is_string($session_country_id)) {
                    $decoded = json_decode($session_country_id, true);
                    $countryIds = json_last_error() === JSON_ERROR_NONE ? $decoded : [$session_country_id];
                } elseif (is_array($session_country_id)) {
                    $countryIds = $session_country_id;
                } else {
                    $countryIds = [$session_country_id];
                }

                // Find matching countries
                $countries = array_values(array_filter($countriesData, function ($country) use ($countryIds) {
                    return in_array($country['id'], array_map('strval', $countryIds));
                }));
            
        }    
        return [
            'countries' => $countries,
            'selections' => $selections,
            'hierarchyDetails' => $hierarchyDetails,
        ];
    }
}
