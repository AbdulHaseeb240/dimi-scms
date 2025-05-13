<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function swichLocale(Request $request)
    {
        if (in_array($request->lang, ['en', 'ur'])) {
            session(['app_locale' => $request->lang]);
            return redirect()->back();
        }

        return redirect()->back();
    }
}
