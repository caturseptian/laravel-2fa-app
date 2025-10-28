<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\TwoFactorChallengeController;
use App\Http\Controllers\Profile\TwoFactorController;
use App\Http\Middleware\EnsureTwoFactorIsVerified;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store']);
});

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Rute challenge (setelah login, sebelum full akses)
Route::middleware(['auth', 'throttle:6,1'])->group(function () {
    Route::get('/two-factor-challenge', [TwoFactorChallengeController::class, 'create'])
        ->name('twofactor.challenge.create');
    Route::post('/two-factor-challenge', [TwoFactorChallengeController::class, 'store'])
        ->name('twofactor.challenge.store');
});

// Area profile yang dikunci 2FA
Route::prefix('profile')->name('profile.')->middleware([
    'auth',
    EnsureTwoFactorIsVerified::class, // ← ini dia
])->group(function () {
    Route::get('/security/2fa', [TwoFactorController::class, 'edit'])->name('2fa.edit');
    Route::post('/security/2fa/enable', [TwoFactorController::class, 'enable'])->name('2fa.enable');
    Route::post('/security/2fa/disable', [TwoFactorController::class, 'disable'])->name('2fa.disable');
    Route::post('/security/2fa/recovery', [TwoFactorController::class, 'regenerateRecovery'])->name('2fa.recovery.regen');
});
