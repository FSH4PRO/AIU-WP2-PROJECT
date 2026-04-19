<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Store;
use App\Models\Warehouse;

/**
 * StoreWarehouseSeeder
 * Seeds sample warehouses and stores for Blocks 3, 4 & 5.
 * Data aligns with ERD: warehouse_id, warehouse_name, city, address, phone, upload_file, manager_id
 * WP2 Project — Arab International University 2025–2026
 */
class StoreWarehouseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Warehouses (Block 4) ─────────────────────────────
        $warehouses = [
            ['name' => 'مستودع دمشق المركزي',      'city' => 'دمشق',      'address' => 'المنطقة الصناعية، حي 4، دمشق',           'phone' => '0112345678'],
            ['name' => 'مستودع حلب الشمالي',       'city' => 'حلب',       'address' => 'المنطقة الحرة، حلب',                       'phone' => '0213456789'],
            ['name' => 'مستودع حمص الإقليمي',      'city' => 'حمص',       'address' => 'منطقة الخدمات اللوجستية، حمص',            'phone' => '0314567890'],
            ['name' => 'مستودع اللاذقية الساحلي',  'city' => 'اللاذقية', 'address' => 'منطقة الميناء الصناعي، اللاذقية',          'phone' => '0415678901'],
            ['name' => 'مستودع طرطوس',             'city' => 'طرطوس',     'address' => 'الطريق الساحلي كيلو 5، طرطوس',            'phone' => '0436789012'],
        ];

        foreach ($warehouses as $wh) {
            Warehouse::firstOrCreate(
                ['name' => $wh['name']],
                array_merge($wh, ['brochure' => null, 'manager_id' => null])
            );
        }

        // ── Stores (Block 3) ─────────────────────────────────
        $stores = [
            ['name' => 'فرع دمشق المركزي', 'city' => 'دمشق',      'address' => 'شارع الحمرا، دمشق',          'phone' => '0111234567'],
            ['name' => 'فرع حلب',          'city' => 'حلب',       'address' => 'المنطقة التجارية، حلب',       'phone' => '0212345678'],
            ['name' => 'فرع حمص',          'city' => 'حمص',       'address' => 'السوق التجاري المركزي، حمص',  'phone' => '0313456789'],
            ['name' => 'فرع اللاذقية',     'city' => 'اللاذقية', 'address' => 'شارع بغداد، اللاذقية',        'phone' => '0414567890'],
            ['name' => 'فرع طرطوس',        'city' => 'طرطوس',     'address' => 'المنطقة التجارية، طرطوس',     'phone' => '0435678901'],
        ];

        foreach ($stores as $st) {
            Store::firstOrCreate(
                ['name' => $st['name']],
                array_merge($st, ['brochure' => null, 'manager_id' => null])
            );
        }

        // ── Link warehouses to stores (Block 4 requirement: WAREHOUSE_STORE) ──
        $damascusWh  = Warehouse::where('name', 'مستودع دمشق المركزي')->first();
        $aleppoWh    = Warehouse::where('name', 'مستودع حلب الشمالي')->first();
        $homsWh      = Warehouse::where('name', 'مستودع حمص الإقليمي')->first();
        $latakiaWh   = Warehouse::where('name', 'مستودع اللاذقية الساحلي')->first();

        $damascusSt  = Store::where('name', 'فرع دمشق المركزي')->first();
        $aleppoSt    = Store::where('name', 'فرع حلب')->first();
        $homsSt      = Store::where('name', 'فرع حمص')->first();
        $latakiaSt   = Store::where('name', 'فرع اللاذقية')->first();

        if ($damascusWh && $damascusSt) {
            $damascusWh->stores()->syncWithoutDetaching([$damascusSt->id]);
        }
        if ($aleppoWh && $aleppoSt) {
            $aleppoWh->stores()->syncWithoutDetaching([$aleppoSt->id]);
        }
        if ($homsWh && $homsSt) {
            $homsWh->stores()->syncWithoutDetaching([$homsSt->id]);
        }
        if ($latakiaWh && $latakiaSt) {
            $latakiaWh->stores()->syncWithoutDetaching([$latakiaSt->id]);
        }
    }
}
