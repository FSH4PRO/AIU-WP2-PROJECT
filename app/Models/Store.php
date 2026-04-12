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
}