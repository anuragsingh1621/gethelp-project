<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrController;
use App\Http\Controllers\ScanController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SetPasswordController;

Route::get('/', function () {
    return (auth()->check()) 
        ? redirect()->route('dashboard')
        : redirect()->route('login'); 
    
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::post('/dashboard/save-details', [ProfileController::class, 'saveDetails'])->name('dashboard.save.details');
Route::post('/dashboard/save-vehicle', [ProfileController::class, 'saveVehicle'])->name('dashboard.save.vehicle')->middleware('auth');

Route::get('/scan/{user}', [ScanController::class, 'showForm'])->name('scan.form');
Route::post('/scan/{user}', [ScanController::class, 'handleScan'])->name('scan.handleScan');

Route::get('/set-password/{user}', [SetPasswordController::class, 'showSetPasswordForm'])
    ->name('set-password');

Route::post('/set-password/{user}', [SetPasswordController::class, 'setPassword'])
    ->name('set-password.submit');


Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
require __DIR__ . '/auth.php';
