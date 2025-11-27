<?php

namespace App\Http\Controllers;

use App\Helpers\CommonHelper;
use App\Helpers\Helper;
use App\Models\AdvanceJadwal;
use App\Models\User;
use App\Services\KpisApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class JadwalReportController extends Controller
{
    protected $kpisApiService;
    protected $baseUrlProfile;
    protected $token;

    public function __construct(KpisApiService $kpisApiService)
    {
        $this->kpisApiService = $kpisApiService;
        $this->baseUrlProfile = env('PROFILE_BASE_URL');
        // $this->middleware('permission:jadwal-list', ['only' => ['index']]);

    }

    // Function to generate all dates for a given month with day names
    private function generateMonthDates($year, $month)
    {
        $dates = [];
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $dateString = sprintf('%04d-%02d-%02d', $year, $month, $day);
            $timestamp = strtotime($dateString);
            $dayName = date('l', $timestamp); // English day name
            $urduDayName = $this->getUrduDayName($dayName);

            // Generate Islamic date and extract just the day
            $hijriDate = $this->gregorianToHijri($year, $month, $day);
            $islamicDay = $hijriDate['day'];

            $dates[] = [
                'gregorian_date' => $dateString,
                'day_name' => $dayName,
                'urdu_day_name' => $urduDayName,
                'islamic_day' => $islamicDay
            ];
        }

        return $dates;
    }

    // Function to get Urdu day names
    private function getUrduDayName($englishDay)
    {
        $urduDays = [
            'Monday' => 'پیر',
            'Tuesday' => 'منگل',
            'Wednesday' => 'بدھ',
            'Thursday' => 'جمعرات',
            'Friday' => 'جمعہ',
            'Saturday' => 'ہفتہ',
            'Sunday' => 'اتوار'
        ];

        return $urduDays[$englishDay] ?? $englishDay;
    }

    private function gregorianToHijri($gy, $gm, $gd)
    {
        $jd = gregoriantojd($gm, $gd, $gy); // built-in PHP function

        // Convert Julian Day to Hijri
        $l = $jd - 1948440 + 10632;
        $n = intval(($l - 1) / 10631);
        $l = $l - 10631 * $n + 354;

        $j = intval((10985 - $l) / 5316) * intval((50 * $l) / 17719)
            + intval($l / 5670) * intval((43 * $l) / 15238);

        $l = $l - intval((30 - $j) / 15) * intval((17719 * $j) / 50)
            - intval($j / 16) * intval((15238 * $j) / 43) + 29;

        $hm = intval((24 * $l) / 709);
        $hd = $l - intval((709 * $hm) / 24);
        $hy = 30 * $n + $j - 30;

        return [
            'year'  => $hy,
            'month' => $hm,
            'day'   => $hd
        ];
    }

    public function monthlyCreateJadwalreport()
    {
        try {
            $years = Helper::getYears();
            $months = Helper::getMonths();
            $users = User::all();

            $getUserWiseHierarchyData = CommonHelper::getUserWiseHierarchyData($this->kpisApiService);

            return view('admin.report.monthly-jadwalreport', array_merge([
                'years' => $years,
                'months' => $months,
                'users' => $users,
            ], $getUserWiseHierarchyData));
        } catch (\Exception $e) {
            Log::error('Error in FinanceController create method', [
                'message' => $e->getMessage(),
            ]);
            $countries = [];
            return view('admin.report.monthly-jadwalreport', compact('countries', 'selections'))
                ->with('error', 'Failed to fetch data: ' . $e->getMessage());
        }
    }

    public function monthlyGetJadwalReport(Request $request)
    {
        $year = $request->year;
        $month = $request->month;
        $countryId = $request->pms_country_id;
        $clientId = $request->client_id;
        $levelId = $request->level;
        $hierarchyIds = $request->hierarchy_levels;
        $departmentId = $request->department_id;
        $lastHierarchyId = !empty($hierarchyIds) ? end($hierarchyIds) : null;

        $query = DB::table('advance_jadwals')
            ->leftJoin('madani_mashwaras', 'advance_jadwals.madni_mashwara_id', '=', 'madani_mashwaras.id')
            ->leftJoin('jadwal_tasks', 'advance_jadwals.task_id', '=', 'jadwal_tasks.id')
            ->leftJoin('jadwal_submission_details', function ($join) use ($year, $month) {
                $join->on('advance_jadwals.user_id', '=', 'jadwal_submission_details.created_by')
                    ->on('advance_jadwals.org_hier_level_id', '=', 'jadwal_submission_details.org_hier_level_id')
                    ->on('advance_jadwals.hierarchy_details', '=', 'jadwal_submission_details.hierarchy_detail_id')
                    ->where('jadwal_submission_details.year', '=', $year)
                    ->where('jadwal_submission_details.month', '=', $month);

            if (!empty($countryId)) {
                $join->where(function ($q) use ($countryId) {
                    $q->where('jadwal_submission_details.country_id', $countryId)
                        ->orWhereRaw("JSON_CONTAINS(jadwal_submission_details.country_id, '\"$countryId\"')");
                });
            }

            if (!empty($clientId)) {
                $join->where(function ($q) use ($clientId) {
                    $q->where('jadwal_submission_details.client_id', $clientId)
                        ->orWhereRaw("JSON_CONTAINS(jadwal_submission_details.client_id, '\"$clientId\"')");
                });
            }

            if (!empty($departmentId)) {
                $join->where(function ($q) use ($departmentId) {
                    $q->where('jadwal_submission_details.user_dept_id', $departmentId)
                        ->orWhereRaw("JSON_CONTAINS(jadwal_submission_details.user_dept_id, '\"$departmentId\"')");
                });
            }
                    
            })
            ->select(
                'advance_jadwals.*',
                DB::raw('COALESCE(madani_mashwaras.subject, advance_jadwals.work) as work'),
                'jadwal_tasks.reply_option',
            'jadwal_submission_details.jadwal_type',
                'jadwal_submission_details.submission_date'
            )
            ->where('advance_jadwals.user_id', Auth::id())
            ->where(function ($q) use ($levelId) {
                $q->where('advance_jadwals.org_hier_level_id', $levelId)
                    ->orWhereNull('advance_jadwals.org_hier_level_id');
            })
            ->whereYear('advance_jadwals.date', (int) $year)
            ->whereMonth('advance_jadwals.date', (int) $month);

        if ($countryId) {
            $query->where(function ($q) use ($countryId) {
                $q->where('advance_jadwals.country_id', $countryId)
                    ->orWhereRaw("JSON_CONTAINS(advance_jadwals.country_id, '\"$countryId\"')");
            });
        }

        if ($clientId) {
            $query->where(function ($q) use ($clientId) {
                $q->where('advance_jadwals.client_id', $clientId)
                    ->orWhereRaw("JSON_CONTAINS(advance_jadwals.client_id, '\"$clientId\"')");
            });
        }

        if ($departmentId) {
            $query->where(function ($q) use ($departmentId) {
                $q->where('advance_jadwals.user_dept_id', $departmentId)
                    ->orWhereRaw("JSON_CONTAINS(advance_jadwals.user_dept_id, '\"$departmentId\"')");
            });
        }

        if ($lastHierarchyId) {
            $query->where(function ($q) use ($lastHierarchyId) {
                $q->where('advance_jadwals.hierarchy_details', (int) $lastHierarchyId)
                    ->orWhereNull('advance_jadwals.hierarchy_details');
            });
        }

        $results = $query->get();
        // dd($results);
        // Generate month dates
        $dates = $this->generateMonthDates($year, $month);
        // Group by date
        $groupedResults = $results->groupBy('date');

        
        // Profile API fetch
        $profileApi = [];
        try {
            $params = [];

            if ($request->keycloakId) {
                $params['keycloakId'] = $request->keycloakId;
            }

            if (!isset($params['keycloakId']) && Auth::user()->keycloak_id) {
                $params['keycloakId'] = Auth::user()->keycloak_id;
            }

            $response = Http::withToken($this->token)
                ->get(env('PROFILE_BASE_URL') . 'get_profile', $params);

            if ($response->successful()) {
                $json = $response->json();
                $profileApi = [
                    'status'  => 'success',
                    'message' => 'Profile fetched successfully',
                    'data'    => $json['data'] ?? $json
                ];
            } else {
                $profileApi = [
                    'status'  => 'error',
                    'message' => $response->json()['message'] ?? 'Failed fetching profile',
                    'data'    => []
                ];
            }
        } catch (\Exception $e) {
            Log::error('Profile API Error', ['error' => $e->getMessage()]);
            $profileApi = [
                'status'  => 'error',
                'message' => 'Service unavailable. Please try again later.',
                'data'    => []
            ];
        }

        // Extract profile data into simpler variables
        $userProfile = $profileApi['data']['user_profile'] ?? [];
        $begTime = $userProfile['begTime'] ?? null;
        $endTime = $userProfile['endTime'] ?? null;
        $workTime = $userProfile['time'] ?? null;
        $isEmployee = $userProfile['employee_at_dawateislami'] ?? null;
        $phoneNumber = $profileApi['data']['phone'] ?? null;
        $userName = $profileApi['data']['name'] ?? null;
        $userUrduName = $profileApi['data']['urduName'] ?? null;
        $fatherName = $profileApi['data']['fatherName'] ?? null;
        $userUrduFatherName = $profileApi['data']['urduFatherName'] ?? null;

        return view('admin.report.jadwal-report', compact(
            'groupedResults',
            'dates',
            'year',
            'month',
            'profileApi',
            'begTime',
            'endTime',
            'workTime',
            'isEmployee',
            'phoneNumber',
            'userName',
            'userUrduName',
            'fatherName',
            'userUrduFatherName'
        ));
    }

    
}
