<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        return redirect()->route('hr.dashboard')
            ->with('success', 'تم تسجيل الدخول بنجاح (عرض تجريبي فقط)');
    }
}
