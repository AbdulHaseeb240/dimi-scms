<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Services\KpisApiService;
use App\Models\FinancePermission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class FinanceController extends Controller
{
    protected $kpisApiService;

    public function __construct(KpisApiService $kpisApiService)
    {
        $this->kpisApiService = $kpisApiService;
        $this->middleware('permission:finance-permission-create', ['only' => ['create']]);
        $this->middleware('permission:finance-permission-store', ['only' => ['store']]);
    }

    public function create(Request $request)
    {
        $selections = ['Nigran', 'Shuba Zimadar'];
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

            return view('admin.finance-permission.create', compact('countries', 'selections', 'users'));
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

    public function store(Request $request)
    {
        $validated = $request->validate([

            'role_selection' => 'required|string',
            'pms_country_id' => 'required|integer',
            'client_id' => 'required|integer',
            'department_id' => 'nullable|integer',
            'level' => 'required|integer',
            'finance_user' => 'required|exists:users,id',
            'hierarchy_ids' => 'required|array',
            'hierarchy_ids.*' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            $adminId = Auth::id();
            $hierarchyIds = $request->input('hierarchy_ids', []);

            foreach ($hierarchyIds as $hierarchyId) {
                FinancePermission::create([

                    'role_selection' => $request->role_selection,
                    'pms_country_id' => $request->pms_country_id,
                    'client_id' => $request->client_id,
                    'department_id' => $request->input('department_id', null),
                    'level' => $request->level,
                    'finance_user_id' => $request->finance_user,
                    'hierarchy_detail_id' => $hierarchyId,
                    'admin_id' => $adminId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();

            return redirect()->back()->with('success', 'Finance user assigned successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
