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
use App\Helpers\CommonHelper;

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
        $selections = config('constants.ROLE_SELECTIONS');
        $users = User::role('finance')->get();


        try {
            $getUserWiseHierarchyData = CommonHelper::getUserWiseHierarchyData($this->kpisApiService);

            return view('admin.finance-permission.create', array_merge(['users' => $users], $getUserWiseHierarchyData));
        } catch (\Exception $e) {
            Log::error('Error in FinanceController create method', [
                'message' => $e->getMessage(),

            ]);
            $countries = [];
            return view('admin.finance-permission.create', compact('countries', 'selections'))
                ->with('error', 'Failed to fetch data: ' . $e->getMessage());
        }
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'finance_user' => 'required|exists:users,id',
            'hierarchy_ids' => 'required|array',
            'hierarchy_ids.*' => [],
            'role_selection' => 'nullable|string',
            'pms_country_id' => 'nullable|integer',
            'client_id' => 'nullable|integer',
            'department_id' => 'nullable|integer',
            'level' => 'nullable|integer',
        ]);

        try {
            DB::beginTransaction();

            $adminId = Auth::id();
            $hierarchyIds = $request->input('hierarchy_ids', []);

            Log::info('Store Request Data:', $request->all());

            if (empty($hierarchyIds)) {
                return redirect()->back()->with('error', 'No hierarchy IDs selected.')->withInput();
            }

            foreach ($hierarchyIds as $hierarchyId) {
                FinancePermission::create([
                    'role_selection' => $request->role_selection,
                    'pms_country_id' => $request->pms_country_id,
                    'client_id' => $request->client_id,
                    'department_id' => $request->department_id,
                    'level' => $request->level,
                    'finance_user_id' => $request->finance_user,
                    'hierarchy_detail_id' => $hierarchyId,
                    'admin_id' => $adminId,
                ]);
            }

            DB::commit();

            return redirect()->back()->with('success', 'Finance user assigned successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Finance Permission Store Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }
}
