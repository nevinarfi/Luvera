<?php

use App\Http\Controllers\EventOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('luvera');
});

Route::post('/pesanan', [EventOrderController::class, 'store'])->name('pesanan.store');
