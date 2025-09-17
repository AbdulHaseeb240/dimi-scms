<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EventAttendance;
use Illuminate\Support\Facades\Auth;

class EventAttendanceController extends Controller
{
    public function saveAttendancePracticalJadwal(Request $request)
    {
        $userId = Auth::id();

        $validated = $request->validate([
            'advance_jd_id' => 'required|integer',
            'madni_mashwara_id' => 'nullable|integer',
            'hierarchy_detail_id' => 'required|integer',
            'status' => 'required|in:1,0',
            'reason' => 'nullable|string'
        ]);

        if ($validated['status'] === '0' && empty($validated['reason'])) {
            return response()->json([
                'success' => false,
                'message' => 'Reason is required when selecting No'
            ], 422);
        }

        // Check if attendance already exists
        $existingAttendance = EventAttendance::where([
            'advance_jd_id' => $validated['advance_jd_id'],
            'madani_mashwara_id' => $validated['madni_mashwara_id'],
            'hierarchy_detail_id' => $validated['hierarchy_detail_id'],
            'created_by' => $userId,
        ])->first();

        if ($existingAttendance) {
            return response()->json([
                'success' => false,
                'message' => 'Attendance already marked for this event.'
            ], 422);
        }

        // Create or update attendance
        $attendance = EventAttendance::updateOrCreate(
            [
                'advance_jd_id' => $validated['advance_jd_id'],
                'madani_mashwara_id' => $validated['madni_mashwara_id'],
                'hierarchy_detail_id' => $validated['hierarchy_detail_id'],
                'created_by' => $userId,
            ],
            [
                'status' => $validated['status'],
                'reason' => $validated['reason'],
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Attendance saved successfully',
            'data' => $attendance
        ]);
    }
}
