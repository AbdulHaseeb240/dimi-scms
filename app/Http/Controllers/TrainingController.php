<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\{Training};

use Illuminate\Http\{Request};
use Yajra\DataTables\DataTables;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Training\{UpdateTrainingRules, StoreTrainingRules};

class TrainingController extends Controller
{


    public function __construct()
    {
        $this->middleware('permission:training-create', ['only' => ['user_form', 'save_user']]);

        // Permissions for 'training-list', 'training-create', 'training-edit', and 'training-delete'
        $this->middleware('permission:training-list|training-create|training-edit|training-delete', ['only' => ['index', 'store']]);

        // Specific permission for 'training-create'
        $this->middleware('permission:training-create', ['only' => ['create', 'store']]);

        $this->middleware('permission:training-store', ['only' => ['store']]);

        // Specific permission for 'training-edit'
        $this->middleware('permission:training-edit', ['only' => ['edit', 'update']]);

        $this->middleware('permission:training-show', ['only' => ['show']]);

        $this->middleware('permission:update-status', ['only' => ['update']]);

        // Specific permission for 'training-delete'
        $this->middleware('permission:training-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request): View|\Illuminate\Http\JsonResponse
    {
        if ($request->ajax()) {
            // Load creator relation with Training model
            $query = Training::with('creator')->select('id', 'title', 'link', 'is_enable as status', 'created_date', 'created_by', 'modify_date', 'modify_by');

            return DataTables::of($query)
                ->addColumn('created_by', function ($training) {
                    return $training->creator ? $training->creator->username : 'N/A';
                })
                ->addColumn('status', function ($training) {
                    $checked = $training->status ? 'checked' : '';
                    $id = 'check_' . $training->id;
                    return '<div class="card-body main-switch main-switch-color switch-unchecked switch_border">
                                <div class="switch-primary switch-unchecked-primary switch-border-primary swich-size2 my-3">
                                        <input class="toggle" id="' . $id . '" ' . $checked . ' data-id="' . $training->id . '" type="checkbox">
                                    <label class="text-dark" for="' . $id . '"></label>
                                </div>
                            </div>';
                })
                ->addColumn('action', function ($training) {
                    return '<a href="' . route('training.edit', $training->id) . '" class="btn btn-light-success icon-btn b-r-4">
                                <i class="ti ti-edit text-success"></i>
                            </a>';
                })
                ->rawColumns(['status', 'action'])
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

    public function store(Request $request)
    {

        $request->validate([
            'messages' => 'required|array',
            'messages.*.language' => 'required|string|in:en,ur',
            'messages.*.title' => 'required|string|max:255',
            'messages.*.link' => 'required|url|max:255',
            'is_enable' => 'required|in:0,1',
        ]);


        foreach ($request->messages as $messageData) {
            $message = new Training();
            $message->language = $messageData['language'];
            $message->title = $messageData['title'];
            $message->link = $messageData['link'];
            $message->is_enable = $request->input('is_enable', 0);
            $message->created_date = now();
            $message->created_by = Auth::id();
            $message->save();
        }

        return redirect()->route('training.index')->with('success', 'Training created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $training = Training::where('language', session()->get('app_locale'))->where('is_enable', 1)->get();
        return view('admin.training.show', compact('training'));
    }

    public function edit(string $id)
    {
        $training = Training::find($id);
        if (!$training) {
            return redirect()->route('training.index')->with('error', 'Training record not found.');
        }
        return view('admin.training.edit', compact('training'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'link' => 'required|url|max:255',
            'is_enable' => 'required|in:0,1',
        ]);

        $training = Training::find($id);

        if ($training) {
            $training->language = $request->input('language');
            $training->title = $request->input('title');
            $training->link = $request->input('link');
            $training->is_enable = $request->input('is_enable', 0);
            $training->modify_date = now();
            $training->modify_by = Auth::id();
            $training->save();

            return redirect()->route('training.index')->with('success', 'Training updated successfully.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
