<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class Helper
{
    public static function status_button($id = null, $val = null)
    {
        return '<div class="form-check-size">
                    <div class="form-check form-switch form-check-inline">
                        <input class="form-check-input status check-size" type="checkbox" ref="' . $id . '" ' . (($val == 0) ? 'value="0"' : 'value="1" checked="checked"') . '>
                    </div>
                </div>';
    }

    public static function get_province_title($province_id)
    {
        return Http::get(env('KPI_LINK'), [
            'hl_id' => KPI_PROVINCE,
            'id' => $province_id,
            'activate' => 1,
        ])->json()['data']['orgHierarchyDetails'][0]['h_detail'];
    }

    public static function get_division_title($division_id)
    {
        if ($division_id) {
            return Http::get(env('KPI_LINK'), [
                'hl_id' => KPI_DIVISION,
                'id' => $division_id,
                'activate' => 1,
            ])->json()['data']['orgHierarchyDetails'][0]['h_detail'];
        }
    }

    public static function get_district_title($district_id)
    {
        if ($district_id) {
            return Http::get(env('KPI_LINK'), [
                'hl_id' => KPI_DISTRICT,
                'id' => $district_id,
                'activate' => 1,
            ])->json()['data']['orgHierarchyDetails'][0]['h_detail'];
        }
    }

    public static function get_tehsil_title($tehsil_id)
    {
        if ($tehsil_id) {
            return Http::get(env('KPI_LINK'), [
                'hl_id' => KPI_TEHSIL,
                'id' => $tehsil_id,
                'activate' => 1,
            ])->json()['data']['orgHierarchyDetails'][0]['h_detail'];
        }
    }

    public static function get_city_title($city_id)
    {
        if ($city_id) {
            return DB::table(CITY_TABLE)->where(['id' => $city_id])->pluck('title')->first();
        } else {
            return null;
        }
    }

    public static function get_society_title($society_id)
    {
        if ($society_id) {
            return DB::table(SOCIETY_TABLE)->where(['id' => $society_id])->pluck('title')->first();
        }
    }

    public static function get_month_title($id)
    {
        switch ($id) {
            case '1':
                return 'جنوری';
            case '2':
                return ' فروری';
            case '3':
                return ' مارچ';
            case '4':
                return ' اپریل';
            case '5':
                return ' مئی ';
            case '6':
                return ' جون';
            case '7':
                return ' جولائی';
            case '8':
                return ' اگست';
            case '9':
                return ' ستمبر';
            case '10':
                return ' اکتوبر';
            case '11':
                return ' نومبر';
            case '12':
                return ' دسمبر';
        }
        return false;
    }

    public static function is_editable($data, $session = null)
    {
        $session = $session ? $session : DB::table('survey_sessions')->first();
        $active = true;
        $today = date('Y-m-d');

        if ($data != $session->ym_index) {
            $active = false;
        } elseif ($data == $session->ym_index && ($today > $session->end_date)) {
            $active = false;
        } elseif (Auth::user()->roles->pluck('id')[0] != ROLE_ENTRY) {
            $active = false;
        }
        return $active;
    }

    public static function check_isset($value)
    {
        return isset($value) ? $value : 0;
    }

    public static function validate_report_role($role_id)
    {
        $role = Auth::user()->roles->pluck('id')[0];
        $permission = false;
        switch ($role) {
            case ROLE_COUNTRY:
            case ROLE_SUPER_ADMIN:
                if (in_array($role_id, [ROLE_COUNTRY, ROLE_PROVINCE, ROLE_DIVISION, ROLE_DISTRICT, ROLE_TEHSIL, ROLE_CITY, ROLE_ENTRY])) {
                    $permission = true;
                }
                break;
            case ROLE_PROVINCE:
                if (in_array($role_id, [ROLE_PROVINCE, ROLE_DIVISION, ROLE_DISTRICT, ROLE_TEHSIL, ROLE_CITY, ROLE_ENTRY])) {
                    $permission = true;
                }
                break;
            case ROLE_DIVISION:
                if (in_array($role_id, [ROLE_DIVISION, ROLE_DISTRICT, ROLE_TEHSIL, ROLE_CITY, ROLE_ENTRY])) {
                    $permission = true;
                }
                break;
            case ROLE_DISTRICT:
                if (in_array($role_id, [ROLE_DISTRICT, ROLE_TEHSIL, ROLE_CITY, ROLE_ENTRY])) {
                    $permission = true;
                }
                break;
            case ROLE_TEHSIL:
                if (in_array($role_id, [ROLE_TEHSIL, ROLE_CITY, ROLE_ENTRY])) {
                    $permission = true;
                }
                break;
            case ROLE_CITY:
                if (in_array($role_id, [ROLE_CITY, ROLE_ENTRY])) {
                    $permission = true;
                }
                break;
            case ROLE_ENTRY:
                if (in_array($role_id, [ROLE_ENTRY])) {
                    $permission = true;
                }
                break;
        }
        return $permission;
    }

    public static function get_roles_by_permission()
    {
        $role = Auth::user()->roles->pluck('id')[0];
        $role_list = null;
        switch ($role) {
            case ROLE_COUNTRY:
            case ROLE_SUPER_ADMIN:
                $role_list = config('constants')['REPORT_ROLES'];
                break;
            case ROLE_PROVINCE:
                $role_list = config('constants')['REPORT_ROLES'];
                unset($role_list[ROLE_COUNTRY]);
                break;
            case ROLE_DIVISION:
                $role_list = config('constants')['REPORT_ROLES'];
                unset($role_list[ROLE_COUNTRY]);
                unset($role_list[ROLE_PROVINCE]);
                break;
            case ROLE_DISTRICT:
                $role_list = config('constants')['REPORT_ROLES'];
                unset($role_list[ROLE_COUNTRY]);
                unset($role_list[ROLE_PROVINCE]);
                unset($role_list[ROLE_DIVISION]);
                break;
            case ROLE_TEHSIL:
                $role_list = config('constants')['REPORT_ROLES'];
                unset($role_list[ROLE_COUNTRY]);
                unset($role_list[ROLE_PROVINCE]);
                unset($role_list[ROLE_DIVISION]);
                unset($role_list[ROLE_DISTRICT]);
                break;
            case ROLE_CITY:
                $role_list = config('constants')['REPORT_ROLES'];
                unset($role_list[ROLE_COUNTRY]);
                unset($role_list[ROLE_PROVINCE]);
                unset($role_list[ROLE_DIVISION]);
                unset($role_list[ROLE_DISTRICT]);
                unset($role_list[ROLE_TEHSIL]);
                break;
            case ROLE_ENTRY:
                $role_list = config('constants')['REPORT_ROLES'];
                unset($role_list[ROLE_COUNTRY]);
                unset($role_list[ROLE_PROVINCE]);
                unset($role_list[ROLE_DIVISION]);
                unset($role_list[ROLE_DISTRICT]);
                unset($role_list[ROLE_TEHSIL]);
                unset($role_list[ROLE_CITY]);
                break;
        }
        return $role_list;
    }

    public static function get_coloum_by_role_id($role)
    {
        $data = null;
        switch ($role) {
            case ROLE_COUNTRY:
                $data['individual_group'] = 'province_id';
                $data['overall_group'] = 'country_id';
                $data['report_title'] = 'ملک رپورٹ';
                break;
            case ROLE_PROVINCE:
                $data['individual_group'] = 'division_id';
                $data['overall_group'] = 'province_id';
                $data['report_title'] = 'صوبہ رپورٹ';
                break;
            case ROLE_DIVISION:
                $data['individual_group'] = 'district_id';
                $data['overall_group'] = 'division_id';
                $data['report_title'] = 'ڈویژن رپورٹ';
                break;
            case ROLE_DISTRICT:
                $data['individual_group'] = 'tehsil_id';
                $data['overall_group'] = 'district_id';
                $data['report_title'] = 'ضلع رپورٹ';
                break;
            case ROLE_TEHSIL:
                $data['individual_group'] = 'city_id';
                $data['overall_group'] = 'tehsil_id';
                $data['report_title'] = 'تحصیل/ٹاؤن رپورٹ';
                break;
            case ROLE_CITY:
                $data['individual_group'] = 'society_id';
                $data['overall_group'] = 'city_id';
                $data['report_title'] = 'شہر رپورٹ';
                break;
            case ROLE_ENTRY:
                $data['individual_group'] = 'society_id';
                $data['overall_group'] = 'society_id';
                $data['report_title'] = 'سوسائٹی رپورٹ';
                break;
        }
        return $data;
    }

    public static function province_list()
    {
        $provinces = Http::get(env('KPI_LINK'), [
            'hl_id' => KPI_PROVINCE,
            'activate' => 1,
        ])->json()['data']['orgHierarchyDetails'];

        return array_column($provinces, 'h_detail', 'id');
    }

    public static function division_list()
    {
        $divisions = Http::get(env('KPI_LINK'), [
            'hl_id' => KPI_DIVISION,
            'activate' => 1,
        ])->json()['data']['orgHierarchyDetails'];

        return array_column($divisions, 'h_detail', 'id');
    }

    public static function district_list()
    {
        $districts = Http::get(env('KPI_LINK'), [
            'hl_id' => KPI_DISTRICT,
            'activate' => 1,
        ])->json()['data']['orgHierarchyDetails'];

        return array_column($districts, 'h_detail', 'id');
    }

    public static function tehsil_list()
    {
        $tehsils = Http::get(env('KPI_LINK'), [
            'hl_id' => KPI_TEHSIL,
            'activate' => 1,
        ])->json()['data']['orgHierarchyDetails'];

        return array_column($tehsils, 'h_detail', 'id');
    }

    public static function city_list()
    {
        $cities = DB::table(CITY_TABLE)->get()->toArray();
        return array_column($cities, 'title', 'id');
    }

    public static function getCurrentAndNextMonthOptions()
    {
        $currentMonth = Carbon::now();
        $nextMonth = Carbon::now()->addMonth();

        return [
            $currentMonth->month => $currentMonth->format('F'),
            $nextMonth->month => $nextMonth->format('F')
        ];
    }

    public static function getYears()
    {
        $currentYear = date('Y');
        return [
            $currentYear,
            $currentYear + 1
        ];
    }

    public static function getCurrentAndPreviousYears()
    {
        $currentYear = date('Y');
        $years = [];

        // Add current year and previous 5 years
        for ($i = 0; $i < 6; $i++) {
            $years[] = $currentYear - $i;
        }

        return $years;
    }
    public static function getCurrentAndNextYears()
    {
        $currentYear = date('Y');
        $years = [];

        // Add current year and next year
        for ($i = 0; $i <= 1; $i++) {
            $years[] = $currentYear + $i;
        }

        return $years;
    }

    public static function getMonths()
    {
        return [
            'January',
            'February',
            'March',
            'April',
            'May',
            'June',
            'July',
            'August',
            'September',
            'October',
            'November',
            'December'
        ];
    }

    /**
     * Get an array of the current month and the next 12 months.
     *
     * @return array
     */
    public static function getMonthOptions($userId = null)
    {
        $months = [];
        $currentMonth = Carbon::now();

        $defaultSelectedMonth = $currentMonth->format('Y-m');

        $userId  = Auth::id();

        $includeLastMonth = false;

        if ($userId) {
            $schedule = \App\Models\ScheduleDelay::where('user_id', $userId)->first();

            if ($schedule) {
                if ($schedule->schedule_delay == 1 && is_null($schedule->deactivated_at)) {
                    // Agar aaj month ka pehla din hai to current month select hoga
                    if ($currentMonth->day == 1) {
                        $defaultSelectedMonth = $currentMonth->format('Y-m'); // October select hoga
                        $includeLastMonth = true; // September bhi list me rahega
                    } else {
                        // warna last month select hoga
                        $defaultSelectedMonth = $currentMonth->copy()->subMonth()->format('Y-m'); // September select hoga
                        $includeLastMonth = true;
                    }
                } else {
                    $defaultSelectedMonth = $currentMonth->format('Y-m');
                }
            }
        }

        // agar delay active hai to last month bhi add karo
        $start = $includeLastMonth ? -1 : 0;

        // generate months
        for ($i = $start; $i < 13; $i++) {
            $month = $currentMonth->copy()->addMonths($i);
            $value = $month->format('Y-m');
            $months[] = [
                'value'    => $value,
                'label'    => $month->format('F Y'),
                'selected' => $value == $defaultSelectedMonth,
            ];
        }

        return $months;
    }







    /**
     * Get an array of dates for a given month.
     *
     * @param string $yearMonth Format: 'YYYY-MM'
     * @return \Illuminate\Support\Collection
     */
    public static function getDatesInMonth($yearMonth)
    {
        $date = Carbon::createFromFormat('Y-m', $yearMonth)->startOfMonth();
        $daysInMonth = $date->daysInMonth;
        $dates = [];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $dates[] = $date->copy()->setDay($day);
        }

        return collect($dates);
    }
}
