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
}
