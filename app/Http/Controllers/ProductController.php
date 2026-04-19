<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display the products list with search and filters
     */
    public function index(Request $request)
    {
        if (!$this->authorizeSession()) {
            return redirect()->route('login');
        }

        $query = Product::with(['stores', 'warehouses']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $products = $query->latest()->get();

        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product
     * Only accessible by staff (department employees)
     */
    public function create()
    {
        if (!$this->authorizeSession()) {
            return redirect()->route('login');
        }

        $stores = Store::all();
        $warehouses = Warehouse::all();

        return view('products.create', compact('stores', 'warehouses'));
    }

    /**
     * Store a newly created product
     * Only accessible by staff (department employees)
     */
    public function store(Request $request)
    {
        if (!$this->authorizeSession()) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:products,name'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'warehouse_id' => ['nullable', 'exists:warehouses,id'],
            'store_ids' => ['nullable', 'array'],
            'store_ids.*' => ['exists:stores,id'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $validated['image'] = 'uploads/' . $filename;
        }

        // Create product
        $product = Product::create([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'description' => $validated['description'] ?? null,
            'image' => $validated['image'] ?? null,
        ]);

        // Sync relationships
        if (!empty($validated['warehouse_id'])) {
            $product->warehouses()->sync([$validated['warehouse_id']]);
        }

        if (!empty($validated['store_ids'])) {
            $product->stores()->sync($validated['store_ids']);
        }

        return redirect()
            ->route('products.index')
            ->with('success', __('messages.product_created_success'));
    }

    /**
     * Display the specified product details
     */
    public function show(Product $product)
    {
        if (!$this->authorizeSession()) {
            return redirect()->route('login');
        }

        $product->load(['stores', 'warehouses']);

        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product
     * Only accessible by staff (department employees)
     */
    public function edit(Product $product)
    {
        if (!$this->authorizeSession()) {
            return redirect()->route('login');
        }

        $product->load(['stores', 'warehouses']);
        $stores = Store::all();
        $warehouses = Warehouse::all();

        return view('products.edit', compact('product', 'stores', 'warehouses'));
    }

    /**
     * Update the specified product
     * Only accessible by staff (department employees)
     */
    public function update(Request $request, Product $product)
    {
        if (!$this->authorizeSession()) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'warehouse_id' => ['nullable', 'exists:warehouses,id'],
            'store_ids' => ['nullable', 'array'],
            'store_ids.*' => ['exists:stores,id'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $validated['image'] = 'uploads/' . $filename;
        }

        // Update product
        $product->update([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'description' => $validated['description'] ?? null,
            'image' => $validated['image'] ?? $product->image,
        ]);

        // Sync relationships
        $product->warehouses()->sync(!empty($validated['warehouse_id']) ? [$validated['warehouse_id']] : []);
        $product->stores()->sync(!empty($validated['store_ids']) ? $validated['store_ids'] : []);

        return redirect()
            ->route('products.index')
            ->with('success', __('messages.product_updated_success'));
    }

    /**
     * Delete the specified product
     * Only accessible by department manager
     * Cannot delete if linked to stores or warehouses
     */
    public function destroy(Product $product)
    {
        if (!$this->authorizeSession()) {
            return redirect()->route('login');
        }

        // Check if product is linked to stores or warehouses
        if ($product->stores()->count() > 0 || $product->warehouses()->count() > 0) {
            return redirect()
                ->route('products.index')
                ->with('error', __('messages.product_cannot_delete_linked'));
        }

        // Delete image if exists
        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }

        // Detach relationships (safety measure)
        $product->warehouses()->detach();
        $product->stores()->detach();

        // Delete product
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', __('messages.product_deleted_success'));
    }

    /**
     * Get products by warehouse name
     */
    public function byWarehouse($name)
    {
        if (!$this->authorizeSession()) {
            return redirect()->route('login');
        }

        $products = Product::with(['stores', 'warehouses'])
            ->whereHas('warehouses', function ($query) use ($name) {
                $query->where('name', $name);
            })
            ->latest()
            ->get();

        return view('products.index', compact('products'));
    }

    /**
     * Get products by store name
     */
    public function byStore($name)
    {
        if (!$this->authorizeSession()) {
            return redirect()->route('login');
        }

        $products = Product::with(['stores', 'warehouses'])
            ->whereHas('stores', function ($query) use ($name) {
                $query->where('name', $name);
            })
            ->latest()
            ->get();

        return view('products.index', compact('products'));
    }
}
