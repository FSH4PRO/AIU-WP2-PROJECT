<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Employee;
use App\Models\Role;
use App\Models\Department;
use App\Models\EmployeeStatus;
use App\Models\Province;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SystemDataSeeder extends Seeder
{
    public function run(): void
    {
        
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::truncate();
        Employee::truncate();
        Role::truncate();
        Department::truncate();
        EmployeeStatus::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        //seed proviences
        Province::insert([
            ['name' => 'Damascus', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Aleppo', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Homs', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Latakia', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Hama', 'created_at' => now(), 'updated_at' => now()],
        ]);

        EmployeeStatus::insert([
            ['name' => 'Active', 'code' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Terminated', 'code' => 'terminated', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Resigned', 'code' => 'resigned', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Vacation', 'code' => 'vacation', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // لجلب الـ ID الخاص بالحالة النشطة لاستخدامه مع الموظفين لاحقاً في السدير
        $activeStatusId = EmployeeStatus::where('code', 'active')->first()->id;
        // تعطيل قيود المفاتيح الأجنبية لتنظيف الجداول وإعادة التعبئة
        

        // 1. إنشاء الأدوار (Roles)
        $managerRole = Role::create(['name' => 'manager']);
        $employeeRole = Role::create(['name' => 'employee']);

        // 2. إنشاء الأقسام (Departments)
        $depts = ['HR', 'marketing', 'stores', 'products', 'warehouses'];
        $departmentModels = [];
        foreach ($depts as $deptName) {
            $departmentModels[$deptName] = Department::create(['name' => $deptName]);
        }


        // 4. إنشاء مستخدمين وموظفين لكل دور ولكل قسم
        foreach ($departmentModels as $deptName => $deptModel) {
            foreach ([$managerRole, $employeeRole] as $role) {

                // إنشاء اسم مستخدم فريد بناءً على القسم والدور
                // مثال: manager_hr, employee_marketing
                $username = strtolower($role->name . '_' . $deptName);

                $user = User::create([
                    'name'     => ucfirst($role->name) . " " . strtoupper($deptName),
                    'username' => $username,
                    'email'    => "{$username}@example.com",
                    'password' => Hash::make('password'), // كلمة السر الموحدة
                    'role_id'  => $role->id,
                ]);

                // إنشاء البيانات الشخصية (Employee) المرتبطة بالمستخدم
                Employee::create([
                    'first_name'         => ucfirst($role->name),
                    'last_name'          => strtoupper($deptName),
                    'father_name'        => 'Father',
                    'mother_name'        => 'Mother',
                    'email'              => $user->email,
                    'phone'              => '09' . rand(11111111, 99999999),
                    'national_id'        => rand(1000000000, 9999999999),
                    'birth_date'         => '1990-01-01',
                    'gender'             => 'male',
                    'department_id'      => $deptModel->id,
                    'employee_status_id' => $activeStatusId,
                    'address'            => 'Syria, Damascus',
                    'hire_date'          => now(),
                    'salary'             => ($role->name === 'manager') ? 5000 : 2500,
                    'role_id'            => $role->id,
                    'user_id'            => $user->id,
                    'warehouse_id'       => null, // يمكن ربطها لاحقاً
                    'store_id'           => null,
                ]);
            }
        }

        $this->command->info('System roles, departments, and users seeded successfully!');
    }
}
