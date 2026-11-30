<?php

<<<<<<< HEAD
use App\Http\Controllers\WidiController;
=======
use App\Http\Controllers\AboutController;
use App\Http\Controllers\BagiaController;
use App\Http\Controllers\RomeoController;
>>>>>>> b85ec8f (Menambahkan about dan bagia.blade.php)
use App\Http\Controllers\TopupController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

// Halaman Pembuka: Profil Anggota Kelompok 5 (sebelum masuk ke web utama)
Route::get('/', function () {
    return view('portal'); // Ganti 'portal' jika nama file blade profil kelompokmu berbeda
})->name('home');

// Halaman Web Utama WRB.Store
Route::get('/topup', [TopupController::class, 'index'])->name('topup.index');
Route::post('/topup', [TopupController::class, 'store'])->name('topup.store');
<<<<<<< HEAD
Route::get('/widi', [WidiController::class, 'index'])->name('widi');
=======

// Rute Profil Anggota & About
Route::get('/tentang-saya', [AboutController::class, 'index'])->name('about');
Route::get('/bagia', [BagiaController::class, 'index'])->name('bagia');
>>>>>>> b85ec8f (Menambahkan about dan bagia.blade.php)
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