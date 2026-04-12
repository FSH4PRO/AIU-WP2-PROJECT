<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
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
        return $this->belongsToMany(Product::class, 'warehouse_product');
    }
}