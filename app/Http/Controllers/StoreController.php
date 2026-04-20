<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Province;
use App\Models\Store;
use App\Services\StoreService;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    protected StoreService $service;

    public function __construct(StoreService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        $query = Store::with(['products', 'warehouses', 'employees.role']);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('governorate')) {
            $query->where('city', $request->governorate);
        }

        $stores = $query->latest()->get();
        $governorates = Store::query()
            ->whereNotNull('city')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        return view('stores.index', compact('stores', 'governorates'));
    }

    public function create()
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        $managers = Employee::with('role')
            ->whereHas('role', fn ($query) => $query->where('name', 'manager'))
            ->get();

        $staff = Employee::with('role')
            ->whereHas('role', fn ($query) => $query->where('name', 'employee'))
            ->get();

        $provinces = Province::get();

        return view('stores.create', compact('managers', 'staff' , 'provinces'));
    }

    public function store(Request $request)
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:stores,name'],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:50'],
            'brochure' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,gif,webp', 'max:5120'],
            'manager_id' => ['nullable', 'exists:personal_information,id'],
            'staff_ids' => ['nullable', 'array'],
            'staff_ids.*' => ['exists:personal_information,id'],
        ]);

        $this->service->createStore($validated, $request->file('brochure'));

        return redirect()
            ->route('stores.index')
            ->with('success', __('messages.store_created_success'));
    }

    public function show(Store $store)
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        $store->load(['products', 'warehouses', 'employees.role']);

        return view('stores.show', compact('store'));
    }

    public function edit(Store $store)
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        $store->load(['products', 'warehouses', 'employees.role']);

        $managers = Employee::with('role')
            ->whereHas('role', fn ($query) => $query->where('name', 'manager'))
            ->get();

        $staff = Employee::with('role')
            ->whereHas('role', fn ($query) => $query->where('name', 'employee'))
            ->get();

        $provinces = Province::get();

        return view('stores.edit', compact('store', 'managers', 'staff', 'provinces'));
    }

    public function update(Request $request, Store $store)
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:stores,name,' . $store->id],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:50'],
            'brochure' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,gif,webp', 'max:5120'],
            'manager_id' => ['nullable', 'exists:personal_information,id'],
            'staff_ids' => ['nullable', 'array'],
            'staff_ids.*' => ['exists:personal_information,id'],
        ]);

        $this->service->updateStore($store, $validated, $request->file('brochure'));

        return redirect()
            ->route('stores.index')
            ->with('success', __('messages.store_updated_success'));
    }

    public function destroy(Store $store)
    {
        if (! $this->authorizeSession()) {
            return redirect()->route('login');
        }

        if (session('role_name') !== 'manager') {
            return redirect()
                ->route('stores.index')
                ->with('error', __('messages.unauthorized'));
        }

        try {
            $this->service->deleteStore($store);
        } catch (\RuntimeException $exception) {
            return redirect()
                ->route('stores.index')
                ->with('error', __('messages.store_cannot_delete_linked'));
        }

        return redirect()
            ->route('stores.index')
            ->with('success', __('messages.store_deleted_success'));
    }
}
