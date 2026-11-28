<?php

use App\Http\Controllers\AspirasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('welcome'));

Route::prefix('aspirasi')->name('aspirasi.')->group(function () {
    Route::get('/', [AspirasiController::class, 'index'])->name('index');
    Route::post('/', [AspirasiController::class, 'store'])->name('store');
    Route::get('/sukses/{aspirasi}', [AspirasiController::class, 'sukses'])->name('sukses');
    Route::get('/tracking', [AspirasiController::class, 'tracking'])->name('tracking');
    Route::post('/verify-nim', [AspirasiController::class, 'verifyNim'])
        ->middleware('throttle:30,1')
        ->name('verify-nim');
});

Route::prefix('admin/aspirasi')->name('admin.aspirasi.')->group(function () {
    Route::get('/', [AspirasiController::class, 'admin'])->name('index');
    Route::post('/{aspirasi}', [AspirasiController::class, 'adminUpdate'])->name('update');
});
