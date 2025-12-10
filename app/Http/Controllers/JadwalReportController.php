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
use App\Exports\MonthlySummaryExport;
use Maatwebsite\Excel\Facades\Excel;
use Mpdf\Mpdf;
use App\Exports\JadwalReportExport;
class JadwalReportController extends Controller
{
    protected $kpisApiService;
    protected $baseUrlProfile;
    protected $token;

    public function __construct(KpisApiService $kpisApiService)
    {
        $this->kpisApiService = $kpisApiService;
        $this->baseUrlProfile = env('PROFILE_BASE_URL');
        $this->middleware('permission:monthly-summary-report', ['only' => ['monthlySummaryReport']]);
        $this->middleware('permission:monthly-get-summary-report', ['only' => ['monthlyGetJadwalSummaryReport']]);
        $this->middleware('permission:monthly-summary-excel', ['only' => ['downloadMonthlySummaryExcel']]);
        $this->middleware('permission:monthly-summary-pdf', ['only' => ['downloadMonthlySummaryPdf']]);
        $this->middleware('permission:jadwal-report', ['only' => ['monthlyCreateJadwalreport']]);
        $this->middleware('permission:monthly-get-jadwal-report', ['only' => ['monthlyGetJadwalReport']]);
        $this->middleware('permission:download-jadwal-report-pdf', ['only' => ['downloadJadwalReportPdf']]);
        $this->middleware('permission:download-jadwal-report-excel', ['only' => ['downloadJadwalReportExcel']]);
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

            return view('admin.report.jadwal-report-form', array_merge([
                'years' => $years,
                'months' => $months,
                'users' => $users,
            ], $getUserWiseHierarchyData));
        } catch (\Exception $e) {
            Log::error('Error in FinanceController create method', [
                'message' => $e->getMessage(),
            ]);
            $countries = [];
            return view('admin.report.jadwal-report-form', compact('countries', 'selections'))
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

        // Handle hierarchy_levels properly (might be array or JSON string)
        $hierarchyLevelsInput = $request->hierarchy_levels;
        $hierarchyIds = null;
        if (is_array($hierarchyLevelsInput)) {
            $hierarchyIds = $hierarchyLevelsInput;
        } elseif (is_string($hierarchyLevelsInput)) {
            // Try to decode JSON string
            $decoded = json_decode($hierarchyLevelsInput, true);
            if (is_array($decoded)) {
                $hierarchyIds = $decoded;
            } else {
                // If it's not JSON, treat as single value
                $hierarchyIds = [$hierarchyLevelsInput];
            }
        }

        $departmentId = $request->department_id;
        $lastHierarchyId = !empty($hierarchyIds) ? end($hierarchyIds) : null;

        $query = DB::table('advance_jadwals')
            ->leftJoin('madani_mashwaras', 'advance_jadwals.madni_mashwara_id', '=', 'madani_mashwaras.id')
            ->leftJoin('jadwal_tasks', 'advance_jadwals.task_id', '=', 'jadwal_tasks.id')
            ->select(
                'advance_jadwals.*',
                DB::raw('COALESCE(madani_mashwaras.subject, advance_jadwals.work) as work'),
                'jadwal_tasks.reply_option',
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
        $dates = $this->generateMonthDates($year, $month);
        $groupedResults = $results->groupBy('date');

        // Fetch jadwal submission date
        $submissionQuery = DB::table('jadwal_submission_details')
            ->select('jadwal_type', 'submission_date', 'created_at')
            ->where('year', (int) $year)
            ->where('month', (int) $month);

        if ($levelId) {
            $submissionQuery->where('org_hier_level_id', $levelId);
        }
        if ($countryId) {
            $submissionQuery->where('country_id', $countryId);
        }
        if ($clientId) {
            $submissionQuery->where('client_id', $clientId);
        }
        if ($departmentId) {
            $submissionQuery->where('user_dept_id', $departmentId);
        }
        if ($lastHierarchyId) {
            $submissionQuery->where('hierarchy_detail_id', (int) $lastHierarchyId);
        }

        $jadwal_submission_date = $submissionQuery->get();
        $advance = $jadwal_submission_date->firstWhere('jadwal_type', 1);
        $practical = $jadwal_submission_date->firstWhere('jadwal_type', 2);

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
                    'status' => 'success',
                    'message' => 'Profile fetched successfully',
                    'data' => $json['data'] ?? $json
                ];
            } else {
                $profileApi = [
                    'status' => 'error',
                    'message' => $response->json()['message'] ?? 'Failed fetching profile',
                    'data' => []
                ];
            }
        } catch (\Exception $e) {
            Log::error('Profile API Error', ['error' => $e->getMessage()]);
            $profileApi = [
                'status' => 'error',
                'message' => 'Service unavailable. Please try again later.',
                'data' => []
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
            'advance',
            'practical',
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

    public function downloadJadwalReportPdf(Request $request)
    {
        $year = $request->year;
        $month = $request->month;
        $countryId = $request->pms_country_id;
        $clientId = $request->client_id;
        $levelId = $request->level;
        $hierarchyLevelsInput = $request->hierarchy_levels;

        // Handle hierarchy_levels properly (might be array or JSON string)
        $hierarchyIds = null;
        if (is_array($hierarchyLevelsInput)) {
            $hierarchyIds = $hierarchyLevelsInput;
        } elseif (is_string($hierarchyLevelsInput)) {
            $decoded = json_decode($hierarchyLevelsInput, true);
            if (is_array($decoded)) {
                $hierarchyIds = $decoded;
            } else {
                // If it's not JSON, treat as single value
                $hierarchyIds = [$hierarchyLevelsInput];
            }
        }

        $departmentId = $request->department_id;
        $lastHierarchyId = !empty($hierarchyIds) ? end($hierarchyIds) : null;

        $query = DB::table('advance_jadwals')
            ->leftJoin('madani_mashwaras', 'advance_jadwals.madni_mashwara_id', '=', 'madani_mashwaras.id')
            ->leftJoin('jadwal_tasks', 'advance_jadwals.task_id', '=', 'jadwal_tasks.id')
            ->select(
                'advance_jadwals.*',
                DB::raw('COALESCE(madani_mashwaras.subject, advance_jadwals.work) as work'),
                'jadwal_tasks.reply_option',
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
        $dates = $this->generateMonthDates($year, $month);
        $groupedResults = $results->groupBy('date');

        // Fetch jadwal submission date
        $submissionQuery = DB::table('jadwal_submission_details')
            ->select('jadwal_type', 'submission_date', 'created_at')
            ->where('year', (int) $year)
            ->where('month', (int) $month);

        if ($levelId) {
            $submissionQuery->where('org_hier_level_id', $levelId);
        }
        if ($countryId) {
            $submissionQuery->where('country_id', $countryId);
        }
        if ($clientId) {
            $submissionQuery->where('client_id', $clientId);
        }
        if ($departmentId) {
            $submissionQuery->where('user_dept_id', $departmentId);
        }
        if ($lastHierarchyId) {
            $submissionQuery->where('hierarchy_detail_id', (int) $lastHierarchyId);
        }

        $jadwal_submission_date = $submissionQuery->get();
        $advance = $jadwal_submission_date->firstWhere('jadwal_type', 1);
        $practical = $jadwal_submission_date->firstWhere('jadwal_type', 2);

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
                    'status' => 'success',
                    'message' => 'Profile fetched successfully',
                    'data' => $json['data'] ?? $json
                ];
            } else {
                $profileApi = [
                    'status' => 'error',
                    'message' => $response->json()['message'] ?? 'Failed fetching profile',
                    'data' => []
                ];
            }
        } catch (\Exception $e) {
            Log::error('Profile API Error', ['error' => $e->getMessage()]);
            $profileApi = [
                'status' => 'error',
                'message' => 'Service unavailable. Please try again later.',
                'data' => []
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

        // Render the PDF view to HTML
        $html = view('admin.report.jadwal-report', compact(
            'groupedResults',
            'advance',
            'practical',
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
        $mpdf->SetTitle(session('app_locale', 'ENG') === 'URD' ? 'ماہانہ جدول رپورٹ' : 'Monthly Schedule Report');
        $mpdf->SetAuthor('Jadwal-o-Jaiza System');

        // Write HTML to PDF
        $mpdf->WriteHTML($html);

        // Output the PDF
        return response($mpdf->Output('', 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="jadwal-report-' . $year . '-' . $month . '.pdf"'
        ]);
    }

    public function downloadJadwalReportExcel(Request $request)
    {
        $year = $request->year;
        $month = $request->month;
        $countryId = $request->pms_country_id;
        $clientId = $request->client_id;
        $levelId = $request->level;

        // Handle hierarchy_levels (array or JSON string)
        $hierarchyLevelsInput = $request->hierarchy_levels;
        $hierarchyIds = null;
        if (is_array($hierarchyLevelsInput)) {
            $hierarchyIds = $hierarchyLevelsInput;
        } elseif (is_string($hierarchyLevelsInput)) {
            $decoded = json_decode($hierarchyLevelsInput, true);
            if (is_array($decoded)) {
                $hierarchyIds = $decoded;
            } else {
                $hierarchyIds = [$hierarchyLevelsInput];
            }
        }

        $departmentId = $request->department_id;
        $lastHierarchyId = !empty($hierarchyIds) ? end($hierarchyIds) : null;

        $query = DB::table('advance_jadwals')
            ->leftJoin('madani_mashwaras', 'advance_jadwals.madni_mashwara_id', '=', 'madani_mashwaras.id')
            ->leftJoin('jadwal_tasks', 'advance_jadwals.task_id', '=', 'jadwal_tasks.id')
            ->select(
                'advance_jadwals.*',
                DB::raw('COALESCE(madani_mashwaras.subject, advance_jadwals.work) as work'),
                'jadwal_tasks.reply_option'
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
        $dates = $this->generateMonthDates($year, $month);
        $groupedResults = $results->groupBy('date');

        // Jadwal submission dates
        $submissionQuery = DB::table('jadwal_submission_details')
            ->select('jadwal_type', 'submission_date', 'created_at')
            ->where('year', (int) $year)
            ->where('month', (int) $month);

        if ($levelId)
            $submissionQuery->where('org_hier_level_id', $levelId);
        if ($countryId)
            $submissionQuery->where('country_id', $countryId);
        if ($clientId)
            $submissionQuery->where('client_id', $clientId);
        if ($departmentId)
            $submissionQuery->where('user_dept_id', $departmentId);
        if ($lastHierarchyId)
            $submissionQuery->where('hierarchy_detail_id', (int) $lastHierarchyId);

        $jadwal_submission_date = $submissionQuery->get();
        $advance = $jadwal_submission_date->firstWhere('jadwal_type', 1);
        $practical = $jadwal_submission_date->firstWhere('jadwal_type', 2);

        // Profile API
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
                    'status' => 'success',
                    'message' => 'Profile fetched successfully',
                    'data' => $json['data'] ?? $json
                ];
            } else {
                $profileApi = [
                    'status' => 'error',
                    'message' => $response->json()['message'] ?? 'Failed fetching profile',
                    'data' => []
                ];
            }
        } catch (\Exception $e) {
            Log::error('Profile API Error', ['error' => $e->getMessage()]);
            $profileApi = ['status' => 'error', 'message' => 'Service unavailable.', 'data' => []];
        }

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

        $data = compact(
            'groupedResults',
            'advance',
            'practical',
            'dates',
            'year',
            'month',
            'begTime',
            'endTime',
            'workTime',
            'isEmployee',
            'phoneNumber',
            'userName',
            'userUrduName',
            'fatherName',
            'userUrduFatherName'
        );

        $fileName = session('app_locale', 'ENG') === 'URD'
            ? "ماہانہ_جدول_رپورٹ_{$year}_{$month}.xlsx"
            : "Monthly_Jadwal_Report_{$year}_{$month}.xlsx";
        return Excel::download(new JadwalReportExport($data), $fileName);
    }

    public function monthlySummaryReport()
    {
        try {
            $years = Helper::getYears();
            $months = Helper::getMonths();
            $users = User::all();

            $getUserWiseHierarchyData = CommonHelper::getUserWiseHierarchyData($this->kpisApiService);

            return view('admin.report.monthly-jadwalSummary', array_merge([
                'years' => $years,
                'months' => $months,
                'users' => $users,
            ], $getUserWiseHierarchyData));
        } catch (\Exception $e) {
            Log::error('Error in monthly Summary Report', [
                'message' => $e->getMessage(),
            ]);
            $countries = [];
            return view('admin.report.monthly-jadwalSummary', compact('countries', 'selections'))
                ->with('error', 'Failed to fetch data: ' . $e->getMessage());
        }
    }
    public function monthlyGetJadwalSummaryReport(Request $request,$returnDataOnly = false)
    {
        
        $year = $request->year;
        $month = $request->month;
        $countryId = $request->pms_country_id;
        $clientId = $request->client_id;
        $levelId = $request->level;
        $role_selection = $request->role_selection;
        $hierarchyIds = $request->hierarchy_levels;
        $lastHierarchyId = !empty($hierarchyIds) ? end($hierarchyIds) : null;
        $department_id = $request->department_id;
        $isRukneShura = false; // optional, if needed
        $responseClients = app()->call(
            'App\Http\Controllers\HierarchyController@getCountryClients',
            [
                'request' => request()->merge([
                    'countryId' => $countryId,
                    'isRukneShura' => $isRukneShura
                ])
            ]
        );
        $responseData = json_decode($responseClients->getContent(), true);
        $clientName = null;
        // Check if response is successful and contains the client id
        if (!empty($responseData['success']) && !empty($responseData['data'][$clientId])) {
            $clientName = $responseData['data'][$clientId];
        }
        $monthName = date("F", mktime(0, 0, 0, $month, 1)); 
        $report_submision_data = DB::table('jadwal_submission_numbers as jsn')
            ->leftJoin('jadwal_submission_number_points as jsnp', function ($join) {
                $join->on('jsnp.submission_id', '=', 'jsn.id')
                    ->where('jsnp.status', '=', '1');
            })
            ->leftJoin('jadwal_submission_details as jsd', function ($join) use ($countryId,$clientId,$department_id,$year, $month, $lastHierarchyId) {
                $join->on('jsd.jadwal_type', '=', 'jsn.jadwal_type')
                    ->where('jsd.country_id', '=', $countryId)
                    ->where('jsd.client_id', '=', $clientId)
                    ->where('jsd.user_dept_id', '=', $department_id)
                    ->where('jsd.hierarchy_detail_id', '=', $lastHierarchyId)
                    ->where(function ($q) use ($year) {
                        $q->where('jsd.year', '=', $year)
                            ->orWhereNull('jsd.year');
                    })
                    ->where(function ($q) use ($month) {
                        $q->where('jsd.month', '=', $month)
                            ->orWhereNull('jsd.month');
                    });
            })
            ->whereIn('jsn.jadwal_type', [1, 2])
            ->where('jsn.is_latest', 1)
            ->where('jsn.pms_country_id', $countryId)
            ->where('jsn.client_id', $clientId)
            ->when(!is_null($role_selection), function ($q) use ($role_selection) {
                $q->where('jsn.role_selection', $role_selection);
            })
            ->where('jsn.level', $levelId)
            ->when(!is_null($department_id), function ($q) use ($department_id) {
                $q->where('jsn.department_id', $department_id);
            })
            ->select(
                'jsn.id as submission_id',
                'jsn.jadwal_type',
                'jsd.year',
                'jsd.month',
                'jsnp.day_from',
                'jsnp.day_to',
                'jsnp.number_obtain as total_number',
                'jsd.created_by as user_id',
                'jsd.numbers as user_number',
                'jsd.submission_date'
            )
            ->orderBy('jsn.jadwal_type')
            ->orderBy('jsd.year')
            ->orderBy('jsd.month')
            ->orderBy('jsnp.day_from')
            ->get();

        $startDate = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-01";
        $endDate = date('Y-m-d', strtotime("$startDate +1 month"));
        DB::enableQueryLog();
        $taskReport = DB::table('jadwal_assigns as ja')
            ->join('jadwal_works as jw', 'ja.jadwal_id', '=', 'jw.jadwal_id')
            ->join('jadwal_tasks as jt', 'jw.jadwal_task_id', '=', 'jt.id')
            ->leftJoin('advance_jadwals as aj', function ($join) use ($countryId, $clientId, $department_id, $levelId, $lastHierarchyId, $startDate, $endDate) {
                $join->on('aj.task_id', '=', 'jt.id')
                    ->where('aj.hierarchy_details', $lastHierarchyId)
                    ->where('aj.country_id', $countryId)
                    ->where('aj.client_id', $clientId)
                    ->where('aj.org_hier_level_id', $levelId)
                    ->when(!is_null($department_id), function ($q) use ($department_id) {
                        $q->whereIn('aj.user_dept_id', (array) $department_id);
                    })
                    ->whereBetween('aj.date', [$startDate, $endDate]);
            })
            ->leftJoin('task_update_counts as tuc', function ($join) use ($year, $month, $countryId, $clientId, $lastHierarchyId, $department_id, $levelId) {
                $monthStr = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT);
                $join->on('tuc.task_id', '=', 'jt.id')
                    ->where('tuc.month', $monthStr)
                    ->where('tuc.country_id', $countryId)
                    ->where('tuc.client_id', $clientId)
                    ->where('tuc.org_hier_level_id', $levelId)
                    ->where('tuc.hierarchy_details', $lastHierarchyId)
                    ->when(!is_null($department_id), function ($q) use ($department_id) {
                        $q->whereIn('tuc.user_dept_id', (array) $department_id);
                    });
            })
            ->where('ja.pms_country_id', $countryId)
            ->where('ja.client_id', $clientId)
            ->where('ja.level', $levelId)
            ->where('ja.is_latest', 0)
            ->whereRaw("JSON_CONTAINS(ja.hierarchy_detail_id, '\"$lastHierarchyId\"')")
            // ->where('ja.role_selection', $role_selection)
            ->when(!is_null($role_selection), function ($q) use ($role_selection) {
                $q->where('ja.role_selection', $role_selection);
            })
            ->when(!is_null($department_id), function ($q) use ($department_id) {
                $q->whereIn('ja.department_id', (array) $department_id);
            })
            ->select(
                'jt.id as task_id',
                'jt.heading',
                'jt.reply_option',
                'jt.numbering_formula',
                'jt.target',
                DB::raw('COALESCE(COUNT(aj.id), 0) as advance_jadwal_count'),
                DB::raw('COALESCE(SUM(CASE WHEN aj.is_practical = 1 THEN aj.reply_value ELSE 0 END), 0) as performance'),
                DB::raw('COALESCE(SUM(CASE WHEN JSON_EXTRACT(aj.comparison_data,"$.total") IS NOT NULL 
                THEN CAST(JSON_UNQUOTE(JSON_EXTRACT(aj.comparison_data,"$.total")) AS DECIMAL(10,0)) 
                ELSE 0 END),0) as target_comparison_feild'),
                DB::raw('COALESCE(SUM(tuc.count),0) as task_change')
            )
            ->groupBy('jt.id', 'jt.heading', 'jt.reply_option', 'jt.numbering_formula', 'jt.target')
            ->orderBy('jt.id')
            ->get();
        // dd(DB::getQueryLog());    
        $taskIds = $taskReport->pluck('task_id')->toArray();
        $taskPoints = DB::table('task_point_settings')
            ->whereIn('jadwal_task_id', $taskIds)
            ->orderBy('start')
            ->get()
            ->groupBy('jadwal_task_id');
        $taskMaxNumbers = DB::table('task_point_settings')
            ->whereIn('jadwal_task_id', $taskIds)
            ->where('status', 1)
            ->pluck('number_obtain', 'jadwal_task_id');

        foreach ($taskReport as $task) {
            $key = (string) $task->task_id;
            $taskRanges = $taskPoints[$key] ?? collect();
            $task->task_total_number = $taskMaxNumbers[$key] ?? 0;
            $performance = (float) $task->performance;
            $target = (float) $task->target_comparison_feild;
            if ($task->numbering_formula == 1) {
                $rawValue = $target > 0 ? ($performance / $target) * 100 : 0;
            } else {
                $rawValue = $performance;
            }
            // Match range
            $userNumber = 0;
            $matched = false;

            foreach ($taskRanges as $range) {
                if ($rawValue >= $range->start && $rawValue <= $range->end) {
                    $userNumber = $range->number_obtain;
                    $matched = true;
                    break;
                }
            }
            if (!$matched && $taskRanges->count() > 0) {
                $lastRange = $taskRanges->sortByDesc('end')->first();
                if ($rawValue > $lastRange->end) {
                    $userNumber = $lastRange->number_obtain;
                }
            }
            $task->calculated_value = round($rawValue, 2);
            $task->user_obtain_number = $userNumber;
        }
        if ($returnDataOnly) {
            // Return data array instead of view
            return [
                'report_submision_data' => $report_submision_data,
                'taskReport' => $taskReport,
                'clientName' => $clientName,
                'monthName' => $monthName,
                'year'  => $year,
            ];
        }
    
        return view('admin.report.result-monthlyJadwalSummary', [
            'report_submision_data' => $report_submision_data,
            'taskReport' => $taskReport,
            'clientName' => $clientName,
            'monthName' => $monthName,
            'year'  => $year,
            'view_type' => 'web'    
        ]);
    }
    public function downloadMonthlySummaryExcel(Request $request)
    {
        $reportData = $this->monthlyGetJadwalSummaryReport($request, true);

        return Excel::download(
            new MonthlySummaryExport($reportData),
            'monthly_summary_'.$request->year.'_'.$request->month.'.xlsx'
        );
    }
    public function downloadMonthlySummaryPdf(Request $request)
    {
        $reportData = $this->monthlyGetJadwalSummaryReport($request, true);
        $html = view('admin.report.result-monthlyJadwalSummary', [
            'report_submision_data' => $reportData['report_submision_data'],
            'taskReport' => $reportData['taskReport'],
            'clientName' => $reportData['clientName'],
            'monthName' => $reportData['monthName'],
            'year'  => $reportData['year'],
            'view_type' => 'pdf' 
        ])->render();
        try {
            $mpdf = new Mpdf([
                'mode' => 'utf-8',
                'format' => 'A4-L',
                'default_font_size' => 12,
                'dpi' => 96,
                'img_dpi' => 96,
                'shrink_tables_to_fit' => 0,
                'margin_left' => 0,
                'margin_right' => 0,
                'margin_top' => 0,
                'margin_bottom' => 0,
                'autoLangToFont' => true,
                'autoScriptToLang' => true,
                'default_font' => 'Alvi Nastaleeq',
            ]);
            $mpdf->SetDisplayMode('fullpage'); 
            if (session('app_locale') === 'URD') {
                $mpdf->SetDirectionality('rtl');
            }
            $mpdf->WriteHTML($html);
            return $mpdf->Output('monthly_summary_'.$request->year.'_'.$request->month.'.pdf', 'D');
        } catch (\Mpdf\MpdfException $e) {
            dd($e->getMessage());
        }
    }
    public function monthlyDeptSummaryReport()
    {
        try {
            $years = Helper::getYears();
            $months = Helper::getMonths();
            $users = User::all();
            // dd(session()->all());
            $getShuraWiseHierarchyData = CommonHelper::getShuraWiseHierarchyData($this->kpisApiService);

            return view('admin.shura-report.monthly-jadwalSummary', array_merge([
                'years' => $years,
                'months' => $months,
                'users' => $users,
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
