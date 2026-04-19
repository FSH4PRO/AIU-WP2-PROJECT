<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. تعريف الأدوار الأساسية
        $roles = ['manager', 'employee'];

        // 2. تعريف الأقسام
        $departments = ['HR', 'marketing', 'stores', 'products', 'warehouses'];

        // إدخال الأدوار في جدول الأدوار (تأكد من وجود جدول باسم roles)
        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['name' => $role],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        // إذا كنت تملك جدولاً للأقسام أو صلاحيات الأقسام
        foreach ($departments as $dept) {
            DB::table('departments')->updateOrInsert(
                ['name' => $dept],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
