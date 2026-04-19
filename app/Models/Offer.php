<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

/**
 * Offer Model — gifts and promotions for VIP customers.
 * WP2 Project — Arab International University 2025–2026
 */
#[Fillable(['name', 'details', 'start_date', 'end_date', 'status'])]
class Offer extends Model
{
    protected $table = 'offers';

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    /**
     * VIP customers who received this offer.
     */
    public function customers()
    {
        return $this->belongsToMany(
            Customer::class,
            'offer_personal_information',
            'offer_id',
            'personal_information_id'
        )->withTimestamps();
    }
}
