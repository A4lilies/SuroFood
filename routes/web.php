<?php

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
