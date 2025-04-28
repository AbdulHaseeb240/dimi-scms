<?php

namespace App\Http\Controllers;

use App\Http\Requests\JadwalTask\JadwalTasksRequest;
use App\Models\jadwalQuestion;
use App\Models\JadwalTask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class jadwalTaskController extends Controller
{
    public function createQuestion(){
        return view('jadwal-task.form.create-question');
    }

    public function storeQuestion(Request $request)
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
 
        return redirect()->back()->with('success', 'Question created successfully!');
        
    }
    public function create()
    {
        $jadwal_question_list = jadwalQuestion::all();
        // dd($jadwal_question_list);
        return view('jadwal-task.form.create',compact('jadwal_question_list'));
    }

    public function store(JadwalTasksRequest $request)
    {
        $user_id = Auth::user()->id;
        $validated = $request->validated();
       // Transform point_settings to desired JSON format
        $pointSettings = [
            'start' => array_column($validated['point_settings'], 'start'),
            'end' => array_column($validated['point_settings'], 'end'),
            'number' => array_column($validated['point_settings'], 'number_obtain'),
            'status' => array_column($validated['point_settings'], 'status'),
        ];

       JadwalTask::create([
           'heading' => $validated['heading'],
           'work_type' => $validated['work_type'],
           'level_task' => $validated['level_task'],
           'meeting_type' => $validated['meeting_type'] ?? null,
           'countries' => $validated['countries'] ?? null,
           'client' => $validated['client'] ?? null,
           'department' => $validated['department'] ?? null,
           'level' => $validated['level'] ?? null,
           'work_time' => $validated['work_time'],
           'reply_option' => $validated['reply_option'],
           'target' => $validated['target'] ?? null,
           'travel_expenses' => $validated['travel_expenses'],
           'numbering_formula' => $validated['numbering_formula'],
           'duration' => $validated['duration'],
           'point_settings' => json_encode($pointSettings),
           'selected_question' => json_encode($validated['selected_question'] ?? []),
           'is_enable' => true,
           'created_by' => $user_id ?? null,
           'updated_by' => $user_id ?? null,
           'deleted_by' => $user_id ?? null,
       ]);

       return redirect()->back()->with('success', 'Jadwal created successfully!');
    }
}
