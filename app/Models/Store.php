<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $fillable = [
        'name',
        'city',
        'address',
        'phone',
        'brochure',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_store');
    }

    public function warehouses()
    {
        return $this->belongsToMany(Warehouse::class, 'warehouse_store');
    }

    public function employees()
    {
        return $this->hasMany(Employee::class, 'store_id');
    }

    public function manager()
    {
        return $this->hasOne(Employee::class, 'store_id')
            ->whereHas('role', function ($query) {
                $query->where('name', 'manager');
            })
            ->orderBy('id');
    }

    public function staff()
    {
        return $this->employees()->whereHas('role', function ($query) {
            $query->where('name', 'employee');
        });
    }
}