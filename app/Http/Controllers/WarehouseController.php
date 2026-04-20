<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Governorate;
use App\Models\Province;
use App\Models\Store;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * WarehouseController — Block 4: Warehouse Management
 *
 * Implements all 7 RESTful resource methods + extras:
 *   index / create / store / show / edit / update / destroy
 *   + search() RESTful API (AJAX)
 *   + assignStaff() / linkStore() / downloadBrochure()
 *
 * Uses:
 *  - Prepared Statements (Eloquent / PDO bindings)
 *  - Stored Procedure: sp_delete_warehouse (delete with business-rule check)
 *  - RESTful API routes for AJAX grid search
 *  - Session-based authorisation (same as rest of project)
 *
 * WP2 Project — Arab International University 2025–2026
 */
class WarehouseController extends Controller
{
    // ── INDEX — warehouse grid view ──────────────────────────
    // GET /warehouses

    public function index()
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        return view('warehouses.index', [
            'cities' => $this->cities(),
        ]);
    }

    // ── SEARCH — RESTful API (JSON, AJAX) ────────────────────
    // GET /api/warehouses

    public function search(Request $request)
    {
        if (! $this->authorizeSession()) {
            return response()->json(['message' => __('messages.unauthorized')], 401);
        }

        // Prepared Statement via Eloquent (PDO bindings)
        $query = Warehouse::with(['manager', 'stores', 'products']);

        if ($search = trim($request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name',    'like', "%{$search}%")
                  ->orWhere('city',    'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('phone',   'like', "%{$search}%");
            });
        }

        if ($request->filled('city')) {
            $query->where('city', $request->input('city'));
        }

        $warehouses = $query->orderBy('name')->get();

        return response()->json([
            'data' => $warehouses->map(fn(Warehouse $w) => [
                'id'          => $w->id,
                'name'        => $w->name,
                'city'        => $w->city        ?? '—',
                'phone'       => $w->phone       ?? '—',
                'address'     => $w->address     ?? '—',
                'manager'     => $w->manager?->full_name ?? '—',
                'store_count' => $w->stores->count(),
                'product_count' => $w->products->count(),
                'has_brochure'  => (bool) $w->brochure,
            ]),
        ]);
    }

    // ── SHOW — single warehouse detail ───────────────────────
    // GET /api/warehouses/{warehouse}

    public function showApi(Warehouse $warehouse)
    {
        if (! $this->authorizeSession()) {
            return response()->json(['message' => __('messages.unauthorized')], 401);
        }

        $warehouse->load(['manager', 'stores', 'products', 'staff']);

        return response()->json([
            'warehouse' => [
                'id'       => $warehouse->id,
                'name'     => $warehouse->name,
                'city'     => $warehouse->city,
                'address'  => $warehouse->address,
                'phone'    => $warehouse->phone,
                'manager'  => $warehouse->manager?->full_name,
                'manager_id' => $warehouse->manager_id,
                'stores'   => $warehouse->stores->map(fn($s) => ['id' => $s->id, 'name' => $s->name]),
                'products' => $warehouse->products->map(fn($p) => ['id' => $p->id, 'name' => $p->name]),
                'staff'    => $warehouse->staff->map(fn($e) => ['id' => $e->id, 'name' => $e->full_name]),
                'brochure_url' => $warehouse->brochure
                    ? route('warehouses.brochure', $warehouse->id)
                    : null,
            ],
        ]);
    }

    // ── CREATE — form view ───────────────────────────────────
    // GET /warehouses/create

    public function create()
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        return view('warehouses.create', [
            'cities'    => $this->cities(),
            'managers'  => Employee::with('role')
                ->whereHas('role', fn($q) => $q->where('name', 'manager'))->Where('department_id', function($q) {
                    $q->select('id')->from('departments')->where('name', 'warehouses');
                })
                ->orderBy('last_name')->get(),
            'stores'    => Store::orderBy('name')->get(),
            'warehouse' => null,
        ]);
    }

    // ── STORE — save new warehouse ───────────────────────────
    // POST /api/warehouses

    public function store(Request $request)
    {
        if (! $this->authorizeSession()) {
            return response()->json(['message' => __('messages.unauthorized')], 401);
        }

        $validated = $request->validate([
            'name'       => 'required|string|max:100',
            'city'       => 'nullable|string|max:100',
            'address'    => 'nullable|string|max:255',
            'phone'      => ['nullable', 'string', 'regex:/^\+?[0-9\s\-]{7,20}$/'],
            'manager_id' => 'nullable|exists:personal_information,id',
            'brochure'   => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'store_ids'  => 'nullable|array',
        ]);

        if ($request->hasFile('brochure')) {
            $validated['brochure'] = $request->file('brochure')
                ->store('warehouses/brochures', 'public');
        }

        // Prepared Statement via Eloquent
        $warehouse = Warehouse::create($validated);

        // Assign linked stores if provided
        if ($request->filled('store_ids')) {
            $warehouse->stores()->sync($request->input('store_ids'));
        }

        return response()->json([
            'message'   => __('messages.warehouse_saved'),
            'warehouse' => ['id' => $warehouse->id, 'name' => $warehouse->name],
        ], 201);
    }

    // ── SHOW — blade detail view ─────────────────────────────
    // GET /warehouses/{warehouse}

    public function show(Warehouse $warehouse)
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        $warehouse->load(['manager', 'stores', 'products', 'staff']);

        return view('warehouses.show', [
            'warehouse'       => $warehouse,
            'availableStores' => Store::orderBy('name')->get(),
            'availableStaff'  => Employee::orderBy('last_name')->get(),
        ]);
    }

    // ── EDIT — form view ─────────────────────────────────────
    // GET /warehouses/{warehouse}/edit

    public function edit(Warehouse $warehouse)
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        return view('warehouses.create', [
            'cities'    => $this->cities(),
            'managers'  => Employee::with('role')
                ->whereHas('role', fn($q) => $q->where('name', 'manager'))->Where('department_id', function($q) {
                    $q->select('id')->from('departments')->where('name', 'warehouses');
                })
                ->orderBy('last_name')->get(),
            'stores'    => Store::orderBy('name')->get(),
            'warehouse' => $warehouse->load('stores'),
        ]);
    }

    // ── UPDATE — save edited warehouse ───────────────────────
    // PUT /api/warehouses/{warehouse}

    public function update(Request $request, Warehouse $warehouse)
    {
        if (! $this->authorizeSession()) {
            return response()->json(['message' => __('messages.unauthorized')], 401);
        }

        $validated = $request->validate([
            'name'       => 'required|string|max:100',
            'city'       => 'nullable|string|max:100',
            'address'    => 'nullable|string|max:255',
            'phone'      => ['nullable', 'string', 'regex:/^\+?[0-9\s\-]{7,20}$/'],
            'manager_id' => 'nullable|exists:personal_information,id',
            'brochure'   => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'store_ids'  => 'nullable|array',
        ]);

        if ($request->hasFile('brochure')) {
            if ($warehouse->brochure) {
                Storage::disk('public')->delete($warehouse->brochure);
            }
            $validated['brochure'] = $request->file('brochure')
                ->store('warehouses/brochures', 'public');
        }

        $warehouse->update($validated);

        if ($request->filled('store_ids')) {
            $warehouse->stores()->sync($request->input('store_ids'));
        } else {
            $warehouse->stores()->detach();
        }

        return response()->json([
            'message'   => __('messages.warehouse_updated'),
            'warehouse' => ['id' => $warehouse->id, 'name' => $warehouse->name],
        ]);
    }

    // ── DESTROY — delete warehouse (manager only) ────────────
    // DELETE /api/warehouses/{warehouse}
    // Uses Stored Procedure: sp_delete_warehouse

    public function destroy(Warehouse $warehouse)
    {
        if (! $this->authorizeSession()) {
            return response()->json(['message' => __('messages.unauthorized')], 401);
        }

        if (session('role_name') !== 'manager') {
            return response()->json(['message' => __('messages.unauthorized')], 403);
        }

        /**
         * Stored Procedure call — sp_delete_warehouse:
         *   result = 0 → deleted
         *   result = 1 → blocked by store link
         *   result = 2 → blocked by product link
         */
        $result = DB::select('CALL sp_delete_warehouse(?)', [$warehouse->id]);
        $code   = $result[0]->result ?? 0;

        if ($code == 1) {
            return response()->json(['message' => __('messages.warehouse_cannot_delete_store')], 422);
        }
        if ($code == 2) {
            return response()->json(['message' => __('messages.warehouse_cannot_delete_product')], 422);
        }

        return response()->json(['message' => __('messages.warehouse_deleted')]);
    }

    // ── ASSIGN STAFF — POST /api/warehouses/{warehouse}/assign ─

    public function assignStaff(Request $request, Warehouse $warehouse)
    {
        if (! $this->authorizeSession()) {
            return response()->json(['message' => __('messages.unauthorized')], 401);
        }

        $validated = $request->validate([
            'employee_id' => 'required|exists:personal_information,id',
        ]);

        // Assign employee to this warehouse via personal_information.warehouse_id
        Employee::where('id', $validated['employee_id'])
                ->update(['warehouse_id' => $warehouse->id]);

        return response()->json(['message' => __('messages.warehouse_staff_assigned')]);
    }

    // ── LINK STORE — POST /api/warehouses/{warehouse}/link-store ─

    public function linkStore(Request $request, Warehouse $warehouse)
    {
        if (! $this->authorizeSession()) {
            return response()->json(['message' => __('messages.unauthorized')], 401);
        }

        $validated = $request->validate([
            'store_id' => 'required|exists:stores,id',
        ]);

        // Attach store link (avoid duplicates)
        $warehouse->stores()->syncWithoutDetaching([$validated['store_id']]);

        return response()->json(['message' => __('messages.warehouse_store_linked')]);
    }

    // ── DOWNLOAD BROCHURE ────────────────────────────────────
    // GET /warehouses/{warehouse}/brochure

    public function downloadBrochure(Warehouse $warehouse)
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        if (! $warehouse->brochure || ! Storage::disk('public')->exists($warehouse->brochure)) {
            return back()->with('error', __('messages.warehouse_no_brochure'));
        }

        return Storage::disk('public')->download(
            $warehouse->brochure,
            $warehouse->name . '_brochure.' . pathinfo($warehouse->brochure, PATHINFO_EXTENSION)
        );
    }

    // ── Helper: city list ────────────────────────────────────
    private function cities(): array
    {
        return Province::all()->pluck('name')->toArray();
    }
}
