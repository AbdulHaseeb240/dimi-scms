<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LanguageController extends Controller
{
    public function swichLocale(Request $request)
    {
        if (in_array($request->lang, ['ENG', 'URD'])) {
            session(['app_locale' => $request->lang]);
            // dd(Auth::id(), $request->lang);
            User::where('id', Auth::id())->update(['language' => $request->lang]);

            return redirect()->back();
        }

        return redirect()->back();
    }
}
