<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HRController extends Controller
{
    public function dashboard()
    {
        return view('hr.dashboard');
    }

    public function create()
    {
        return view('hr.create');
    }

    public function store(Request $request)
    {
        return back()->with('success', 'تم إرسال بيانات الموظف (عرض تجريبي فقط)');
    }
}
