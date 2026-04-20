<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerType;
use App\Models\Employee;
use App\Models\Warehouse;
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
                    'name'           => $employee->employeeStatus?->name,
                    'employee_count' => $employee->employee_count,
                ];
            });

        // Block 2 stats
        $vipTypeId      = CustomerType::where('name', 'VIP')->value('id');
        $totalCustomers = Customer::customersOnly()->count();
        $vipCustomers   = Customer::customersOnly()->where('customer_type_id', $vipTypeId)->count();

        // Block 4 stats
        $totalWarehouses = Warehouse::count();

        $totalProducts = DB::table('products')->count();

        return view('dashboard', [
            'statusCounts'    => $statusCounts,
            'totalEmployees'  => Employee::count(),
            'totalCustomers'  => $totalCustomers,
            'vipCustomers'    => $vipCustomers,
            'totalWarehouses' => $totalWarehouses,
            'totalProducts'   => $totalProducts,
        ]);
    }
}

