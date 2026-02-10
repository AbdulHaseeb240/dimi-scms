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
use App\Exports\JadwalReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Mpdf\Mpdf;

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

    private function getPlacementProfileData(Request $request)
    {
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
        $lastHierarchyId = !empty($hierarchyIds) ? end($hierarchyIds) : null;
        $params = [
            'client_id'     => $request->client_id,
            'org_level_id'  => $request->level,
            'org_detail_id' => $lastHierarchyId,
            'dept_id'       => $request->department_id,
            // 'is_nigran'     => $request->role_selection === 'Nigran' ? 1 : 0,
        ];

        $response = $this->kpisApiService->getPlacementTransactions($params);
        $placement = $response['data']['placementTransactions'] ?? [];
        $profile = $placement[0]['placement_profile'] ?? [];
        
        $name   = $profile['name'] ?? null;
        $father_name = $profile['father_name'] ?? null;
        $contactNo = $profile['contact_no'] ?? null;
        $isEmployee = $placement[0]['is_employee'] ?? null;

        return ['name' => $name, 'father_name' => $father_name, 'contact_no' => $contactNo, 'employee_status' => $isEmployee];
    }

    public function monthlyGetJadwalReport(Request $request)
    {
        $year = $request->year;
        $month = $request->month;
        $countryId = $request->pms_country_id;
        $clientId = $request->client_id;
        $levelId = $request->level;
        $departmentId = $request->department_id;

        $hierarchyLevelsInput = $request->hierarchy_levels;
        $lastHierarchyId = !empty($hierarchyLevelsInput) ? end($hierarchyLevelsInput) : null;

        // Get display hierarchy levels for showing in the report
        $displayHierarchyLevels = json_decode($request->input('displayHierarchyLevels', '[]'), true);

        $departmentName = '';
        if ($departmentId) {
            $departmentName = $request->departmentName ?? '';
        }

        $query = DB::table('advance_jadwals')
            ->leftJoin('madani_mashwaras', 'advance_jadwals.madni_mashwara_id', '=', 'madani_mashwaras.id')
            ->leftJoin('jadwal_tasks', 'advance_jadwals.task_id', '=', 'jadwal_tasks.id')
            ->select(
                'advance_jadwals.*',
                DB::raw('COALESCE(madani_mashwaras.subject, advance_jadwals.work) as work'),
                'jadwal_tasks.reply_option'
            )
            ->where(function ($q) use ($levelId) {
                $q->where('advance_jadwals.org_hier_level_id', $levelId)
                    ->orWhereNull('advance_jadwals.org_hier_level_id');
            })
            ->whereYear('advance_jadwals.date', (int) $year)
            ->whereMonth('advance_jadwals.date', (int) $month);

        // Country & Client filters
        if ($countryId) {
            $query->where(function ($q) use ($countryId) {
                $q->where('advance_jadwals.country_id', $countryId)
                    ->orWhereRaw("JSON_CONTAINS(advance_jadwals.country_id, ?)", ['"' . $countryId . '"']);
            });
        }
        if ($clientId) {
            $query->where(function ($q) use ($clientId) {
                $q->where('advance_jadwals.client_id', $clientId)
                    ->orWhereRaw("JSON_CONTAINS(advance_jadwals.client_id, ?)", ['"' . $clientId . '"']);
            });
        }

        // ──────────────────────────────────────────────────────────────
        // 1. Department Logic: user_dept_id pe filter
        // ──────────────────────────────────────────────────────────────
        if ($departmentId) {
            // Dept select kiya → sirf match wale
            $query->where(function ($q) use ($departmentId) {
                $q->where('advance_jadwals.user_dept_id', $departmentId)
                    ->orWhereRaw("JSON_CONTAINS(advance_jadwals.user_dept_id, ?)", ['"' . $departmentId . '"']);
            });
        } else {
            // Dept null → sirf general (user_dept_id null)
            $query->whereNull('advance_jadwals.user_dept_id');
        }

        // ──────────────────────────────────────────────────────────────
        // 2. Hierarchy Logic: hierarchy_details match + general allow jab null
        // ──────────────────────────────────────────────────────────────
        if ($lastHierarchyId) {
            // Hierarchy select kiya → hierarchy_details match ya task_selected_hd_id match
            $query->where(function ($q) use ($lastHierarchyId) {
                $q->where('advance_jadwals.hierarchy_details', $lastHierarchyId)
                    ->orWhere('advance_jadwals.task_selected_hd_id', $lastHierarchyId);
            });
        } else {
            // Hierarchy null → general allow (hierarchy_details null)
            $query->whereNull('advance_jadwals.hierarchy_details');
        }

        // ──────────────────────────────────────────────────────────────
        // 3. Specific Task Logic: task_selected_hd_id + task_dept_id exact match
        //    Yeh alag se add – sirf jab dono mojood hon
        // ──────────────────────────────────────────────────────────────
        $query->where(function ($q) use ($lastHierarchyId, $departmentId) {
            $q->where(function ($sub) use ($lastHierarchyId, $departmentId) {
                // Agar dono task fields mojood hon → exact match chahiye
                $sub->whereNotNull('advance_jadwals.task_selected_hd_id')
                    ->whereNotNull('advance_jadwals.task_dept_id')
                    ->where('advance_jadwals.task_selected_hd_id', $lastHierarchyId)
                    ->where(function ($deep) use ($departmentId) {
                        $deep->where('advance_jadwals.task_dept_id', $departmentId)
                            ->orWhereRaw("JSON_CONTAINS(advance_jadwals.task_dept_id, ?)", ['"' . $departmentId . '"']);
                    });
            })
                // Agar dono null hon → allow (lekin role 44 exclude neeche)
                ->orWhere(function ($sub) {
                    $sub->whereNull('advance_jadwals.task_selected_hd_id')
                        ->whereNull('advance_jadwals.task_dept_id');
                });
        });

        // ──────────────────────────────────────────────────────────────
        // 4. Exclude role_id 44 ka general task (dono task fields null)
        // ──────────────────────────────────────────────────────────────
        $query->whereNot(function ($q) {
            $q->where('advance_jadwals.role_id', 44)
                ->whereNull('advance_jadwals.task_selected_hd_id')
                ->whereNull('advance_jadwals.task_dept_id');
        });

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

        $responsibleName = $this->getPlacementProfileData($request);

        return view('admin.report.jadwal-report', compact(
            'groupedResults',
            'advance',
            'practical',
            'dates',
            'year',
            'month',
            'displayHierarchyLevels',
            'departmentName',
            'responsibleName'
        ));
    }

    public function downloadJadwalReportPdf(Request $request)
    {
        $year = $request->year;
        $month = $request->month;
        $countryId = $request->pms_country_id;
        $clientId = $request->client_id;
        $levelId = $request->level;
        $departmentId = $request->department_id;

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
        $lastHierarchyId = !empty($hierarchyIds) ? end($hierarchyIds) : null;

        // Get display hierarchy levels for showing in the report
        $displayHierarchyLevels = json_decode($request->input('displayHierarchyLevels', '[]'), true);

        $departmentName = '';
        if ($departmentId) {
            $departmentName = $request->departmentName ?? '';
        }

        $query = DB::table('advance_jadwals')
            ->leftJoin('madani_mashwaras', 'advance_jadwals.madni_mashwara_id', '=', 'madani_mashwaras.id')
            ->leftJoin('jadwal_tasks', 'advance_jadwals.task_id', '=', 'jadwal_tasks.id')
            ->select(
                'advance_jadwals.*',
                DB::raw('COALESCE(madani_mashwaras.subject, advance_jadwals.work) as work'),
                'jadwal_tasks.reply_option'
            )
            ->where(function ($q) use ($levelId) {
                $q->where('advance_jadwals.org_hier_level_id', $levelId)
                    ->orWhereNull('advance_jadwals.org_hier_level_id');
            })
            ->whereYear('advance_jadwals.date', (int) $year)
            ->whereMonth('advance_jadwals.date', (int) $month);

        if ($countryId) {
            $query->where(function ($q) use ($countryId) {
                $q->where('advance_jadwals.country_id', $countryId)
                    ->orWhereRaw("JSON_CONTAINS(advance_jadwals.country_id, ?)", ['"' . $countryId . '"']);
            });
        }
        if ($clientId) {
            $query->where(function ($q) use ($clientId) {
                $q->where('advance_jadwals.client_id', $clientId)
                    ->orWhereRaw("JSON_CONTAINS(advance_jadwals.client_id, ?)", ['"' . $clientId . '"']);
            });
        }

        // ──────────────────────────────────────────────────────────────
        // 1. Department Logic: user_dept_id pe filter
        // ──────────────────────────────────────────────────────────────
        if ($departmentId) {
            // Dept select kiya → sirf match wale
            $query->where(function ($q) use ($departmentId) {
                $q->where('advance_jadwals.user_dept_id', $departmentId)
                    ->orWhereRaw("JSON_CONTAINS(advance_jadwals.user_dept_id, ?)", ['"' . $departmentId . '"']);
            });
        } else {
            // Dept null → sirf general (user_dept_id null)
            $query->whereNull('advance_jadwals.user_dept_id');
        }

        // ──────────────────────────────────────────────────────────────
        // 2. Hierarchy Logic: hierarchy_details match + general allow jab null
        // ──────────────────────────────────────────────────────────────
        if ($lastHierarchyId) {
            // Hierarchy select kiya → hierarchy_details match ya task_selected_hd_id match
            $query->where(function ($q) use ($lastHierarchyId) {
                $q->where('advance_jadwals.hierarchy_details', $lastHierarchyId)
                    ->orWhere('advance_jadwals.task_selected_hd_id', $lastHierarchyId);
            });
        } else {
            // Hierarchy null → general allow (hierarchy_details null)
            $query->whereNull('advance_jadwals.hierarchy_details');
        }

        // ──────────────────────────────────────────────────────────────
        // 3. Specific Task Logic: task_selected_hd_id + task_dept_id exact match
        //    Yeh alag se add – sirf jab dono mojood hon
        // ──────────────────────────────────────────────────────────────
        $query->where(function ($q) use ($lastHierarchyId, $departmentId) {
            $q->where(function ($sub) use ($lastHierarchyId, $departmentId) {
                // Agar dono task fields mojood hon → exact match chahiye
                $sub->whereNotNull('advance_jadwals.task_selected_hd_id')
                    ->whereNotNull('advance_jadwals.task_dept_id')
                    ->where('advance_jadwals.task_selected_hd_id', $lastHierarchyId)
                    ->where(function ($deep) use ($departmentId) {
                        $deep->where('advance_jadwals.task_dept_id', $departmentId)
                            ->orWhereRaw("JSON_CONTAINS(advance_jadwals.task_dept_id, ?)", ['"' . $departmentId . '"']);
                    });
            })
                // Agar dono null hon → allow (lekin role 44 exclude neeche)
                ->orWhere(function ($sub) {
                    $sub->whereNull('advance_jadwals.task_selected_hd_id')
                        ->whereNull('advance_jadwals.task_dept_id');
                });
        });

        // ──────────────────────────────────────────────────────────────
        // 4. Exclude role_id 44 ka general task (dono task fields null)
        // ──────────────────────────────────────────────────────────────
        $query->whereNot(function ($q) {
            $q->where('advance_jadwals.role_id', 44)
                ->whereNull('advance_jadwals.task_selected_hd_id')
                ->whereNull('advance_jadwals.task_dept_id');
        });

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

        $responsibleName = $this->getPlacementProfileData($request);

        // Render the PDF view to HTML
        $html = view('admin.report.jadwal-report', compact(
            'groupedResults',
            'advance',
            'practical',
            'dates',
            'year',
            'month',
            'displayHierarchyLevels',
            'departmentName',
            'responsibleName'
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
        $departmentId = $request->department_id;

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
        $lastHierarchyId = !empty($hierarchyIds) ? end($hierarchyIds) : null;

        // Get display hierarchy levels for showing in the report
        $displayHierarchyLevels = json_decode($request->input('displayHierarchyLevels', '[]'), true);

        $departmentName = '';
        if ($departmentId) {
            $departmentName = $request->departmentName ?? '';
        }

        $query = DB::table('advance_jadwals')
            ->leftJoin('madani_mashwaras', 'advance_jadwals.madni_mashwara_id', '=', 'madani_mashwaras.id')
            ->leftJoin('jadwal_tasks', 'advance_jadwals.task_id', '=', 'jadwal_tasks.id')
            ->select(
                'advance_jadwals.*',
                DB::raw('COALESCE(madani_mashwaras.subject, advance_jadwals.work) as work'),
                'jadwal_tasks.reply_option'
            )
            ->where(function ($q) use ($levelId) {
                $q->where('advance_jadwals.org_hier_level_id', $levelId)
                    ->orWhereNull('advance_jadwals.org_hier_level_id');
            })
            ->whereYear('advance_jadwals.date', (int) $year)
            ->whereMonth('advance_jadwals.date', (int) $month);

        // Country & Client filters
        if ($countryId) {
            $query->where(function ($q) use ($countryId) {
                $q->where('advance_jadwals.country_id', $countryId)
                    ->orWhereRaw("JSON_CONTAINS(advance_jadwals.country_id, ?)", ['"' . $countryId . '"']);
            });
        }
        if ($clientId) {
            $query->where(function ($q) use ($clientId) {
                $q->where('advance_jadwals.client_id', $clientId)
                    ->orWhereRaw("JSON_CONTAINS(advance_jadwals.client_id, ?)", ['"' . $clientId . '"']);
            });
        }

        // ──────────────────────────────────────────────────────────────
        // 1. Department Logic: user_dept_id pe filter
        // ──────────────────────────────────────────────────────────────
        if ($departmentId) {
            // Dept select kiya → sirf match wale
            $query->where(function ($q) use ($departmentId) {
                $q->where('advance_jadwals.user_dept_id', $departmentId)
                    ->orWhereRaw("JSON_CONTAINS(advance_jadwals.user_dept_id, ?)", ['"' . $departmentId . '"']);
            });
        } else {
            // Dept null → sirf general (user_dept_id null)
            $query->whereNull('advance_jadwals.user_dept_id');
        }

        // ──────────────────────────────────────────────────────────────
        // 2. Hierarchy Logic: hierarchy_details match + general allow jab null
        // ──────────────────────────────────────────────────────────────
        if ($lastHierarchyId) {
            // Hierarchy select kiya → hierarchy_details match ya task_selected_hd_id match
            $query->where(function ($q) use ($lastHierarchyId) {
                $q->where('advance_jadwals.hierarchy_details', $lastHierarchyId)
                    ->orWhere('advance_jadwals.task_selected_hd_id', $lastHierarchyId);
            });
        } else {
            // Hierarchy null → general allow (hierarchy_details null)
            $query->whereNull('advance_jadwals.hierarchy_details');
        }

        // ──────────────────────────────────────────────────────────────
        // 3. Specific Task Logic: task_selected_hd_id + task_dept_id exact match
        //    Yeh alag se add – sirf jab dono mojood hon
        // ──────────────────────────────────────────────────────────────
        $query->where(function ($q) use ($lastHierarchyId, $departmentId) {
            $q->where(function ($sub) use ($lastHierarchyId, $departmentId) {
                // Agar dono task fields mojood hon → exact match chahiye
                $sub->whereNotNull('advance_jadwals.task_selected_hd_id')
                    ->whereNotNull('advance_jadwals.task_dept_id')
                    ->where('advance_jadwals.task_selected_hd_id', $lastHierarchyId)
                    ->where(function ($deep) use ($departmentId) {
                        $deep->where('advance_jadwals.task_dept_id', $departmentId)
                            ->orWhereRaw("JSON_CONTAINS(advance_jadwals.task_dept_id, ?)", ['"' . $departmentId . '"']);
                    });
            })
                // Agar dono null hon → allow (lekin role 44 exclude neeche)
                ->orWhere(function ($sub) {
                    $sub->whereNull('advance_jadwals.task_selected_hd_id')
                        ->whereNull('advance_jadwals.task_dept_id');
                });
        });

        // ──────────────────────────────────────────────────────────────
        // 4. Exclude role_id 44 ka general task (dono task fields null)
        // ──────────────────────────────────────────────────────────────
        $query->whereNot(function ($q) {
            $q->where('advance_jadwals.role_id', 44)
                ->whereNull('advance_jadwals.task_selected_hd_id')
                ->whereNull('advance_jadwals.task_dept_id');
        });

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

        $responsibleName = $this->getPlacementProfileData($request);

        $data = compact(
            'groupedResults',
            'advance',
            'practical',
            'dates',
            'year',
            'month',
            'displayHierarchyLevels',
            'departmentName',
            'responsibleName'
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
        $effectiveSubmissionIds = DB::table('jadwal_submission_numbers as jsn')
        ->whereIn('jsn.jadwal_type', [1, 2])
        ->where('jsn.pms_country_id', $countryId)
        ->where('jsn.client_id', $clientId)
        ->where('jsn.role_selection', $role_selection)
        ->where('jsn.level', $levelId)
        ->when($department_id, fn($q) => $q->where('jsn.department_id', $department_id))
        // important (continuity logic)
        ->where(function ($q) use ($year, $month) {
            $q->where('jsn.year', '<', $year)
            ->orWhere(function ($q2) use ($year, $month) {
                $q2->where('jsn.year', '=', $year)
                ->where('jsn.month', '<=', $month);
            });
        })
        // latest first
        ->orderByDesc('jsn.year')
        ->orderByDesc('jsn.month')
        ->orderByDesc('jsn.created_at')
        ->get()
        ->groupBy('jadwal_type')
        ->map(fn($g) => $g->first()->id)
        ->values();
        $report_submision_data = DB::table('jadwal_submission_numbers as jsn')
            ->leftJoin('jadwal_submission_number_points as jsnp', function ($join) {
                $join->on('jsnp.submission_id', '=', 'jsn.id')
                    ->where('jsnp.status', '=', '1');
            })
            ->leftJoin('jadwal_submission_details as jsd', function ($join) use ($countryId, $clientId, $department_id, $year,$month, $lastHierarchyId) {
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
            ->whereIn('jsn.id', $effectiveSubmissionIds)
            ->where('jsn.pms_country_id', $countryId)
            ->where('jsn.client_id', $clientId)
            ->where('jsn.role_selection', $role_selection)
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
            ->where('ja.role_selection', $role_selection)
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
                DB::raw('SUM(DISTINCT tuc.count) AS task_change')
            )
            ->groupBy('jt.id', 'jt.heading', 'jt.reply_option', 'jt.numbering_formula', 'jt.target')
            ->orderBy('jt.id')
            ->get();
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
        $displayFields = $this->displayFieldsMonthlySummary($request);
        if ($returnDataOnly) {
            // Return data array instead of view
            return [
                'report_submision_data' => $report_submision_data,
                'taskReport' => $taskReport,
            ] + $displayFields;
        }
    
        return view('admin.report.result-monthlyJadwalSummary', [
            'report_submision_data' => $report_submision_data,
            'taskReport' => $taskReport,
            'view_type' => 'web'    
        ] + $displayFields);
    }
    private function displayFieldsMonthlySummary(Request $request)
    {
        $displayHierarchyLevels = json_decode($request->input('displayHierarchyLevels', '[]'), true);
        $hierarchyLevels = $request->input('hierarchy_levels', []);
        $placementParams = [
            'client_id'     => $request->client_id,
            'org_level_id'  => $request->level,
            'org_detail_id' => !empty($hierarchyLevels) ? end($hierarchyLevels) : null,
            'dept_id'       => $request->department_id,
            'is_nigran'     => $request->role_selection === 'Nigran' ? 1 : 0,
        ];
        // Get responsible name (clean string)
        $responsibleName = $this->placementProfileData($placementParams);
        return [
            'displayHierarchyLevels' => $displayHierarchyLevels,
            'departmentName'         => $request->department_id ? ($request->departmentName ?? '') : '',
            'clientName'             => $request->clientName ?? null,
            'responsibilty'          => $request->role_selection . ' ' . ($request->levelName ?? ''),
            'monthName'              => $request->monthName,
            'year'                   => $request->year,
            'responsibleName'        => $responsibleName,
        ];
    }
    private function placementProfileData($params)
    {
        $response = $this->kpisApiService->getPlacementTransactions($params);
        $placements = $response['data']['placementTransactions'] ?? [];
        // No placement found → return default
        if (empty($placements)) {
            return 'Name Not Set';
        }
        $profile = $placements[0]['placement_profile'] ?? [];

        $name = $profile['name'] ?? 'Name Not Set';
        $father = $profile['father_name'] ?? '';
        return trim("$name $father");
    }
    public function downloadMonthlySummaryExcel(Request $request)
    {
        $reportData = $this->monthlyGetJadwalSummaryReport($request, true);
        $reportData['view_type'] = 'excel';
        return Excel::download(
            new MonthlySummaryExport($reportData),
            'monthly_summary_'.$request->year.'_'.$request->month.'.xlsx'
        );
    }
    public function downloadMonthlySummaryPdf(Request $request)
    {
        $reportData = $this->monthlyGetJadwalSummaryReport($request, true);
        $reportData['view_type'] = 'pdf';
    
        $html = view('admin.report.result-monthlyJadwalSummary', $reportData)->render();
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

}
