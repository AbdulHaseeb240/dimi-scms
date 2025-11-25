<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Helpers\Helper;
use Illuminate\Http\Request;
use App\Helpers\CommonHelper;
use App\Services\KpisApiService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class JadwalReportController extends Controller
{
    protected $kpisApiService;

    public function __construct(KpisApiService $kpisApiService)
    {
        $this->kpisApiService = $kpisApiService;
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
                'day_name' => $urduDayName,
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
        $year          = $request->year;
        $month         = $request->month;
        $role          = $request->role_selection;
        $countryId     = $request->pms_country_id;
        $clientId      = $request->client_id;
        $levelId       = $request->level;
        $hierarchyIds  = $request->hierarchy_levels;
        $departmentId  = $request->department_id;

        $lastHierarchyId = !empty($hierarchyIds) ? end($hierarchyIds) : null;

        DB::enableQueryLog();

        $query = DB::table('advance_jadwals')
            ->where('user_id', Auth::id())
            ->where('org_hier_level_id', $levelId)
            ->where('country_id', $countryId)
            ->where('client_id', $clientId)
            ->whereYear('date', (int)$year)
            ->whereMonth('date', (int)$month);

        if ($role == "Shuba Zimadar" && !empty($departmentId)) {
            $query->where('user_dept_id', $departmentId);
        }

        if ($lastHierarchyId) {
            $query->where('hierarchy_details', (int)$lastHierarchyId);
        }

        $results = $query->get();
        
        // Generate all dates for the selected month
        $dates = $this->generateMonthDates($year, $month);
        
        // Group results by date
        $groupedResults = $results->groupBy('date');
        return view('admin.report.jadwal-report', compact('groupedResults', 'dates', 'year', 'month'));
    }
    
    
}