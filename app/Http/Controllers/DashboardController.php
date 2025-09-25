<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use App\Models\{WelcomeMessage, WelcomeMessageDetail};

class DashboardController extends Controller
{
    public function index(Request $request)
    {
	
        $showWelcomeModal = false;
        $welcomeModal = null;
        $locale = session()->get('app_locale', 'ENG');

        $roleSelected = Session::has('role_selected');
        // dd($roleSelected);
        // if ($roleSelected) {
        //     Session::forget('role_selected');
        // }

        $welcomeMessage = WelcomeMessage::where('is_enable', 1)->first();
        if ($welcomeMessage) {
            $welcomeDetail = WelcomeMessageDetail::where('welcome_message_id', $welcomeMessage->id)
                ->where('language', $locale)
                ->first();

            if ($welcomeDetail) {
                $showWelcomeModal = $roleSelected && $welcomeMessage->is_enable == 1;

                $welcomeModal = (object) [
                    'message' => $welcomeDetail->message,
                    'image_path' => $welcomeMessage->image_path,
                ];

            }
        } else {
            Log::warning('No active welcome message found in welcome_messages table');
        }

        return view('dashboard.index', compact('showWelcomeModal', 'welcomeModal'));
    }
}
