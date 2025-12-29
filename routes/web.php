<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    DashboardController, 
    RentalController, 
    ClotheController, 
    ProfileController, 
    CategoryController,
    AdminController,
    CartController
};

Route::get('/', function () {
    return view('welcome');
});

Route::post('/midtrans-callback', [RentalController::class, 'notification']);

Route::middleware(['auth', 'verified'])->group(function () {
    
    // --- PUSAT DASHBOARD (Admin, Staff, Client) ---
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/rentals/{id}/update-status', [DashboardController::class, 'updateStatus'])->name('rentals.updateStatus');
    Route::get('/my-rentals', [DashboardController::class, 'myRentals'])->name('user.rentals');

    // --- AREA KHUSUS ADMIN ---
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('clothes', ClotheController::class)->parameters(['clothes' => 'clothe'])->except(['show']);
        Route::resource('categories', CategoryController::class)->only(['index', 'store', 'destroy']);
        
        // Rute Settings agar tidak error RouteNotFound
        Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
        Route::post('/settings/update', [AdminController::class, 'updateShop'])->name('admin.shop.update');
    });

    // --- AREA STAFF & OPERASIONAL ---
    Route::get('/get-stock/{clotheId}/{size}', [ClotheController::class, 'getStock'])->name('clothes.getStock');

    // --- KERANJANG & CHECKOUT ---
    Route::controller(CartController::class)->group(function () {
        Route::get('/cart', 'index')->name('cart.index');
        Route::post('/cart', 'store')->name('cart.store');
        Route::post('/cart/add/{id}', 'add')->name('cart.add');
        Route::delete('/cart/{id}', 'destroy')->name('cart.destroy');
        Route::post('/cart/remove/{id}', 'remove')->name('cart.remove');
    });
    Route::post('/checkout/process', [RentalController::class, 'checkout'])->name('checkout.process');

    // --- DETAIL & PROFIL ---
    Route::get('/clothes/{clothe}', [ClotheController::class, 'show'])->name('clothes.show');
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });
});

require __DIR__ . '/auth.php';