<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HrEmployeeController;
use App\Http\Controllers\MarketingController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\HrStructureController;
use Illuminate\Support\Facades\Route;

// --- المسارات العامة ---
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/lang/{locale}', function ($locale) {
    if (! in_array($locale, ['en', 'ar'])) { abort(404); }
    session(['locale' => $locale]);
    return redirect()->back() ?? redirect()->route('dashboard');
})->name('locale.switch');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- المسارات المحمية بميدلوير Web و Auth ---

    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── الكتلة 1: الموارد البشرية (HR) ──────────────────────────
    // صلاحيات الموظف (إدخال، بحث، عرض) [cite: 20, 21]
    Route::get('/hr/employees', [HrEmployeeController::class, 'index'])->middleware('access:employee,HR')->name('hr.index');
    Route::get('/api/hr/employees', [HrEmployeeController::class, 'search'])->middleware('access:employee,HR')->name('hr.search');
    Route::get('/api/hr/employees/{employee}', [HrEmployeeController::class, 'show'])->middleware('access:employee,HR')->name('hr.show');
    Route::post('/api/hr/employees', [HrEmployeeController::class, 'store'])->middleware('access:employee,HR')->name('hr.store');
    Route::put('/api/hr/employees/{employee}', [HrEmployeeController::class, 'update'])->middleware('access:employee,HR')->name('hr.update');

    // صلاحيات المدير (الحذف وإدارة الهيكلية) [cite: 22, 23, 24]
    Route::delete('/api/hr/employees/{employee}', [HrEmployeeController::class, 'destroy'])->middleware('access:manager,HR')->name('hr.destroy');
    Route::get('/hr/structure', [HrStructureController::class, 'index'])->middleware('access:manager,HR')->name('hr.structure');
    Route::post('/hr/structure/departments', [HrStructureController::class, 'storeDepartment'])->middleware('access:manager,HR')->name('hr.structure.departments.store');
    Route::delete('/hr/structure/departments/{department}', [HrStructureController::class, 'destroyDepartment'])->middleware('access:manager,HR')->name('hr.structure.departments.destroy');
    Route::post('/hr/structure/roles', [HrStructureController::class, 'storeRole'])->middleware('access:manager,HR')->name('hr.structure.roles.store');
    Route::delete('/hr/structure/roles/{role}', [HrStructureController::class, 'destroyRole'])->middleware('access:manager,HR')->name('hr.structure.roles.destroy');

    // ── الكتلة 5: إدارة المنتجات (Products) ──────────────────────
    Route::get('/products', [ProductController::class, 'index'])->middleware('access:employee,products')->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->middleware('access:employee,products')->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->middleware('access:employee,products')->name('products.store');
    Route::get('/products/{product}', [ProductController::class, 'show'])->middleware('access:employee,products')->name('products.show');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->middleware('access:employee,products')->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->middleware('access:employee,products')->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->middleware('access:manager,products')->name('products.destroy');
    
    Route::get('/products/warehouse/{name}', [ProductController::class, 'byWarehouse'])->middleware('access:employee,products')->name('products.warehouse');
    Route::get('/products/store/{name}', [ProductController::class, 'byStore'])->middleware('access:employee,products')->name('products.byStore');

    // ── الكتلة 3: إدارة فروع المتجر (Stores) ──────────────────────
    Route::get('/stores', [StoreController::class, 'index'])->middleware('access:employee,stores')->name('stores.index');
    Route::get('/stores/create', [StoreController::class, 'create'])->middleware('access:employee,stores')->name('stores.create');
    Route::post('/stores', [StoreController::class, 'store'])->middleware('access:employee,stores')->name('stores.store');
    Route::get('/stores/{store}', [StoreController::class, 'show'])->middleware('access:employee,stores')->name('stores.show');
    Route::get('/stores/{store}/edit', [StoreController::class, 'edit'])->middleware('access:employee,stores')->name('stores.edit');
    Route::put('/stores/{store}', [StoreController::class, 'update'])->middleware('access:employee,stores')->name('stores.update');
    Route::delete('/stores/{store}', [StoreController::class, 'destroy'])->middleware('access:manager,stores')->name('stores.destroy');

    // ── الكتلة 2: إدارة الزبائن والتسويق (Customer & Marketing) ──
    Route::get('/customers', [CustomerController::class, 'index'])->middleware('access:employee,marketing')->name('customers.index');
    Route::get('/customers/create', [CustomerController::class, 'create'])->middleware('access:employee,marketing')->name('customers.create');
    Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->middleware('access:employee,marketing')->name('customers.edit');

    Route::get('/api/customers', [CustomerController::class, 'search'])->middleware('access:employee,marketing')->name('customers.search');
    Route::get('/api/customers/{customer}', [CustomerController::class, 'show'])->middleware('access:employee,marketing')->name('customers.show');
    Route::post('/api/customers', [CustomerController::class, 'store'])->middleware('access:employee,marketing')->name('customers.store');
    Route::put('/api/customers/{customer}', [CustomerController::class, 'update'])->middleware('access:employee,marketing')->name('customers.update');
    
    // المدير فقط يغير الحالة ويحذف [cite: 45]
    Route::delete('/api/customers/{customer}', [CustomerController::class, 'destroy'])->middleware('access:manager,marketing')->name('customers.destroy');
    Route::patch('/api/customers/{customer}/status', [CustomerController::class, 'changeStatus'])->middleware('access:manager,marketing')->name('customers.status');

    Route::get('/marketing', [MarketingController::class, 'index'])->middleware('access:employee,marketing')->name('marketing.index');
    Route::get('/marketing/gifts', [MarketingController::class, 'gifts'])->middleware('access:employee,marketing')->name('marketing.gifts');
    Route::post('/api/marketing/assign', [MarketingController::class, 'assignOfficer'])->middleware('access:manager,marketing')->name('marketing.assign');
    Route::post('/api/marketing/gifts', [MarketingController::class, 'sendGift'])->middleware('access:employee,marketing')->name('marketing.gifts.send');

    // ── الكتلة 4: إدارة المستودعات (Warehouse Management) ──────
    Route::get('/warehouses', [WarehouseController::class, 'index'])->middleware('access:employee,warehouses')->name('warehouses.index');
    Route::get('/warehouses/create', [WarehouseController::class, 'create'])->middleware('access:employee,warehouses')->name('warehouses.create');
    Route::get('/warehouses/{warehouse}', [WarehouseController::class, 'show'])->middleware('access:employee,warehouses')->name('warehouses.show');
    Route::get('/warehouses/{warehouse}/edit', [WarehouseController::class, 'edit'])->middleware('access:employee,warehouses')->name('warehouses.edit');

    Route::get('/api/warehouses', [WarehouseController::class, 'search'])->middleware('access:employee,warehouses')->name('warehouses.search');
    Route::get('/api/warehouses/{warehouse}', [WarehouseController::class, 'showApi'])->middleware('access:employee,warehouses')->name('warehouses.showApi');
    Route::post('/api/warehouses', [WarehouseController::class, 'store'])->middleware('access:employee,warehouses')->name('warehouses.store');
    Route::put('/api/warehouses/{warehouse}', [WarehouseController::class, 'update'])->middleware('access:employee,warehouses')->name('warehouses.update');
    
    // المدير فقط يحذف ويخصص موظفين [cite: 60, 61]
    Route::delete('/api/warehouses/{warehouse}', [WarehouseController::class, 'destroy'])->middleware('access:manager,warehouses')->name('warehouses.destroy');
    Route::post('/api/warehouses/{warehouse}/assign', [WarehouseController::class, 'assignStaff'])->middleware('access:manager,warehouses')->name('warehouses.assign');
    Route::post('/api/warehouses/{warehouse}/link-store', [WarehouseController::class, 'linkStore'])->middleware('access:manager,warehouses')->name('warehouses.linkStore');
    Route::get('/warehouses/{warehouse}/brochure', [WarehouseController::class, 'downloadBrochure'])->middleware('access:employee,warehouses')->name('warehouses.brochure');
