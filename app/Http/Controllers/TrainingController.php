<?php

namespace App\Http\Controllers;

use Illuminate\Http\{Request};
use Illuminate\View\View;

use App\Models\{Training};
use App\Http\Requests\Training\{UpdateTrainingRules, StoreTrainingRules};
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use Spatie\Permission\Models\Role;

class TrainingController extends Controller
{


    public function __construct()
    {
        $this->middleware('permission:training-create', ['only' => ['user_form', 'save_user']]);

        // Permissions for 'training-list', 'training-create', 'training-edit', and 'training-delete'
        $this->middleware('permission:training-list|training-create|training-edit|training-delete', ['only' => ['index', 'store']]);

        // Specific permission for 'training-create'
        $this->middleware('permission:training-create', ['only' => ['create', 'store']]);

        // Specific permission for 'training-edit'
        $this->middleware('permission:training-edit', ['only' => ['edit', 'update']]);

        $this->middleware('permission:training-show', ['only' => ['show']]);

        // Specific permission for 'training-delete'
        $this->middleware('permission:training-delete', ['only' => ['destroy']]);

    }
    public function index(Request $request): View|\Illuminate\Http\JsonResponse
    {
        if ($request->ajax()) {
            // Query to fetch the roles excluding role ID 1
            $query = Training::select('id', 'title', 'link', 'is_enable as status', 'created_date', 'created_by', 'modify_date', 'modify_by');

            // Return DataTable response for AJAX requests
            return DataTables::of($query)
                ->addColumn('status', function ($training) {
                    $checked = $training->status ? 'checked' : '';
                    $id = 'check_' . $training->id;
                    return '<div class="card-body main-switch main-switch-color switch-unchecked switch_border">
                                <div class="switch-primary switch-unchecked-primary switch-border-primary swich-size2 my-3">
                                        <input class="toggle    " id="' . $id . '" ' . $checked . ' data-id="' . $training->id . '"
                                            type="checkbox">
                                    <label class="text-dark" for="' . $id . '"></label>
                                </div>
                            </div>
                                ';
                })
                ->addColumn('action', function ($training) {
                    return '<a href="' . route('training.edit', $training->id) . '" 
                class="btn btn-light-success icon-btn b-r-4">
                <i class="ti ti-edit text-success"></i></a>';
                })
                ->rawColumns(['status', 'action']) // Important for rendering HTML
                ->make(true);
        }
        return view('admin.training.list');
    }

    public function update_status(Request $request)
    {
        $id = $request->input('id');
        $status = $request->input('status');

        // Example update
        $training = Training::find($id);
        if ($training) {
            $training->is_enable = $status;
            $training->save();

            return response()->json(['message' => 'Status updated successfully']);
        }

        return response()->json(['message' => 'Training not found'], 404);
    }

    public function create(Request $request)
    {
        return view('admin.training.create');
    }

    public function store(StoreTrainingRules $request)
    {
        $status = $request->status ? 1 : 0;
        $training = new Training;
        $training->title = $request->title;
        $training->link = $request->link;
        $training->is_enable = $status;
        $training->created_date = now();
        $training->created_by = Auth::id();
        $training->save();
        return redirect()->route('training.index')->with('success', 'Training created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $training = Training::where('is_enable', 1)->get();
        return view('admin.training.show', compact('training'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $training = Training::select('id', 'title', 'link', 'is_enable as status', 'created_date', 'created_by', 'modify_date', 'modify_by')
            ->find($id);
        return view('admin.training.edit', compact('training'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTrainingRules $request, string $id)
    {
        $training = Training::find($id);
        $training->title = $request->title;
        $training->link = $request->link;
        $training->is_enable = $request->status;
        $training->modify_date = now();
        $training->modify_by = Auth::id();
        $training->update();
        return redirect()->route('training.index')->with('success', 'Training updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

}
