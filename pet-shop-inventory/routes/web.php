<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PetController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Customer\GroomingController;
use App\Http\Controllers\Customer\ShopController;
use App\Http\Controllers\Staff\InventoryController;
use App\Http\Controllers\Staff\SaleController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'staff' => redirect()->route('staff.sales.index'),
            default => redirect()->route('customer.shop'),
        };
    })->name('dashboard');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('dashboard', AdminDashboardController::class)->name('dashboard');
        Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('products', ProductController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('pets', PetController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('suppliers', SupplierController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('reports', ReportController::class)->name('reports');
    });

    Route::middleware('role:admin,staff')->prefix('staff')->name('staff.')->group(function () {
        Route::get('inventory', [InventoryController::class, 'index'])->name('inventory');
        Route::get('sales', [SaleController::class, 'index'])->name('sales.index');
        Route::post('sales', [SaleController::class, 'store'])->name('sales.store');
        Route::get('sales/{sale}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');
    });

    Route::prefix('shop')->name('customer.')->group(function () {
        Route::get('/', ShopController::class)->name('shop');
        Route::post('buy', [ShopController::class, 'buy'])->name('buy');
        Route::get('receipt/{sale}', [ShopController::class, 'receipt'])->name('receipt');
        Route::get('grooming', [GroomingController::class, 'create'])->name('grooming.create');
        Route::post('grooming', [GroomingController::class, 'store'])->name('grooming.store');
    });

    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';
