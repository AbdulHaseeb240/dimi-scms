<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ForgotPasswordController extends Controller
{
 
    public function forgot_password()
    {
        return redirect(env('forgot_password_url'));
    }
}
