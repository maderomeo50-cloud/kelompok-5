<?php

use App\Http\Controllers\BagiaController;
use App\Http\Controllers\RomeoController;
use App\Http\Controllers\TopupController;
use App\Http\Controllers\WidiController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('portal');
})->name('home');

Route::get('/topup', [TopupController::class, 'index'])->name('topup.index');
Route::post('/topup', [TopupController::class, 'store'])->name('topup.store');
Route::get('/bagia', [BagiaController::class, 'index'])->name('bagia');
Route::post('/bagia/projects', [BagiaController::class, 'store'])->name('bagia.store');
Route::put('/bagia/projects/{project}', [BagiaController::class, 'update'])->name('bagia.update');
Route::delete('/bagia/projects/{project}', [BagiaController::class, 'destroy'])->name('bagia.destroy');
Route::get('/romeo', [RomeoController::class, 'index'])->name('romeo');
// Route Halaman & CRUD Widi
Route::get('/widi', [WidiController::class, 'index'])->name('widi');
Route::post('/widi/projects', [WidiController::class, 'store'])->name('widi.store');
Route::put('/widi/projects/{project}', [WidiController::class, 'update'])->name('widi.update');
Route::delete('/widi/projects/{project}', [WidiController::class, 'destroy'])->name('widi.destroy');

// Route Halaman & CRUD Romeo
Route::get('/romeo', [RomeoController::class, 'index'])->name('romeo');
Route::post('/romeo/projects', [RomeoController::class, 'store'])->name('romeo.store');
Route::put('/romeo/projects/{project}', [RomeoController::class, 'update'])->name('romeo.update');
Route::delete('/romeo/projects/{project}', [RomeoController::class, 'destroy'])->name('romeo.destroy');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';