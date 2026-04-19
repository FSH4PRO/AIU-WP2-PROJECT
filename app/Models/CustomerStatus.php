<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

/**
 * CustomerStatus Model — lookup table for customer statuses.
 * Values: Active, Inactive, Pending, Blocked
 * WP2 Project — Arab International University 2025–2026
 */
#[Fillable(['name'])]
class CustomerStatus extends Model
{
    protected $table = 'customer_statuses';
}
