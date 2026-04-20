<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\CustomerStatus;
use App\Models\CustomerType;



use App\Models\Offer;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;



class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SystemDataSeeder::class,
            StoreWarehouseSeeder::class,

        ]);




        // ── Block 2: Customer lookup tables ──────────────────────
        CustomerType::firstOrCreate([
            'name' => 'Regular'
        ], [
            'created_at' => now(),
            'updated_at' => now()
        ]);

        CustomerType::firstOrCreate([
            'name' => 'VIP'
        ], [
            'created_at' => now(),
            'updated_at' => now()
        ]);

        CustomerStatus::firstOrCreate([
            'name' => 'Active'
        ], [
            'created_at' => now(),
            'updated_at' => now()
        ]);

        CustomerStatus::firstOrCreate([
            'name' => 'Inactive'
        ], [
            'created_at' => now(),
            'updated_at' => now()
        ]);

        CustomerStatus::firstOrCreate([
            'name' => 'Pending'
        ], [
            'created_at' => now(),
            'updated_at' => now()
        ]);

        CustomerStatus::firstOrCreate([
            'name' => 'Blocked'
        ], [
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $vipId      = CustomerType::where('name', 'VIP')->value('id');
        $regularId  = CustomerType::where('name', 'Regular')->value('id');
        $activeId   = CustomerStatus::where('name', 'Active')->value('id');
        $inactiveId = CustomerStatus::where('name', 'Inactive')->value('id');

        // ── Block 2: Sample customers (personal_information) ─────
        $sampleCustomers = [
            ['first_name' => 'Lena',   'last_name' => 'Hartmann', 'email' => 'lena@example.com',   'phone' => '+963911234567', 'national_id' => 'SYR010001', 'birth_date' => '1990-03-15', 'gender' => 'Female', 'address' => 'Damascus', 'customer_type_id' => $vipId,     'customer_status_id' => $activeId],
            ['first_name' => 'Omar',   'last_name' => 'Khalil',   'email' => 'omar@example.com',   'phone' => '+963932345678', 'national_id' => 'SYR020002', 'birth_date' => '1985-07-22', 'gender' => 'Male',   'address' => 'Aleppo',   'customer_type_id' => $regularId, 'customer_status_id' => $activeId],
            ['first_name' => 'Priya',  'last_name' => 'Sharma',   'email' => 'priya@example.com',  'phone' => '+963944456789', 'national_id' => 'SYR030003', 'birth_date' => '1993-11-08', 'gender' => 'Female', 'address' => 'Homs',     'customer_type_id' => $vipId,     'customer_status_id' => $activeId],
            ['first_name' => 'Carlos', 'last_name' => 'Mendez',   'email' => 'carlos@example.com', 'phone' => '+963955567890', 'national_id' => 'SYR040004', 'birth_date' => '1988-05-30', 'gender' => 'Male',   'address' => 'Latakia',  'customer_type_id' => $regularId, 'customer_status_id' => $inactiveId],
            ['first_name' => 'Yuki',   'last_name' => 'Tanaka',   'email' => 'yuki@example.com',   'phone' => '+963966678901', 'national_id' => 'SYR050005', 'birth_date' => '1995-09-17', 'gender' => 'Female', 'address' => 'Damascus', 'customer_type_id' => $vipId,     'customer_status_id' => $activeId],
            ['first_name' => 'Amara',  'last_name' => 'Diallo',   'email' => 'amara@example.com',  'phone' => '+963977789012', 'national_id' => 'SYR060006', 'birth_date' => '1991-02-14', 'gender' => 'Female', 'address' => 'Hama',     'customer_type_id' => $regularId, 'customer_status_id' => $activeId],
        ];

        foreach ($sampleCustomers as $data) {
            Customer::create(array_merge($data, ['created_at' => now(), 'updated_at' => now()]));
        }

        // ── Block 2: Offers / Gifts ───────────────────────────────
        Offer::insertOrIgnore([
            ['name' => 'Exclusive 20% Discount',   'details' => 'Personal discount code valid on all premium lines.',         'start_date' => now(), 'end_date' => now()->addMonths(2), 'status' => 'Active', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Free Delivery Bundle',      'details' => 'Complimentary delivery on purchases above $50.',             'start_date' => now(), 'end_date' => now()->addMonth(),   'status' => 'Active', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Loyalty Anniversary Gift',  'details' => 'Curated gift set for 1 year of VIP membership.',             'start_date' => now(), 'end_date' => now()->addYear(),    'status' => 'Active', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Early Access Pass',         'details' => 'Priority access to new products 48 hours early.',            'start_date' => now(), 'end_date' => null,                'status' => 'Active', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Birthday Surprise Box',     'details' => 'Personalised gift on customer birthday month.',              'start_date' => now(), 'end_date' => null,                'status' => 'Active', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
