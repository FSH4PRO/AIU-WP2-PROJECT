<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        $statusCounts = Employee::with('employeeStatus')
            ->select('employee_status_id', DB::raw('count(*) as employee_count'))
            ->groupBy('employee_status_id')
            ->get()
            ->map(function (Employee $employee) {
                return (object) [
                    'name' => $employee->employeeStatus?->name,
                    'employee_count' => $employee->employee_count,
                ];
            });

        return view('dashboard', [
            'statusCounts' => $statusCounts,
            'totalEmployees' => Employee::count(),
        ]);
    }
}
