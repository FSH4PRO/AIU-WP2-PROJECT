<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HrEmployeeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/lang/{locale}', function ($locale) {
    if (! in_array($locale, ['en', 'ar'])) {
        abort(404);
    }

    session(['locale' => $locale]);

    return redirect()->back() ?? redirect()->route('dashboard');
})->name('locale.switch');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['web'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/hr/employees', [HrEmployeeController::class, 'index'])->name('hr.index');

    Route::get('/api/hr/employees', [HrEmployeeController::class, 'search'])->name('hr.search');
    Route::get('/api/hr/employees/{employee}', [HrEmployeeController::class, 'show'])->name('hr.show');
    Route::post('/api/hr/employees', [HrEmployeeController::class, 'store'])->name('hr.store');
    Route::put('/api/hr/employees/{employee}', [HrEmployeeController::class, 'update'])->name('hr.update');
    Route::delete('/api/hr/employees/{employee}', [HrEmployeeController::class, 'destroy'])->name('hr.destroy');

    Route::get('/hr/structure', [App\Http\Controllers\HrStructureController::class, 'index'])->name('hr.structure');
    Route::post('/hr/structure/departments', [App\Http\Controllers\HrStructureController::class, 'storeDepartment'])->name('hr.structure.departments.store');
    Route::delete('/hr/structure/departments/{department}', [App\Http\Controllers\HrStructureController::class, 'destroyDepartment'])->name('hr.structure.departments.destroy');
    Route::post('/hr/structure/roles', [App\Http\Controllers\HrStructureController::class, 'storeRole'])->name('hr.structure.roles.store');
    Route::delete('/hr/structure/roles/{role}', [App\Http\Controllers\HrStructureController::class, 'destroyRole'])->name('hr.structure.roles.destroy');

    // Products Management
    Route::get('/products/warehouse/{name}', [ProductController::class, 'byWarehouse'])->name('products.warehouse');
    Route::get('/products/store/{name}', [ProductController::class, 'byStore'])->name('products.byStore');
    Route::resource('products', ProductController::class);

    // Store Branch Management
    Route::resource('stores', StoreController::class);
});
