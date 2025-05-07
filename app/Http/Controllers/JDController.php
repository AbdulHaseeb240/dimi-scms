<?php

namespace App\Http\Controllers;


use App\Models\{User, JadwalTask, Jadwal, JadwalAssign, JadwalAssignHierarchyDetail};
use App\Helpers\Helper;
use Illuminate\Http\Request;
use App\Services\KpisApiService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;


class JDController  extends Controller
{
    protected $kpisApiService;

    public function __construct(KpisApiService $kpisApiService)
    {
        $this->kpisApiService = $kpisApiService;
    }

    public function index()
    {
        $jadwalTask = JadwalTask::where('is_enable', 1)->get();
        return view('admin.jd-create.create', compact('jadwalTask'));
    }

    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'jadwal_title' => 'required|string|max:255',
            'jadwal' => 'required|array|min:1',
            'jadwal.*' => 'integer|exists:jadwal_tasks,id',
        ], [
            'jadwal_title.required' => 'The jadwal title field is required.',
            'jadwal.required' => 'The jadwal field is required.',
            'jadwal.min' => 'At least one jadwal work must be selected.',
            'jadwal.*.integer' => 'Invalid jadwal work selected.',
            'jadwal.*.exists' => 'Selected jadwal work does not exist.',
        ]);

        $jadwalOptions = JadwalTask::whereIn('id', $validatedData['jadwal'])->where('is_enable', 1)->get();

        $maxNumbers = $jadwalOptions->map(function ($task) {
            $settings = json_decode($task->point_settings, true);
            $numbers = $settings['number'] ?? [];

            return collect($numbers)->map(fn($val) => (int) $val)->max();
        });

        $overallMax = $maxNumbers->sum();

        $jadwal = Jadwal::create([
            'jadwal_title' => $validatedData['jadwal_title'],
            'total_number' => $overallMax,
            'user_id' => Auth::id(),
        ]);

        $jadwal->works()->sync($validatedData['jadwal']);

        if ($request->input('action') === 'update') {
            return redirect()->route('jadwal.index')->with('success', 'Jadwal saved successfully');
        }

        return redirect()->back()->with('success', 'Jadwal saved successfully');
    }

    public function check_jd()
    {
        $selections = ['Nigran', 'Shuba Zimadar'];
        $years = Helper::getYears();
        $months = Helper::getMonths();
        $users = User::all();
        try {
            $params = [
                'activate' => 1,
                'order_by' => 'id',
                'order_type' => 'asc',
            ];
            $response = $this->kpisApiService->getCountries($params);
            $countries = $response['status'] === 'success' ? $response['data'] : [];
            Log::info('Countries fetched', ['countries' => $countries]);

            return view('admin.jd.check_jd.view', compact('years', 'months', 'countries', 'selections', 'users'));
        } catch (\Exception $e) {
            Log::error('Error in FinanceController create method', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $countries = [];
            return view('admin.finance', compact('countries', 'selections'))
                ->with('error', 'Failed to fetch data: ' . $e->getMessage());
        }
    }
    public function searchSelectedJd(Request $request)
    {

        // 2. Check if master (jadwal_assigns) record exists
        $master = JadwalAssign::where([
            ['year', '=', $request->year],
            ['month', '=', $request->month],
            ['role_selection', '=', $request->role_selection],
            ['pms_country_id', '=', $request->pms_country_id],
            ['client_id', '=', $request->client_id],
            ['level', '=', $request->hl_id],
        ])->first();
        if (!$master) {
            return response()->json(['message' => 'No master record found.'], 404);
        }
        // 4. Fetch jadwal name if jadwal_id is present
        if ($master && $master->jadwal_id) {
            $hierarchyLevels = $request->input('hierarchy_levels'); // [4837, 4838]
            $hierarchyLevels = $request->input('hierarchy_levels'); // [4837, 4838]

            $results = DB::table('jadwal_assigns as ja')
                ->join('jadwals as j', 'j.id', '=', 'ja.jadwal_id') // ← join added
                ->select('j.jadwal_title')
                ->where('ja.year', $request->input('year'))
                ->where('ja.month', $request->input('month'))
                ->where('ja.role_selection', $request->input('role_selection'))
                ->where('ja.pms_country_id', $request->input('pms_country_id'))
                ->where('ja.client_id', $request->input('client_id'))
                ->where('ja.level', $request->input('hl_id'))
                ->when(!empty($hierarchyLevels), function ($query) use ($hierarchyLevels) {
                    $query->whereExists(function ($subquery) use ($hierarchyLevels) {
                        $subquery->select(DB::raw(1))
                            ->from('jadwal_assign_hierarchy_detail as jahd')
                            ->whereColumn('jahd.jadwal_assign_id', 'ja.id')
                            ->whereIn('jahd.hierarchy_detail_id', $hierarchyLevels);
                    });
                })
                ->get();
        }
        if (($results->isEmpty())) {
            return response()->json([
                'success' => false,
                'message' => 'No records found.'
            ]);
        }
        return response()->json([
            'success' => true,
            'data' => $results,
        ]);
    }
}
