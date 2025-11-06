<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\{WelcomeMessage, WelcomeMessageDetail, AdvanceJadwal, Jadwal, User, ScheduleDocument};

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
        
        // Get counts for different types of data
        $advanceJadwalCount = AdvanceJadwal::where('user_id', $userId)
            ->where('is_practical', 0)
            ->whereYear('date', now()->year)
            ->whereMonth('date', now()->month)
            ->count();
            
        $practicalJadwalCount = AdvanceJadwal::where('user_id', $userId)
            ->where('is_practical', 1)
            ->whereYear('date', now()->year)
            ->whereMonth('date', now()->month)
            ->count();

        return view('dashboard.index', compact('showWelcomeModal', 'welcomeModal', 'userCount', 'usersWithRolesCount', 'scheduleDocumentCount', 'practicalJadwalCount'));
    }
}