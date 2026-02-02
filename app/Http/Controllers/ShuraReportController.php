<?php

namespace App\Http\Controllers;
use App\Exports\ShuraJadwalReportExport;
use Mpdf\Mpdf;
use App\Helpers\Helper;
use Illuminate\Http\Request;
use App\Helpers\CommonHelper;
use App\Services\KpisApiService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Maatwebsite\Excel\Facades\Excel;

class ShuraReportController extends Controller
{
    protected $kpisApiService;
    protected $baseUrlProfile;
    protected $token;

    public function __construct(KpisApiService $kpisApiService)
    {
        $this->kpisApiService = $kpisApiService;
        $this->baseUrlProfile = env('PROFILE_BASE_URL');
        $this->middleware('permission:shura-dept-jadwal-report', ['only' => ['shuraDeptJadwalReportForm']]);
        $this->middleware('permission:shura-jadwal-report', ['only' => ['shuraJadwalReportForm']]);
        $this->middleware('permission:generate-shura-jadwal-report', ['only' => ['generateShuraJadwalReport']]);
        $this->middleware('permission:download-shura-jadwal-report-pdf', ['only' => ['downloadShuraJadwalReportPdf']]);
        $this->middleware('permission:download-shura-jadwal-report-excel', ['only' => ['downloadShuraJadwalReportExcel']]);
        $this->middleware('permission:shura-dept-monthly-summary', ['only' => ['shuraDeptMonthlySummary']]);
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
            'year' => $hy,
            'month' => $hm,
            'day' => $hd
        ];
    }

    public function shuraDeptJadwalReportForm()
    {
        try {
            $years = Helper::getYears();
            $months = Helper::getMonths();

            $getShuraWiseHierarchyData = CommonHelper::getShuraWiseHierarchyData($this->kpisApiService);

            return view('admin.shura-report.shura-dept-jadwal-report-form', array_merge([
                'years' => $years,
                'months' => $months,
            ], $getShuraWiseHierarchyData));
        } catch (\Exception $e) {
            Log::error('Error in JadwalReportController create method', [
                'message' => $e->getMessage(),
            ]);
            return back()->with('error', 'Failed to fetch data: ' . $e->getMessage());
        }
    }
    public function shuraJadwalReportForm()
    {
        $years = Helper::getYears();
        $months = Helper::getMonths();
        return view('admin.shura-report.shura-jadwal-report-form', array_merge([
            'years' => $years,
            'months' => $months,
        ]));
    }

    // Function to fetch user profile
    private function fetchUserProfile(Request $request)
    {
        $profileApi = [
            'status' => 'error',
            'message' => 'Service unavailable',
            'data' => []
        ];

        try {
            $params = [];

            // Priority: request se keycloakId > Auth user ka keycloak_id
            if ($request->filled('keycloakId')) {
                $params['keycloakId'] = $request->keycloakId;
            } elseif (Auth::check() && Auth::user()->keycloak_id) {
                $params['keycloakId'] = Auth::user()->keycloak_id;
            } else {
                return $profileApi; // No keycloak ID available
            }

            $response = Http::withToken($this->token)
                ->get(env('PROFILE_BASE_URL') . 'get_profile', $params);

            if ($response->successful()) {
                $json = $response->json();
                $profileApi = [
                    'status' => 'success',
                    'message' => 'Profile fetched successfully',
                    'data' => $json['data'] ?? $json
                ];
            } else {
                $profileApi['message'] = $response->json()['message'] ?? 'Failed fetching profile';
            }
        } catch (\Exception $e) {
            Log::error('Profile API Error', ['error' => $e->getMessage()]);
            $profileApi['message'] = 'Service unavailable. Please try again later.';
        }

        return $profileApi;
    }
    public function generateShuraJadwalReport(Request $request)
    {
        $user_id = session('user_role_levels')['user_id'] ?? null;
        $role_id = session('user_role_levels')['role_id'] ?? null;
        $year = $request->year;
        $month = $request->month;

        $records = DB::table('advance_jadwals')
            ->leftJoin('jadwal_tasks', 'advance_jadwals.task_id', '=', 'jadwal_tasks.id')
            ->select(
                'advance_jadwals.*',
                'jadwal_tasks.reply_option',
                'jadwal_tasks.pms_country_id',
                'jadwal_tasks.client_id',
                'jadwal_tasks.level',
                'jadwal_tasks.meeting_type'
            )
            ->where('advance_jadwals.user_id', $user_id)
            ->where('advance_jadwals.role_id', $role_id)
            ->whereYear('advance_jadwals.date', (int) $year)
            ->whereMonth('advance_jadwals.date', (int) $month)
            ->get();

        $enrichedResults = $this->enrichReportData($records);
        dd($enrichedResults);

        $dates = $this->generateMonthDates($year, $month);
        $groupedResults = $enrichedResults->groupBy('date');

        $profileApi = $this->fetchUserProfile($request);

        // Extract profile data into simpler variables
        $userProfile = $profileApi['data']['user_profile'] ?? [];
        $phoneNumber = $profileApi['data']['phone'] ?? null;
        $userName = $profileApi['data']['name'] ?? null;
        $userUrduName = $profileApi['data']['urduName'] ?? null;
        $fatherName = $profileApi['data']['fatherName'] ?? null;
        $userUrduFatherName = $profileApi['data']['urduFatherName'] ?? null;

        return view('admin.shura-report.shura-jadwal-report', compact(
            'groupedResults',
            'dates',
            'year',
            'month',
            'profileApi',
            'phoneNumber',
            'userName',
            'userUrduName',
            'fatherName',
            'userUrduFatherName'
        ));
    }

    public function downloadShuraJadwalReportPdf(Request $request)
    {
        $user_id = session('user_role_levels')['user_id'] ?? null;
        $role_id = session('user_role_levels')['role_id'] ?? null;
        $year = $request->year;
        $month = $request->month;

        $records = DB::table('advance_jadwals')
            ->leftJoin('jadwal_tasks', 'advance_jadwals.task_id', '=', 'jadwal_tasks.id')
            ->select(
                'advance_jadwals.*',
                'jadwal_tasks.reply_option',
                'jadwal_tasks.pms_country_id',
                'jadwal_tasks.client_id',
                'jadwal_tasks.level',
                'jadwal_tasks.meeting_type'
            )
            ->where('advance_jadwals.user_id', $user_id)
            ->where('advance_jadwals.role_id', $role_id)
            ->whereYear('advance_jadwals.date', (int) $year)
            ->whereMonth('advance_jadwals.date', (int) $month)
            ->get();

        $enrichedResults = $this->enrichReportData($records);
        $dates = $this->generateMonthDates($year, $month);
        $groupedResults = $enrichedResults->groupBy('date');

        $profileApi = $this->fetchUserProfile($request);

        // Extract profile data into simpler variables
        $userProfile = $profileApi['data']['user_profile'] ?? [];
        $phoneNumber = $profileApi['data']['phone'] ?? null;
        $userName = $profileApi['data']['name'] ?? null;
        $userUrduName = $profileApi['data']['urduName'] ?? null;
        $fatherName = $profileApi['data']['fatherName'] ?? null;
        $userUrduFatherName = $profileApi['data']['urduFatherName'] ?? null;

        // Render the PDF view to HTML
        $html = view('admin.shura-report.shura-jadwal-report', compact(
            'groupedResults',
            'dates',
            'year',
            'month',
            'profileApi',
            'phoneNumber',
            'userName',
            'userUrduName',
            'fatherName',
            'userUrduFatherName'
        ))->render();

        // Generate PDF using mPDF with proper Urdu font support
         $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'margin_left' => 5,
            'margin_right' => 5,
            'margin_top' => 5,
            'margin_bottom' => 5,
            'autoLangToFont' => true,
            'autoScriptToLang' => true,
            'unicode' => true,
            'useSubstitutions' => true,
            'default_font' => 'Alvi Nastaleeq'
        ]);

        // Add custom fonts for Urdu text
        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;

        // Set document metadata
        $mpdf->SetTitle(session('app_locale', 'ENG') === 'URD' ? 'ماہانہ شوریٰ جدول رپورٹ' : 'Monthly Shura Schedule Report');
        $mpdf->SetAuthor('Jadwal-o-Jaiza System');

        // Write HTML to PDF
        $mpdf->WriteHTML($html);

        // Output the PDF
        return response($mpdf->Output('', 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="Monthly_Shura_Schedule_Report_' . $year . '-' . $month . '.pdf"'
        ]);
    }

    public function downloadShuraJadwalReportExcel(Request $request)
    {
        $user_id = session('user_role_levels')['user_id'] ?? null;
        $role_id = session('user_role_levels')['role_id'] ?? null;
        $year = $request->year;
        $month = $request->month;

        $records = DB::table('advance_jadwals')
            ->leftJoin('jadwal_tasks', 'advance_jadwals.task_id', '=', 'jadwal_tasks.id')
            ->select(
                'advance_jadwals.*',
                'jadwal_tasks.reply_option',
                'jadwal_tasks.pms_country_id',
                'jadwal_tasks.client_id',
                'jadwal_tasks.level',
                'jadwal_tasks.meeting_type'
            )
            ->where('advance_jadwals.user_id', $user_id)
            ->where('advance_jadwals.role_id', $role_id)
            ->whereYear('advance_jadwals.date', (int) $year)
            ->whereMonth('advance_jadwals.date', (int) $month)
            ->get();

        $enrichedResults = $this->enrichReportData($records);
        $dates = $this->generateMonthDates($year, $month);
        $groupedResults = $enrichedResults->groupBy('date');

        $profileApi = $this->fetchUserProfile($request);

        // Extract profile data into simpler variables
        $userProfile = $profileApi['data']['user_profile'] ?? [];
        $phoneNumber = $profileApi['data']['phone'] ?? null;
        $userName = $profileApi['data']['name'] ?? null;
        $userUrduName = $profileApi['data']['urduName'] ?? null;
        $fatherName = $profileApi['data']['fatherName'] ?? null;
        $userUrduFatherName = $profileApi['data']['urduFatherName'] ?? null;

        $data = compact(
            'groupedResults',
            'dates',
            'year',
            'month',
            'phoneNumber',
            'userName',
            'userUrduName',
            'fatherName',
            'userUrduFatherName'
        );

        $fileName = session('app_locale', 'ENG') === 'URD' ? "ماہانہ_شوریٰ_جدول_رپورٹ_{$year}_{$month}.xlsx" : "Monthly_Shura_Schedule_Report_{$year}_{$month}.xlsx";
        return Excel::download(new ShuraJadwalReportExport($data), $fileName);
    }

    private function enrichReportData($records)
    {
        
        $hierarchyCache = [];
        $departmentCache = [];

        return collect($records)->map(function ($item) use (&$hierarchyCache, &$departmentCache) {
            
            // ───────────── Hierarchy Detail ─────────────
            if (!empty($item->task_selected_hd_id) && !empty($item->pms_country_id) && !empty($item->level) && ($item->meeting_type ?? 0) == 1) {
                $cacheKey = "{$item->pms_country_id}_{$item->level}_{$item->client_id}";

                if (!isset($hierarchyCache[$cacheKey])) {
                    $resp = $this->kpisApiService->getOrgHierDetail([
                        'hl_id' => $item->level,
                        'client_id' => $item->client_id,
                        'countryId' => $item->pms_country_id
                    ]);
                    $hierarchyCache[$cacheKey] = $resp['status'] === 'success' ? $resp['data']['orgHierarchyDetails'] ?? [] : [];
                }

                $item->hierarchy_detail_name = collect($hierarchyCache[$cacheKey])
                    ->firstWhere('id', $item->task_selected_hd_id)['h_detail'] ?? null;
            } else {
                $item->hierarchy_detail_name = null;
            }

            // ───────────── Department Name ─────────────
            if (!empty($item->task_dept_id) && !empty($item->client_id) && ($item->meeting_type ?? 0) == 1) {
                if (!isset($departmentCache[$item->client_id])) {
                    $resp = $this->kpisApiService->getClientDepartments($item->client_id);
                    $departmentCache[$item->client_id] = $resp['status'] === 'success' ? $resp['data']['data']['clientDepartments'] ?? [] : [];
                }

                $item->department_name = collect($departmentCache[$item->client_id])
                    ->first(function ($dept) use ($item) {
                        return isset($dept['department']['id']) && $dept['department']['id'] == $item->task_dept_id;
                    })['department']['dept_name'] ?? null;
            } else {
                $item->department_name = null;
            }

            return $item;
        });
    }
    public function shuraDeptMonthlySummary()
    {
        try {
            $years = Helper::getYears();
            $months = Helper::getMonths();
            $getShuraWiseHierarchyData = CommonHelper::getShuraWiseHierarchyData($this->kpisApiService);
            return view('admin.shura-report.monthly-jadwalSummary', array_merge([
                'years' => $years,
                'months' => $months
            ], $getShuraWiseHierarchyData));
        } catch (\Exception $e) {
            Log::error('Error in monthly Summary Report', [
                'message' => $e->getMessage(),
            ]);
            $countries = [];
            return view('admin.shura-report.monthly-jadwalSummary', compact('countries', 'selections'))
                ->with('error', 'Failed to fetch data: ' . $e->getMessage());
        }
    }
}
