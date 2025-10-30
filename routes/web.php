<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;

Route::get('/', function () {
    return view('home');
});

// Registration
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

// Login
Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store']);
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

// Profile routes (auth required)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Vehicle routes (separate page)
    Route::get('/vehicles', [ProfileController::class, 'vehicles'])->name('vehicles.index');
    Route::post('/vehicles', [ProfileController::class, 'storeVehicle'])->name('vehicles.store');
    Route::delete('/vehicles/{vehicle}', [ProfileController::class, 'destroyVehicle'])->name('vehicles.destroy');
    
    // Schedule routes
    Route::resource('schedules', ScheduleController::class);
    Route::post('schedules/{schedule}/downpayment', [ScheduleController::class, 'processDownpayment'])->name('schedules.downpayment');
    Route::get('/schedules/{schedule}/pay-downpayment', [App\Http\Controllers\ScheduleController::class, 'payDownpayment'])->name('schedules.payDownpayment');
    Route::post('/schedules/{schedule}/pay-downpayment', [App\Http\Controllers\ScheduleController::class, 'submitDownpayment'])->name('schedules.submitDownpayment');
});

// Admin panel (basic) - protect with auth for now
Route::middleware('auth')->get('/admin', [\App\Http\Controllers\AdminController::class, 'index'])->name('admin.index');
Route::middleware('auth')->get('/admin/schedules/{schedule}', [\App\Http\Controllers\AdminController::class, 'show'])->name('admin.schedules.show');
Route::middleware('auth')->post('/admin/schedules/{schedule}/confirm', [\App\Http\Controllers\AdminController::class, 'confirm'])->name('admin.schedules.confirm');
Route::middleware('auth')->post('/admin/schedules/{schedule}/reject', [\App\Http\Controllers\AdminController::class, 'reject'])->name('admin.schedules.reject');
Route::middleware('auth')->delete('/admin/schedules/{schedule}', [\App\Http\Controllers\AdminController::class, 'destroy'])->name('admin.schedules.destroy');

// Payment confirmation routes
Route::middleware('auth')->post('/admin/schedules/{schedule}/confirm-payment', [ScheduleController::class, 'confirmPayment'])->name('admin.schedules.confirm-payment');
Route::middleware('auth')->post('/admin/schedules/{schedule}/reject-payment', [ScheduleController::class, 'rejectPayment'])->name('admin.schedules.reject-payment');
