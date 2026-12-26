<?php

use App\Http\Controllers\Cmms\DashboardController;
use App\Http\Controllers\Cmms\VesselController;
use App\Http\Controllers\Cmms\EquipmentController;
use App\Http\Controllers\Cmms\WorkOrderController;
use App\Http\Controllers\Cmms\SparePartController;
use Illuminate\Support\Facades\Route;

// Authenticated CMMS routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Vessels & Equipment
    Route::resource('vessels', VesselController::class);
    Route::get('vessels/{vessel}/equipment', [VesselController::class, 'equipment'])->name('vessels.equipment');

    // Work Orders
    Route::resource('work-orders', WorkOrderController::class);
    Route::get('work-orders/{workOrder}/attach-parts', [WorkOrderController::class, 'attachParts'])->name('work-orders.attach-parts');
    Route::post('work-orders/{workOrder}/complete', [WorkOrderController::class, 'complete'])->name('work-orders.complete');
    Route::post('work-orders/{workOrder}/parts', [WorkOrderController::class, 'updateParts'])->name('work-orders.parts');

    // Spare Parts Inventory
    Route::resource('spare-parts', SparePartController::class);
    Route::post('/spare-parts/{sparePart}/restock', [SparePartController::class, 'restock'])->name('spare-parts.restock');
});

// Login routes
Route::get('/login', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'login']);

// Registration routes
Route::get('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'register']);

// Password reset routes
Route::get('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showRequestForm'])->name('password.request');
Route::post('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'submitRequestForm']);
Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'submitResetForm']);
