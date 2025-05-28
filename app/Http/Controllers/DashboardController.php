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

        $locale = session()->get('app_locale', 'en');

        $roleSelected = Session::has('role_selected');
        if ($roleSelected) {
            Log::info('Role selected flag found in session');
            Session::forget('role_selected');
        } else {
            Log::info('Role selected flag not found in session');
        }

        $welcomeMessage = WelcomeMessage::where('is_enable', 1)->first();

        if ($welcomeMessage) {
            $welcomeDetail = WelcomeMessageDetail::where('welcome_message_id', $welcomeMessage->id)
                ->where('language', $locale)
                ->first();

            if ($welcomeDetail) {
                Log::info('Login message data fetched:', [
                    'main' => $welcomeMessage->toArray(),
                    'detail' => $welcomeDetail->toArray()
                ]);

                $showWelcomeModal = $roleSelected && $welcomeMessage->is_enable === 1;
                // 👇 Yeh object banaya jaye so it's easy to access in Blade
                $welcomeModal = (object) [
                    'message' => $welcomeDetail->message,
                    'image_path' => $welcomeMessage->image_path,
                ];
            } else {
                Log::warning("No message found for language: $locale");
            }
        } else {
            Log::warning('No active welcome message found in welcome_messages table');
        }

        Log::info('showWelcomeModal final value:', ['showWelcomeModal' => $showWelcomeModal]);

        return view('dashboard.index', compact('showWelcomeModal', 'welcomeModal')); // 👈 Pass both variables
    }
}
