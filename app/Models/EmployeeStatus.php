<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'code'])]
class EmployeeStatus extends Model
{
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'employee_status_id');
    }
}
