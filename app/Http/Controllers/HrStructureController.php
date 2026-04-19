<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class HrStructureController extends Controller
{
    public function index()
    {
        if (! session('user_id')) {
            return redirect()->route('login');
        }

        return view('hr.structure', [
            'departments' => Department::orderBy('name')->get(),
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    public function storeDepartment(Request $request)
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
        ]);

        Department::create($request->only('name', 'description'));

        return Redirect::route('hr.structure')->with('status', 'تم إنشاء القسم بنجاح');
    }

    public function storeRole(Request $request)
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        $request->validate([
            'name' => 'required|string|max:150|unique:roles,name',
            'description' => 'nullable|string|max:500',
        ]);

        Role::create($request->only('name', 'description'));

        return Redirect::route('hr.structure')->with('status', 'تم إنشاء الدور الوظيفي بنجاح');
    }

    public function destroyRole(Role $role)
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        if ($role->employees()->count() > 0) {
            return Redirect::route('hr.structure')->withErrors(['role' => 'لا يمكن حذف الدور لأنه مرتبط بموظفين.']);
        }

        $role->delete();

        return Redirect::route('hr.structure')->with('status', 'تم حذف الدور الوظيفي بنجاح');
    }

    public function destroyDepartment(Department $department)
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        if ($department->employees()->count() > 0) {
            return Redirect::route('hr.structure')->withErrors(['department' => 'لا يمكن حذف القسم لأنه مرتبط بموظفين.']);
        }

        $department->delete();

        return Redirect::route('hr.structure')->with('status', 'تم حذف القسم بنجاح');
    }
}
