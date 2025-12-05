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
use App\Exports\JadwalReportExport;
use Maatwebsite\Excel\Facades\Excel;
class JadwalReportController extends Controller
{
    protected $kpisApiService;
    protected $baseUrlProfile;
    protected $token;

    public function __construct(KpisApiService $kpisApiService)
    {
        $this->kpisApiService = $kpisApiService;
        $this->baseUrlProfile = env('PROFILE_BASE_URL');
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
    
}
