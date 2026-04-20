<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeStatus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class HrEmployeeController extends Controller
{
    public function index()
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        return view('hr.index', [
            'departments' => Department::orderBy('name')->get(),
            'roles' => DB::table('roles')->orderBy('name')->get(),
            'statuses' => EmployeeStatus::orderBy('name')->get()->map(fn(EmployeeStatus $status) => [
                'key' => $status->code,
                'label' => $status->name,
            ])->toArray(),
        ]);
    }

    public function search(Request $request)
    {
        if (! $this->authorizeSession()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $query = Employee::with(['department', 'role', 'user'])->where('role_id', '!=', null); // Exclude employees without a role (if any)

        if ($search = trim($request->input('search', ''))) {
            $query->where(function ($query) use ($search) {
                $query->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('national_id', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $status = EmployeeStatus::where('code', $request->input('status'))->first();
            if ($status) {
                $query->where('employee_status_id', $status->id);
            }
        }

        if ($request->filled('department')) {
            $query->where('department_id', $request->input('department'));
        }

        $employees = $query->orderBy('last_name')->get();

        return response()->json([
            'data' => $employees->map(function (Employee $employee) {
                return [
                    'id' => $employee->id,
                    'name' => $employee->full_name,
                    'email' => $employee->email,
                    'phone' => $employee->phone,
                    'national_id' => $employee->national_id,
                    'status' => $employee->employeeStatus?->name ?? '-',
                    'department' => $employee->department?->name,
                    'role' => $employee->role?->name,
                    'user' => $employee->user?->name,
                    'image_url' => $employee->image ? asset('storage/' . $employee->image) : null,
                    'hire_date' => $employee->hire_date?->format('Y-m-d'),
                ];
            }),
        ]);
    }

    public function show(Employee $employee)
    {
        if (! $this->authorizeSession()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $employee->load('department');

        return response()->json([
            'employee' => [
                'id' => $employee->id,
                'first_name' => $employee->first_name,
                'last_name' => $employee->last_name,
                'father_name' => $employee->father_name,
                'mother_name' => $employee->mother_name,
                'email' => $employee->email,
                'phone' => $employee->phone,
                'national_id' => $employee->national_id,
                'gender' => $employee->gender,
                'gender_label' => match ($employee->gender) {
                    'male' => 'ذكر',
                    'female' => 'أنثى',
                    default => 'آخر',
                },
                'department_id' => $employee->department_id,
                'department_name' => $employee->department?->name,
                'role_id' => $employee->role_id,
                'user_id' => $employee->user_id,
                'salary' => $employee->salary,
                'status' => $employee->employeeStatus?->code,
                'status_name' => $employee->employeeStatus?->name,
                'address' => $employee->address,
                'hire_date' => $employee->hire_date?->format('Y-m-d'),
                'birth_date' => $employee->birth_date?->format('Y-m-d'),
                'image_url' => $employee->image ? asset('storage/' . $employee->image) : null,
            ],
        ]);
    }

    public function store(Request $request)
    {
        if (! $this->authorizeSession()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $data = $this->validateEmployee($request);
        $data['employee_status_id'] = EmployeeStatus::where('code', $data['status'])->value('id');
        unset($data['status']);

        // Create user automatically
        $user = User::create([
            'name' => $data['first_name'],
            'username' => $data['first_name'] . '.' . $data['last_name'], // Simple username generation
            'email' => $data['email'],
            'password' => Hash::make($data['password']), 
            'role_id' => $data['role_id'], // Use the selected role for the employee
        ]);
        $data['user_id'] = $user->id;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('employee_images', 'public');
        }

        $employee = Employee::create($data);

        return response()->json(["message" => 'تم حفظ بيانات الموظف بنجاح', 'employee' => $employee]);
    }

    public function update(Request $request, Employee $employee)
    {
        if (! $this->authorizeSession()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $data = $this->validateEmployee($request, $employee->id);
        $data['employee_status_id'] = EmployeeStatus::where('code', $data['status'])->value('id');
        unset($data['status']);

        // Update or create user automatically
        if ($employee->user_id) {
            $user = User::find($employee->user_id);
            if ($user) {
                $user->update([
                    'name' => $data['first_name'],
                    'username' => $data['first_name'] . '.' . $data['last_name'],
                    'email' => $data['email'],
                    'role_id' => $data['role_id'],
                ]);
            }
        } else {
            $user = User::create([
                'name' => $data['first_name'],
                'username' => $data['first_name'] . '.' . $data['last_name'], // Simple username generation
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role_id' => $data['role_id'],
            ]);
            $data['user_id'] = $user->id;
        }

        if ($request->hasFile('image')) {
            if ($employee->image) {
                Storage::disk('public')->delete($employee->image);
            }
            $data['image'] = $request->file('image')->store('employee_images', 'public');
        }

        $employee->update($data);

        return response()->json(["message" => 'تم تحديث بيانات الموظف بنجاح', 'employee' => $employee]);
    }

    public function destroy(Employee $employee)
    {
        if (! $this->authorizeSession()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        if ($employee->department_id) {
            return response()->json(['message' => 'لا يمكن حذف الموظف لأنه مرتبط بقسم.'], 422);
        }

        if ($employee->image) {
            Storage::disk('public')->delete($employee->image);
        }

        $employee->delete();

        return response()->json(['message' => 'تم حذف الموظف بنجاح']);
    }

    //change status from EmployeeStatus Model
    public function changeStatus(Request $request, $id)
    {
        
        $employee = \App\Models\Employee::findOrFail($id);

       
        $request->validate([
            'status' => 'required|exists:employee_statuses,code',
        ]);

        
        $statusRecord = \App\Models\EmployeeStatus::where('code', $request->status)->first();

        
        $employee->employee_status_id = $statusRecord->id;
        $employee->save();

        return response()->json([
            'message' => 'تم تحديث الحالة بنجاح إلى ' . $statusRecord->name
        ]);
    }

   protected function validateEmployee(Request $request, ?int $employeeId = null): array
{
    
    $rules = [
        'first_name'    => 'required|string|max:100',
        'last_name'     => 'required|string|max:100',
        'father_name'   => 'required|string|max:100',
        'mother_name'   => 'required|string|max:100',
        'phone'         => ['required', 'regex:/^[0-9+\- ]{7,20}$/'],
        'birth_date'    => ['required', 'date', 'before_or_equal:' . now()->subYears(18)->toDateString()],
        'gender'        => ['required', 'in:male,female,other'],
        'department_id' => ['nullable', 'exists:departments,id'],
        'role_id'       => ['required', 'exists:roles,id'],
        'salary'        => ['required', 'integer', 'min:0'],
        'status'        => ['required', 'exists:employee_statuses,code'],
        'hire_date'     => ['required', 'date'],
        'address'       => ['nullable', 'string', 'max:255'],
    ];

    
    if ($employeeId) {
        
        $rules['email']       = ['required', 'email', 'max:200', Rule::unique('personal_information', 'email')->ignore($employeeId)];
        $rules['national_id'] = ['required', 'digits_between:9,20', Rule::unique('personal_information', 'national_id')->ignore($employeeId)];
        $rules['password']    = ['nullable', 'string', 'min:8', 'confirmed']; 
        $rules['image']       = ['nullable', 'image', 'max:2048']; 
    } else {
        
        $rules['email']       = ['required', 'email', 'max:200', Rule::unique('personal_information', 'email')];
        $rules['national_id'] = ['required', 'digits_between:9,20', Rule::unique('personal_information', 'national_id')];
        $rules['password']    = ['required', 'string', 'min:8', 'confirmed']; 
        $rules['image']       = ['required', 'image', 'max:2048']; 
    }

    return $request->validate($rules);
}
}
