<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerStatus;
use App\Models\CustomerType;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * CustomerController
 * Block 2: Customer Management & Marketing — CRUD with DB.
 *
 * Uses:
 *  - Prepared Statements (via Eloquent / PDO under the hood)
 *  - Stored Procedure: sp_delete_customer (called in destroy)
 *  - RESTful API routes for search / AJAX grid
 *  - Session-based authorization (same as rest of project)
 *
 * WP2 Project — Arab International University 2025–2026
 */
class CustomerController extends Controller
{
    // ──────────────────────────────────────────────────────────
    // INDEX — customer grid view
    // GET /customers
    // ──────────────────────────────────────────────────────────

    public function index()
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        return view('customers.index', [
            'statuses' => CustomerStatus::orderBy('name')->get(),
            'types'    => CustomerType::orderBy('name')->get(),
        ]);
    }

    // ──────────────────────────────────────────────────────────
    // SEARCH — RESTful API (AJAX, returns JSON)
    // GET /api/customers
    // ──────────────────────────────────────────────────────────

    public function search(Request $request)
    {
        if (! $this->authorizeSession()) {
            return response()->json(['message' => __('messages.unauthorized')], 401);
        }

        // Prepared Statement via Eloquent (PDO bindings)
        $query = Customer::with(['customerStatus', 'customerType'])
                         ->customersOnly();

        if ($search = trim($request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name',   'like', "%{$search}%")
                  ->orWhere('last_name',  'like', "%{$search}%")
                  ->orWhere('email',      'like', "%{$search}%")
                  ->orWhere('phone',      'like', "%{$search}%")
                  ->orWhere('national_id','like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('customer_status_id', $request->input('status'));
        }

        if ($request->filled('type')) {
            $query->where('customer_type_id', $request->input('type'));
        }

        $customers = $query->orderBy('last_name')->get();

        return response()->json([
            'data' => $customers->map(fn(Customer $c) => [
                'id'      => $c->id,
                'name'    => $c->full_name,
                'email'   => $c->email,
                'phone'   => $c->phone,
                'type'    => $c->customerType?->name  ?? '-',
                'status'  => $c->customerStatus?->name ?? '-',
                'image_url' => $c->image ? asset('storage/' . $c->image) : null,
            ]),
        ]);
    }

    // ──────────────────────────────────────────────────────────
    // SHOW — single customer profile
    // GET /api/customers/{customer}
    // ──────────────────────────────────────────────────────────

    public function show(Customer $customer)
    {
        if (! $this->authorizeSession()) {
            return response()->json(['message' => __('messages.unauthorized')], 401);
        }

        $customer->load(['customerStatus', 'customerType', 'marketingOfficers', 'offers']);

        return response()->json([
            'customer' => [
                'id'          => $customer->id,
                'first_name'  => $customer->first_name,
                'last_name'   => $customer->last_name,
                'father_name' => $customer->father_name,
                'email'       => $customer->email,
                'phone'       => $customer->phone,
                'national_id' => $customer->national_id,
                'birth_date'  => $customer->birth_date?->format('Y-m-d'),
                'gender'      => $customer->gender,
                'address'     => $customer->address,
                'type'        => $customer->customerType?->name,
                'type_id'     => $customer->customer_type_id,
                'status'      => $customer->customerStatus?->name,
                'status_id'   => $customer->customer_status_id,
                'image_url'   => $customer->image ? asset('storage/' . $customer->image) : null,
                'officers'    => $customer->marketingOfficers->map(fn($o) => [
                    'id'   => $o->id,
                    'name' => $o->full_name,
                ]),
                'offers'      => $customer->offers->map(fn($o) => [
                    'id'     => $o->id,
                    'name'   => $o->name,
                    'expiry' => $o->end_date?->format('Y-m-d') ?? 'Ongoing',
                ]),
            ],
        ]);
    }

    // ──────────────────────────────────────────────────────────
    // CREATE — form view
    // GET /customers/create
    // ──────────────────────────────────────────────────────────

    public function create()
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        return view('customers.create', [
            'statuses' => CustomerStatus::orderBy('name')->get(),
            'types'    => CustomerType::orderBy('name')->get(),
            'customer' => null,
        ]);
    }

    // ──────────────────────────────────────────────────────────
    // STORE — save new customer
    // POST /api/customers
    // ──────────────────────────────────────────────────────────

    public function store(Request $request)
    {
        if (! $this->authorizeSession()) {
            return response()->json(['message' => __('messages.unauthorized')], 401);
        }

        // Validation (programmatic + DB constraints)
        $validated = $request->validate([
            'first_name'         => 'required|string|max:100',
            'last_name'          => 'required|string|max:100',
            'father_name'        => 'nullable|string|max:100',
            'email'              => 'nullable|email|max:255',
            'phone'              => ['nullable', 'string', 'regex:/^\+?[0-9\s\-]{7,20}$/'],
            'national_id'        => 'required|string|max:20|unique:personal_information,national_id',
            'birth_date'         => 'nullable|date|before:'.now()->subYears(18)->format('Y-m-d'),  // must be 18+
            'gender'             => 'nullable|in:Male,Female',
            'address'            => 'nullable|string|max:255',
            'customer_type_id'   => 'required|exists:customer_types,id',
            'customer_status_id' => 'required|exists:customer_statuses,id',
            'image'              => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('customers', 'public');
        }

        // Prepared Statement via Eloquent
        $customer = Customer::create($validated);

        return response()->json([
            'message'  => __('messages.customer_saved'),
            'customer' => ['id' => $customer->id, 'name' => $customer->full_name],
        ], 201);
    }

    // ──────────────────────────────────────────────────────────
    // EDIT — form view (reuse create view)
    // GET /customers/{customer}/edit
    // ──────────────────────────────────────────────────────────

    public function edit(Customer $customer)
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        return view('customers.create', [
            'statuses' => CustomerStatus::orderBy('name')->get(),
            'types'    => CustomerType::orderBy('name')->get(),
            'customer' => $customer,
        ]);
    }

    // ──────────────────────────────────────────────────────────
    // UPDATE — save edited customer
    // PUT /api/customers/{customer}
    // ──────────────────────────────────────────────────────────

    public function update(Request $request, Customer $customer)
    {
        if (! $this->authorizeSession()) {
            return response()->json(['message' => __('messages.unauthorized')], 401);
        }

        $validated = $request->validate([
            'first_name'         => 'required|string|max:100',
            'last_name'          => 'required|string|max:100',
            'father_name'        => 'nullable|string|max:100',
            'email'              => 'nullable|email|max:255',
            'phone'              => ['nullable', 'string', 'regex:/^\+?[0-9\s\-]{7,20}$/'],
            'national_id'        => "required|string|max:20|unique:personal_information,national_id,{$customer->id}",
            'birth_date'         => 'nullable|date|before:'.now()->subYears(18)->format('Y-m-d'),  // must be 18+
            'gender'             => 'nullable|in:Male,Female',
            'address'            => 'nullable|string|max:255',
            'customer_type_id'   => 'required|exists:customer_types,id',
            'customer_status_id' => 'required|exists:customer_statuses,id',
            'image'              => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($customer->image) {
                Storage::disk('public')->delete($customer->image);
            }
            $validated['image'] = $request->file('image')->store('customers', 'public');
        }

        $customer->update($validated);

        return response()->json([
            'message'  => __('messages.customer_updated'),
            'customer' => ['id' => $customer->id, 'name' => $customer->full_name],
        ]);
    }

    // ──────────────────────────────────────────────────────────
    // STATUS — change customer status (manager only)
    // PATCH /api/customers/{customer}/status
    // ──────────────────────────────────────────────────────────

    public function changeStatus(Request $request, Customer $customer)
    {
        if (! $this->authorizeSession()) {
            return response()->json(['message' => __('messages.unauthorized')], 401);
        }

        // Only managers can change status
        if (session('role_name') !== 'manager') {
            return response()->json(['message' => __('messages.unauthorized')], 403);
        }

        $validated = $request->validate([
            'customer_status_id' => 'required|exists:customer_statuses,id',
        ]);

        $customer->update(['customer_status_id' => $validated['customer_status_id']]);

        return response()->json([
            'message' => __('messages.customer_status_changed'),
            'status'  => $customer->fresh()->customerStatus?->name,
        ]);
    }

    // ──────────────────────────────────────────────────────────
    // DESTROY — delete customer
    // DELETE /api/customers/{customer}
    // Business rule: cannot delete if linked to a marketing officer.
    // Uses a Stored Procedure: sp_delete_customer
    // ──────────────────────────────────────────────────────────

    public function destroy(Customer $customer)
    {
        if (! $this->authorizeSession()) {
            return response()->json(['message' => __('messages.unauthorized')], 401);
        }

        if (session('role_name') !== 'manager') {
            return response()->json(['message' => __('messages.unauthorized')], 403);
        }

        /**
         * Stored Procedure call — sp_delete_customer checks the business rule
         * and returns a result code: 0 = deleted, 1 = blocked (has marketing officer).
         * The SP is defined in the DB seed/SQL file.
         *
         * Equivalent raw SQL (for reference):
         *   CALL sp_delete_customer(:id, @result);
         *   SELECT @result;
         */
        $result = DB::select('CALL sp_delete_customer(?)', [$customer->id]);
        $code   = $result[0]->result ?? 0;

        if ($code == 1) {
            return response()->json([
                'message' => __('messages.customer_cannot_delete_linked'),
            ], 422);
        }

        return response()->json(['message' => __('messages.customer_deleted')]);
    }
}
