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
Route::get('/widi', [WidiController::class, 'index'])->name('widi');
Route::get('/romeo', [RomeoController::class, 'index'])->name('romeo');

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