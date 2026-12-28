<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\MitraFoodController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/home', function () {
        return match (auth()->user()->role) {
            'mitra' => redirect()->route('mitra.foods.index'),
            'komunitas' => redirect()->route('komunitas.index'),
            default => redirect()->route('umum.index'),
        };
    })->name('home');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Mitra Kuliner
    Route::prefix('mitra')->name('mitra.')->group(function () {
        Route::resource('foods', MitraFoodController::class);
        Route::get('/claims', [ClaimController::class, 'mitraClaims'])->name('claims.index');
        Route::get('/getClaims', [ClaimController::class, 'getData'])->name('claims.data');
        Route::get('/verify', [MitraFoodController::class, 'showVerifyForm'])->name('verify.form');
        Route::post('/verify', [MitraFoodController::class, 'verifyCode'])->name('verify.check');
        Route::patch('/claims/{claim}/complete', [MitraFoodController::class, 'completeClaim'])->name('claims.complete');
    });

    // Masyarakat Umum & Komunitas
    Route::get('/jelajah', [ClaimController::class, 'catalogUmum'])->name('umum.index');
    Route::get('/donasi', [ClaimController::class, 'catalogKomunitas'])->name('komunitas.index');
    Route::get('/my-claims', [ClaimController::class, 'myClaims'])->name('claims.my');
    Route::post('/foods/{food}/claim', [ClaimController::class, 'store'])->name('claims.store');
    Route::get('/claims/{claim}', [ClaimController::class, 'show'])->name('claims.show');
use App\Http\Controllers\ClaimController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/umum', [ClaimController::class, 'catalogUmum'])->name('umum.index');
    Route::get('/komunitas', [ClaimController::class, 'catalogKomunitas'])->name('komunitas.index');
    Route::post('/foods/{food}/claim', [ClaimController::class, 'store'])->name('claims.store');
    Route::get('/claims/{claim}', [ClaimController::class, 'show'])->name('claims.show');
    Route::get('/my-claims', [ClaimController::class, 'myClaims'])->name('claims.my');

    Route::prefix('mitra/claims')->name('mitra.claims.')->group(function () {
        Route::get('/', [ClaimController::class, 'mitraClaims'])->name('index');
        Route::get('/data', [ClaimController::class, 'getData'])->name('data');
    });
});
