<?php

namespace App\Models;

use App\Models\EmployeeStatus;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'first_name',
    'last_name',
    'father_name',
    'mother_name',
    'email',
    'phone',
    'national_id',
    'birth_date',
    'gender',
    'department_id',
    'employee_status_id',
    'image',
    'address',
    'hire_date',
    'salary',
    'role_id',
    'user_id',
    'warehouse_id',
    'store_id',
])]
class Employee extends Model
{
    protected $table = 'personal_information';

    protected $casts = [
        'birth_date' => 'date',
        'hire_date' => 'date',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function employeeStatus(): BelongsTo
    {
        return $this->belongsTo(EmployeeStatus::class, 'employee_status_id');
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'employee_id');
    }

    /**
     * Customers assigned to this marketing officer (Block 2).
     */
    public function marketingCustomers()
    {
        return $this->belongsToMany(
            Customer::class,
            'marketing_assignments',
            'officer_id',
            'customer_id'
        )->withTimestamps();
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }
}
