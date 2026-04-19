<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Warehouse Model — Block 4: Warehouse Management
 * WP2 Project — Arab International University 2025–2026
 */
class Warehouse extends Model
{
    protected $fillable = [
        'name',
        'city',
        'address',
        'phone',
        'brochure',
        'manager_id',
    ];

    /** Products stored in this warehouse (many-to-many). */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'warehouse_product');
    }

    /** Store branches served by this warehouse (many-to-many). */
    public function stores(): BelongsToMany
    {
        return $this->belongsToMany(Store::class, 'warehouse_store');
    }

    /** Designated manager (single employee record). */
    public function manager(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    /** All staff (employees) assigned to this warehouse via personal_information.warehouse_id. */
    public function staff(): HasMany
    {
        return $this->hasMany(Employee::class, 'warehouse_id');
    }
}

