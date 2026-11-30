<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\TopupController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', [TopupController::class, 'index'])->name('home');
Route::get('/topup', [TopupController::class, 'index'])->name('topup.index');
Route::post('/topup', [TopupController::class, 'store'])->name('topup.store');
Route::get('/tentang-saya', [AboutController::class, 'index'])->name('about');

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