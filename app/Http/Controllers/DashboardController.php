<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\{WelcomeMessage, WelcomeMessageDetail, AdvanceJadwal, Jadwal, User, ScheduleDocument, JadwalTask, TaskDepartment, TaskQuestion, JadwalQuestion, MadaniMashwara, EventAttendance};
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $showWelcomeModal = false;
        $welcomeModal = null;

        $locale = session()->get('app_locale', 'ENG');

        // Check if role was just selected (only show welcome message once)
        $roleJustSelected = Session::get('role_selected', false);
        
        // Remove the session variable so the welcome message doesn't show again
        if ($roleJustSelected) {
            Session::forget('role_selected');
        }

        $welcomeMessage = WelcomeMessage::where('is_enable', 1)->first();
        if ($welcomeMessage) {
            $welcomeDetail = WelcomeMessageDetail::where('welcome_message_id', $welcomeMessage->id)
                ->where('language', $locale)
                ->first();

            if ($welcomeDetail) {
                // Only show welcome modal if role was just selected
                $showWelcomeModal = $roleJustSelected && $welcomeMessage->is_enable == 1;

                $welcomeModal = (object) [
                    'message' => $welcomeDetail->message,
                    'image_path' => $welcomeMessage->image_path,
                ];

            }
        } else {
            Log::warning('No active welcome message found in welcome_messages table');
        }

        // Fetch dashboard data
        $userId = Auth::id();
        
        // Get total user count
        $userCount = User::count();
        
        // Get users with role permissions (users who have roles assigned)
        $usersWithRolesCount = User::whereHas('roles')->count();
        
        // Get schedule documents count
        $scheduleDocumentCount = ScheduleDocument::count();
             
        // Get today's tasks for the logged-in user
        $todayTasks = $this->getTodayTasks($userId);

        return view('dashboard.index', compact('showWelcomeModal', 'welcomeModal', 'userCount', 'usersWithRolesCount', 'todayTasks','scheduleDocumentCount'));
    }
    
    /**
     * Get today's tasks for the logged-in user
     */
    private function getTodayTasks($userId)
    {
        $userRoleLevels = session('user_role_levels');
        if (!$userRoleLevels) {
            return [];
        }
        
        $hierarchyDetails = $userRoleLevels['hierarchy_details'] ?? [];
        $lastHierarchy = end($hierarchyDetails);
        $orgHierId = $lastHierarchy['org_hier_id'] ?? null;
        $org_hier_level_id = $userRoleLevels['org_hier_level_id'] ?? null;
        $country_id = $userRoleLevels['country_id'] ?? null;
        $client_id = $userRoleLevels['client_id'] ?? null;
        $dept_id = $userRoleLevels['user_dept_id'] ?? null;
        $role_id = $userRoleLevels['role_id'] ?? null;
        $user_type = $userRoleLevels['user_type'] ?? null;
        
        if (!$orgHierId || !$org_hier_level_id) {
            return [];
        }
        
        $date = Carbon::today()->format('Y-m-d');
        
        // Get user's own tasks for today
        $userTaskIds = AdvanceJadwal::where('user_id', $userId)
            ->where('org_hier_level_id', $org_hier_level_id)
            ->where('country_id', $country_id)
            ->where('client_id', $client_id)
            ->where('hierarchy_details', $orgHierId);
            
        if($dept_id){
            $userTaskIds->where('user_dept_id',$dept_id);
        }
        
        $userTaskIds = $userTaskIds->whereDate('date', $date)
            ->pluck('task_id')
            ->toArray();
            
        // Fetch user's own tasks + assigned tasks (excluding duplicates)
        $rawTasks = AdvanceJadwal::query()
            ->whereDate('advance_jadwals.date', $date)
            ->where(function ($q) use ($userId, $org_hier_level_id, $orgHierId, $userTaskIds, $country_id, $client_id, $dept_id) {
                // Current user's own tasks
                $q->where(function ($sub) use ($userId, $org_hier_level_id, $orgHierId, $country_id, $client_id, $dept_id) {
                    $sub->where('advance_jadwals.user_id', $userId)
                        ->where('advance_jadwals.org_hier_level_id', $org_hier_level_id)
                        ->where('hierarchy_details', $orgHierId)
                        ->where('advance_jadwals.country_id', $country_id)
                        ->where('advance_jadwals.client_id', $client_id)
                        ->when($dept_id, fn($q) => $q->where('advance_jadwals.user_dept_id', $dept_id));
                })
                // Assigned tasks (for same hierarchy or "everyone")
                ->orWhere(function ($sub) use ($orgHierId, $userTaskIds, $country_id, $client_id, $dept_id, $org_hier_level_id) {
                    // Tasks for same hierarchy
                    $sub->where(function ($q1) use ($orgHierId, $userTaskIds, $country_id, $client_id, $dept_id) {
                        $q1->where('advance_jadwals.task_selected_hd_id', $orgHierId)
                            ->whereNotIn('advance_jadwals.task_id', $userTaskIds)
                            ->where(function ($f1) use ($country_id, $client_id, $dept_id) {
                                $f1->where(function ($x) use ($country_id) {
                                    $x->whereRaw('JSON_CONTAINS(advance_jadwals.country_id, ?)', ['"' . $country_id . '"'])
                                        ->orWhere('advance_jadwals.country_id', $country_id);
                                })
                                ->where(function ($x) use ($client_id) {
                                    $x->whereRaw('JSON_CONTAINS(advance_jadwals.client_id, ?)', ['"' . $client_id . '"'])
                                        ->orWhere('advance_jadwals.client_id', $client_id);
                                })
                                ->when($dept_id, function ($x) use ($dept_id) {    
                                    $x->where(function ($x) use ($dept_id) {
                                        $x->whereNull('advance_jadwals.user_dept_id')
                                            ->orWhereRaw('JSON_CONTAINS(advance_jadwals.user_dept_id, ?)', ['"' . $dept_id . '"'])
                                            ->orWhere('advance_jadwals.user_dept_id', $dept_id);
                                    });
                                });
                            });
                    })
                    // "Everyone" tasks but level-based
                    ->orWhere(function ($q2) use ($userTaskIds, $country_id, $client_id, $dept_id, $org_hier_level_id) {
                        $q2->where('advance_jadwals.task_selected_hd_id', 0)
                            ->where('jadwal_tasks.level', $org_hier_level_id)
                            ->whereNotIn('advance_jadwals.task_id', $userTaskIds)
                            ->where(function ($f2) use ($country_id, $client_id, $dept_id) {
                                $f2->where(function ($x) use ($country_id) {
                                    $x->whereRaw('JSON_CONTAINS(advance_jadwals.country_id, ?)', ['"' . $country_id . '"'])
                                        ->orWhere('advance_jadwals.country_id', $country_id)
                                        ->orWhere('jadwal_tasks.pms_country_id', $country_id);
                                })
                                ->where(function ($x) use ($client_id) {
                                    $x->whereRaw('JSON_CONTAINS(advance_jadwals.client_id, ?)', ['"' . $client_id . '"'])
                                        ->orWhere('advance_jadwals.client_id', $client_id)
                                        ->orWhere('jadwal_tasks.client_id', $client_id);
                                })
                                ->when($dept_id, function ($x) use ($dept_id) {
                                    $x->where(function ($x) use ($dept_id) {
                                        $x->whereNull('advance_jadwals.user_dept_id')
                                            ->orWhereRaw('JSON_CONTAINS(advance_jadwals.user_dept_id, ?)', ['"' . $dept_id . '"'])
                                            ->orWhere('advance_jadwals.user_dept_id', $dept_id)
                                            ->orWhere('task_departments.department_id', $dept_id);
                                    });
                                });
                            });
                    });
                });
            })
            ->leftJoin('jadwal_tasks', 'advance_jadwals.task_id', '=', 'jadwal_tasks.id')
            ->leftJoin('task_departments', 'task_departments.jadwal_task_id', '=', 'jadwal_tasks.id')
            ->leftJoin('task_questions', 'jadwal_tasks.id', '=', 'task_questions.jadwal_task_id')
            ->leftJoin('jadwal_questions', 'task_questions.question_id', '=', 'jadwal_questions.id')
            ->leftJoin('madani_mashwaras', 'advance_jadwals.madni_mashwara_id', '=', 'madani_mashwaras.id')
            ->select(
                'advance_jadwals.id',
                'advance_jadwals.work',
                'advance_jadwals.place',
                'advance_jadwals.start_time',
                'advance_jadwals.end_time',
                'advance_jadwals.more_info',
                'advance_jadwals.task_id',
                'advance_jadwals.reply_value',
                'advance_jadwals.question_answers',
                'advance_jadwals.comparison_data',
                'advance_jadwals.madni_mashwara_id',
                'advance_jadwals.is_practical', // Added is_practical field
                'jadwal_tasks.reply_option',
                'advance_jadwals.hierarchy_details',
                'madani_mashwaras.subject as mashwara_subject',
                'advance_jadwals.created_at'
            )
            ->get();
            
        $tasks = $rawTasks->groupBy('id')->map(function ($group) use ($orgHierId){
            $first = $group->first();
            $comparison_data = json_decode($first->comparison_data, true);
            
            // Only include reply data if hierarchy_details matches user's orgHierId
            $isSameHierarchy = ($first->hierarchy_details == $orgHierId);
            
            return [
                'id' => $first->id,
                'work' => $first->work ?? $first->mashwara_subject,
                'place' => $first->place,
                'start_time' => $first->start_time,
                'end_time' => $first->end_time,
                'more_info' => $first->more_info,
                'task_id' => $first->task_id,
                'reply_option' => $first->reply_option,
                'reply_value' => $isSameHierarchy ? $first->reply_value : null,
                'is_practical' => $first->is_practical, // Added is_practical field
                'total' => $isSameHierarchy ? $comparison_data['total'] ?? null : null,
                'get' => $isSameHierarchy ? $comparison_data['get'] ?? null : null,
                'question_answers' => $isSameHierarchy ? ($first->question_answers ? json_decode($first->question_answers, true) : []) : [],
                'madni_mashwara_id' => $first->madni_mashwara_id,
                'mashwara_subject' => $first->mashwara_subject,
                'hierarchy_details' => $first->hierarchy_details,
                'created_at' => $first->created_at,
            ];
        })->values()->toArray();
        
        // Get used Mashwara IDs to exclude them from missing Mashwaras
        $usedMashwaraIds = array_filter(array_column($tasks, 'madni_mashwara_id'));
        
        // Get missing Mashwara tasks (Mashwaras that exist but haven't been added as AdvanceJadwal yet)
        $missingMashwaras = DB::table('madani_mashwaras')
            ->leftJoin('event_attendance', function ($join) use ($userId, $orgHierId) {
                $join->on('madani_mashwaras.id', '=', 'event_attendance.madani_mashwara_id')
                    ->where('event_attendance.hierarchy_detail_id', $orgHierId);
            })
            ->whereNotIn('madani_mashwaras.id', $usedMashwaraIds)
            ->whereDate('madani_mashwaras.time_date', $date)
            ->where('madani_mashwaras.is_enable', 1)
            ->whereJsonContains('madani_mashwaras.hierarchy_detail_id', $orgHierId)
            ->where('role_selection', $user_type)
            ->where('client_id', $client_id)
            ->where('department_id', $dept_id)
            ->select(
                'madani_mashwaras.id as madni_mashwara_id',
                'madani_mashwaras.subject as mashwara_subject',
                'madani_mashwaras.location as place',
                'madani_mashwaras.time_date',
                'event_attendance.status as event_attendance_status',
                'event_attendance.reason',
                'madani_mashwaras.created_at'
            )
            ->get()
            ->map(function ($mashwara) use ($orgHierId, $date) {
                return [
                    'id' => null,
                    'is_mashwara' => true,
                    'work' => $mashwara->mashwara_subject,
                    'place' => $mashwara->place,
                    'start_time' => \Carbon\Carbon::parse($mashwara->time_date)->format('H:i:s'),
                    'end_time' => null,
                    'more_info' => null,
                    'task_id' => null,
                    'reply_option' => null,
                    'reply_value' => null,
                    'is_practical' => null,
                    'total' => null,
                    'get' => null,
                    'question_answers' => [],
                    'questions' => [],
                    'madni_mashwara_id' => $mashwara->madni_mashwara_id,
                    'mashwara_subject' => $mashwara->mashwara_subject,
                    'hierarchy_details' => (int) $orgHierId,
                    'event_attendance_status' => $mashwara->event_attendance_status,
                    'reason' => $mashwara->reason,
                    'created_at' => $mashwara->created_at,
                ];
            })->toArray();
            
        // Merge regular tasks with missing Mashwara tasks
        $allTasks = array_merge($tasks, $missingMashwaras);
        
        // Sort by created_at descending (newest first)
        usort($allTasks, function ($a, $b) {
            return strtotime($b['created_at']) <=> strtotime($a['created_at']);
        });
        
        return $allTasks;
    }
}