<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Store;
use App\Models\Warehouse;

class StoreWarehouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Warehouse::firstOrCreate(['name' => 'Warehouse A'], [
            'city' => null,
            'address' => null,
            'phone' => null,
            'brochure' => null,
        ]);

        Warehouse::firstOrCreate(['name' => 'Warehouse B'], [
            'city' => null,
            'address' => null,
            'phone' => null,
            'brochure' => null,
        ]);

        Store::firstOrCreate(['name' => 'Store 1'], [
            'city' => null,
            'address' => null,
            'phone' => null,
            'brochure' => null,
        ]);

        Store::firstOrCreate(['name' => 'Store 2'], [
            'city' => null,
            'address' => null,
            'phone' => null,
            'brochure' => null,
        ]);
    }
}