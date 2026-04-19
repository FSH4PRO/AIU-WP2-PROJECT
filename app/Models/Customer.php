<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;

/**
 * Customer Model
 * Block 2: Customer Management & Marketing
 * Uses the shared personal_information table.
 * WP2 Project — Arab International University 2025–2026
 */
#[Fillable([
    'first_name',
    'last_name',
    'father_name',
    'email',
    'phone',
    'national_id',
    'birth_date',
    'gender',
    'address',
    'image',
    'customer_status_id',
    'customer_type_id',
])]
class Customer extends Model
{
    protected $table = 'personal_information';

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function customerStatus(): BelongsTo
    {
        return $this->belongsTo(CustomerStatus::class, 'customer_status_id');
    }

    public function customerType(): BelongsTo
    {
        return $this->belongsTo(CustomerType::class, 'customer_type_id');
    }

    /**
     * Marketing officers assigned to this customer (via marketing_assignments).
     */
    public function marketingOfficers(): BelongsToMany
    {
        return $this->belongsToMany(
            Employee::class,
            'marketing_assignments',
            'customer_id',
            'officer_id'
        )->withTimestamps();
    }

    /**
     * Offers/gifts assigned to this customer.
     */
    public function offers(): BelongsToMany
    {
        return $this->belongsToMany(
            Offer::class,
            'offer_personal_information',
            'personal_information_id',
            'offer_id'
        )->withTimestamps();
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    /**
     * Scope: only customers (records with a customer_type_id set)
     */
    public function scopeCustomersOnly($query)
    {
        return $query->whereNotNull('customer_type_id');
    }
}
