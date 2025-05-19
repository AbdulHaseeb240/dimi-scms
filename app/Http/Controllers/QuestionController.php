<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\jadwalQuestion;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:question-list', ['only' => ['index']]);
        $this->middleware('permission:question-create', ['only' => ['create']]);
        $this->middleware('permission:question-store', ['only' => ['store']]);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = jadwalQuestion::select('id', 'question', 'is_enable as status');

            return DataTables::of($query)
                ->addColumn('status', function ($question) {
                    $checked = $question->status ? 'checked' : '';
                    $id = 'check_' . $question->id;
                    return '<div class="card-body main-switch main-switch-color switch-unchecked switch_border">
                                <div class="switch-primary switch-unchecked-primary switch-border-primary swich-size2 my-3">
                                    <input class="toggle" id="' . $id . '" ' . $checked . ' data-id="' . $question->id . '"
                                        type="checkbox">
                                    <label class="text-dark" for="' . $id . '"></label>
                                </div>
                            </div>';
                })
                ->rawColumns(['status'])
                ->make(true);
        }
        return view('jadwal-task.form.question-list');
    }

    public function create()
    {
        return view('jadwal-task.form.create-question');
    }

    public function store(Request $request)
    {
        $user_id = Auth::user()->id;
        $validated = $request->validate([
            'question' => 'required',
        ]);

        jadwalQuestion::create([
            'question' => $validated['question'],
            'is_enable' => true,
            'created_by' => $user_id ?? null,
            'updated_by' => $user_id ?? null,
            'deleted_by' => $user_id ?? null,
        ]);
        return redirect()->route('question.index')->with('success', 'Question added successfully!');
    }

   
    public function questionUpdateStatus(Request $request, $id)
    {
        try {
            $status = $request->input('status');

            $question = jadwalQuestion::find($id);
            if (!$question) {
                Log::warning('Question not found', ['id' => $id]);
                return response()->json(['message' => 'Question not found'], 404);
            }

            $question->is_enable = $status;
            $question->save();

            Log::info('Question status updated', ['id' => $id, 'status' => $status]);
            return response()->json(['message' => 'Status updated successfully']);
        } catch (\Exception $e) {
            Log::error('Error updating question status', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['message' => 'Error updating status'], 500);
        }
    }
}
