<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\FoodStallController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\Merchant\CategoryController as MerchantCategoryController;
use Illuminate\Support\Facades\Route;

// Root redirect
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated user route segments
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // CUSTOMER VIEW GROUP
    Route::prefix('customer')->name('customer.')->group(function () {
        Route::get('/dashboard', [OrderController::class, 'dashboard'])->name('dashboard');
        Route::post('/profile/update', [OrderController::class, 'updateProfile'])->name('profile.update');

        Route::get('/stalls', function() {
            $stalls = \App\Models\FoodStall::active()->get();
            return view('customer.stalls', compact('stalls'));
        })->name('stalls');
        
        Route::get('/stalls/{id}/menu', function($id) {
            $stall = \App\Models\FoodStall::findOrFail($id);
            $menuItems = $stall->menuItems()->with('category')->get();
            $categories = \App\Models\Category::all();
            return view('customer.menu', compact('stall', 'menuItems', 'categories'));
        })->name('menu');
        
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('/cart/add/{itemId}', [CartController::class, 'add'])->name('cart.add');
        Route::patch('/cart/update/{itemId}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/cart/remove/{itemId}', [CartController::class, 'remove'])->name('cart.remove');
        
        Route::get('/orders', [OrderController::class, 'index'])->name('orders');
        Route::post('/orders/place', [OrderController::class, 'store'])->name('orders.place');
        Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    });

    // ADMINISTRATOR CONTROL ROOM (Restricted via custom gates)
    Route::middleware('can:admin-only')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/orders', [AdminController::class, 'orders'])->name('orders.index');
        Route::patch('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.update-status');
        Route::resource('stalls', FoodStallController::class);
        Route::resource('menu-items', MenuItemController::class);
        Route::resource('categories', AdminCategoryController::class);

        // Merchant Management
        Route::get('/merchants', [UserController::class, 'merchantIndex'])->name('merchants.index');
        Route::get('/merchants/create', [UserController::class, 'merchantCreate'])->name('merchants.create');
        Route::post('/merchants', [UserController::class, 'merchantStore'])->name('merchants.store');
        Route::get('/merchants/{id}/edit', [UserController::class, 'merchantEdit'])->name('merchants.edit');
        Route::put('/merchants/{id}', [UserController::class, 'merchantUpdate'])->name('merchants.update');
        Route::delete('/merchants/{id}', [UserController::class, 'merchantDestroy'])->name('merchants.destroy');

        // General User Management
        Route::get('/users', [UserController::class, 'userIndex'])->name('users.index');
        Route::get('/users/{id}/edit', [UserController::class, 'userEdit'])->name('users.edit');
        Route::put('/users/{id}', [UserController::class, 'userUpdate'])->name('users.update');
        Route::delete('/users/{id}', [UserController::class, 'userDestroy'])->name('users.destroy');
    });

    // MERCHANT/STALL OWNER CONTROL ROOM (Restricted via custom gates)
    Route::middleware('can:merchant-only')->prefix('merchant')->name('merchant.')->group(function () {
        Route::get('/dashboard', [MerchantController::class, 'dashboard'])->name('dashboard');
        Route::get('/orders', [MerchantController::class, 'orders'])->name('orders.index');
        Route::get('/orders/{id}', [MerchantController::class, 'showOrder'])->name('orders.show');
        Route::patch('/orders/{id}/status', [MerchantController::class, 'updateOrderStatus'])->name('orders.update-status');
        
        Route::get('/menu-items', [MerchantController::class, 'menuItems'])->name('menu-items.index');
        Route::get('/menu-items/create', [MerchantController::class, 'createMenuItem'])->name('menu-items.create');
        Route::post('/menu-items', [MerchantController::class, 'storeMenuItem'])->name('menu-items.store');
        Route::get('/menu-items/{id}/edit', [MerchantController::class, 'editMenuItem'])->name('menu-items.edit');
        Route::put('/menu-items/{id}', [MerchantController::class, 'updateMenuItem'])->name('menu-items.update');
        Route::delete('/menu-items/{id}', [MerchantController::class, 'destroyMenuItem'])->name('menu-items.destroy');

        Route::resource('categories', MerchantCategoryController::class);
    });
});
