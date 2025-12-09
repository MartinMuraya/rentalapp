<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\LandlordController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('home'); // create resources/views/home.blade.php
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/landlords', [LandlordController::class, 'index'])->name('landlords.index');
Route::get('/tenants', [TenantController::class, 'index'])->name('tenants.index');
Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');

Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

Route::view('/privacy-policy', 'privacy')->name('privacy');
Route::view('/terms-of-service', 'terms')->name('terms');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/landlords/create', [AdminDashboardController::class, 'createLandlord'])->name('admin.landlord.create');
    Route::post('/admin/landlords', [AdminDashboardController::class, 'storeLandlord'])->name('admin.landlord.store');
});

// Landlord Dashboard
Route::middleware(['auth', 'role:landlord'])->get('/landlord/dashboard', function () {
    return view('landlord.dashboard');
})->name('landlord.dashboard');

// Tenant Dashboard
Route::middleware(['auth', 'role:tenant'])->get('/tenant/dashboard', function () {
    return view('tenant.dashboard');
})->name('tenant.dashboard');

// User management routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users/{user}', [AdminDashboardController::class, 'showUser'])->name('user.show');
    Route::get('/users/{user}/edit', [AdminDashboardController::class, 'editUser'])->name('user.edit');
    Route::put('/users/{user}', [AdminDashboardController::class, 'updateUser'])->name('user.update');
    Route::delete('/users/{user}', [AdminDashboardController::class, 'destroyUser'])->name('user.destroy');
});

// Show the edit form for a user
Route::get('/admin/users/{user}/edit', [AdminDashboardController::class, 'editUser'])->name('admin.user.edit');

// Update the user
Route::put('/admin/users/{user}', [AdminDashboardController::class, 'updateUser'])->name('admin.user.update');

require __DIR__.'/auth.php';
