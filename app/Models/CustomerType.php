<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

/**
 * CustomerType Model — lookup table: Regular, VIP
 * WP2 Project — Arab International University 2025–2026
 */
#[Fillable(['name'])]
class CustomerType extends Model
{
    protected $table = 'customer_types';
}
