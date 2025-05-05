<?php

namespace App\Http\Controllers;


use App\Models\User;
use App\Models\Jadwal;
use App\Helpers\Helper;
use App\Models\JadwalAssign;
use App\Models\JadwalOption;
use App\Models\JadwalTask;
use Illuminate\Http\Request;
use App\Services\KpisApiService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;


class JDController  extends Controller
{
   
    public function index()
    {
        $jadwalTask = JadwalTask::all();
        return view('admin.jd-create.create', compact('jadwalTask'));
    }


    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'jadwal_title' => 'required|string|max:255',
            'jadwal' => 'required|array|min:1',
        ], [
            'jadwal_title.required' => 'The jadwal title field is required.',
            'jadwal.required' => 'The jadwal field is required.',
            'jadwal.min' => 'At least one jadwal work must be selected.',
        ]);

        $jadwalOptions = JadwalTask::whereIn('id', $validatedData['jadwal'])->get();

        $maxNumbers = $jadwalOptions->map(function ($task) {
            $settings = json_decode($task->point_settings, true);
            $numbers = $settings['number'] ?? [];

            return collect($numbers)->map(fn($val) => (int)$val)->max();
        });

        $overallMax = $maxNumbers->max();

        $jadwal = Jadwal::create([
            'jadwal_title' => $validatedData['jadwal_title'],
            'total_number' => $overallMax,
        ]);

        $jadwal->works()->attach($validatedData['jadwal']);

        return redirect()->back()->with('success', 'Jadwal saved successfully');
    }
}
