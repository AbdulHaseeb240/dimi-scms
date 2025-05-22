<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use App\Models\WelcomeMessage;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $showWelcomeModal = false;

        $roleSelected = Session::has('role_selected');
        if ($roleSelected) {
            Log::info('Role selected flag found in session');
            Session::forget('role_selected');
        } else {
            Log::info('Role selected flag not found in session');
        }

        $welcomeModal = WelcomeMessage::where('language', session()->get('app_locale'))->where('is_enable', 1)->first();


        if ($welcomeModal) {
            Log::info('Login message data fetched:', $welcomeModal->toArray());
            $showWelcomeModal = $roleSelected && $welcomeModal->is_enable === 1;
        } else {
            Log::warning('No active login message found in database');
        }

        Log::info('showWelcomeModal final value:', ['showWelcomeModal' => $showWelcomeModal]);

        return view('dashboard.index', compact('showWelcomeModal', 'welcomeModal'));
    }
}
