<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeStatus;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        EmployeeStatus::insert([
            ['name' => 'حالي', 'code' => 'active'],
            ['name' => 'مفصول', 'code' => 'terminated'],
            ['name' => 'استقال', 'code' => 'resigned'],
            ['name' => 'إجازة', 'code' => 'vacation'],
        ]);

        Department::insert([
            ['name' => 'المبيعات', 'description' => 'قسم المبيعات والتسويق'],
            ['name' => 'الدعم الفني', 'description' => 'قسم دعم العملاء والصيانة'],
            ['name' => 'المشتريات', 'description' => 'قسم شراء المنتجات وإدارة المخزون'],
        ]);

        DB::table('roles')->insert([
            ['name' => 'manager'],
            ['name' => 'employee'],
        ]);

        User::create([
            'name' => 'مدير الموارد البشرية',
            'email' => 'manager@example.com',
            'password' => Hash::make('password123'),
            'role_id' => DB::table('roles')->where('name', 'manager')->value('id'),
        ]);

        User::create([
            'name' => 'موظف الموارد البشرية',
            'email' => 'employee@example.com',
            'password' => Hash::make('password123'),
            'role_id' => DB::table('roles')->where('name', 'employee')->value('id'),
        ]);

        Employee::create([
            'first_name' => 'أحمد',
            'last_name' => 'محمد',
            'email' => 'ahmed@example.com',
            'phone' => '+201001234567',
            'national_id' => '12345678901234',
            'birth_date' => now()->subYears(30)->format('Y-m-d'),
            'gender' => 'male',
            'department_id' => Department::first()->id,
            'role_id' => DB::table('roles')->where('name', 'manager')->value('id'),
            'user_id' => User::first()->id,
            'salary' => 8000,
            'employee_status_id' => EmployeeStatus::where('code', 'active')->first()->id,
            'hire_date' => now()->subYears(2)->format('Y-m-d'),
            'image' => 'employee_images/default.png',
            'address' => 'عنوان الموظف التجريبي',
        ]);
        
        $this->call([
            StoreWarehouseSeeder::class,
        ]);
    }
}
