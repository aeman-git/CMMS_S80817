<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->get('/', [\App\Http\Controllers\Cmms\DashboardController::class, 'index'])->name('dashboard');

Route::middleware('auth')->get('/dashboard', [\App\Http\Controllers\Cmms\DashboardController::class, 'index'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/cmms.php';

require __DIR__.'/auth.php';
