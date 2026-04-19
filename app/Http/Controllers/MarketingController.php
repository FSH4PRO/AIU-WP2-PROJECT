<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerType;
use App\Models\Employee;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * MarketingController
 * Block 2: Customer Management & Marketing
 * Handles officer assignments and VIP gift/offer distribution.
 * WP2 Project — Arab International University 2025–2026
 */
class MarketingController extends Controller
{
    // ──────────────────────────────────────────────────────────
    // INDEX — marketing overview
    // GET /marketing
    // ──────────────────────────────────────────────────────────

    public function index()
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        // Marketing officers: employees whose role contains "marketing" / "تسويق"
        $officers = Employee::with(['marketingCustomers'])
            ->whereHas('role', fn($q) => $q->where('name', 'like', '%market%')
                ->orWhere('name', 'like', '%تسويق%'))
            ->orWhereHas('department', fn($q) => $q->where('name', 'like', '%market%')
                ->orWhere('name', 'like', '%تسويق%'))
            ->get()
            ->map(fn(Employee $o) => [
                'id'             => $o->id,
                'name'           => $o->full_name,
                'email'          => $o->email,
                'customers'      => $o->marketingCustomers->count(),
                'vip'            => $o->marketingCustomers->where('customer_type_id',
                    CustomerType::where('name', 'VIP')->value('id'))->count(),
            ]);

        // All customers for the assignment dropdown
        $customers = Customer::with(['customerType', 'customerStatus', 'marketingOfficers'])
            ->customersOnly()
            ->orderBy('last_name')
            ->get();

        return view('customers.marketing', compact('officers', 'customers'));
    }

    // ──────────────────────────────────────────────────────────
    // GIFTS — VIP gift management
    // GET /marketing/gifts
    // ──────────────────────────────────────────────────────────

    public function gifts()
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        $offers = Offer::orderBy('name')->get();

        $vipTypeId = CustomerType::where('name', 'VIP')->value('id');

        $vipCustomers = Customer::with(['offers', 'marketingOfficers'])
            ->customersOnly()
            ->where('customer_type_id', $vipTypeId)
            ->orderBy('last_name')
            ->get();

        return view('customers.gifts', compact('offers', 'vipCustomers'));
    }

    // ──────────────────────────────────────────────────────────
    // ASSIGN OFFICER — POST /api/marketing/assign
    // ──────────────────────────────────────────────────────────

    public function assignOfficer(Request $request)
    {
        if (! $this->authorizeSession()) {
            return response()->json(['message' => __('messages.unauthorized')], 401);
        }

        $validated = $request->validate([
            'customer_id' => 'required|exists:personal_information,id',
            'officer_id'  => 'required|exists:personal_information,id',
        ]);

        // Prepared Statement via Eloquent sync/attach
        DB::table('marketing_assignments')->updateOrInsert(
            ['customer_id' => $validated['customer_id'], 'officer_id' => $validated['officer_id']],
            ['created_at' => now(), 'updated_at' => now()]
        );

        return response()->json(['message' => __('messages.officer_assigned')]);
    }

    // ──────────────────────────────────────────────────────────
    // SEND GIFT — POST /api/marketing/gifts/send
    // Only for VIP customers
    // ──────────────────────────────────────────────────────────

    public function sendGift(Request $request)
    {
        if (! $this->authorizeSession()) {
            return response()->json(['message' => __('messages.unauthorized')], 401);
        }

        $validated = $request->validate([
            'customer_id' => 'required|exists:personal_information,id',
            'offer_id'    => 'required|exists:offers,id',
        ]);

        $customer = Customer::findOrFail($validated['customer_id']);
        $vipId    = CustomerType::where('name', 'VIP')->value('id');

        if ($customer->customer_type_id != $vipId) {
            return response()->json(['message' => __('messages.gift_vip_only')], 422);
        }

        // Avoid duplicate gift assignments — prepared statement via updateOrInsert
        DB::table('offer_personal_information')->updateOrInsert(
            [
                'personal_information_id' => $validated['customer_id'],
                'offer_id'                => $validated['offer_id'],
            ],
            ['created_at' => now(), 'updated_at' => now()]
        );

        return response()->json(['message' => __('messages.gift_sent')]);
    }
}
