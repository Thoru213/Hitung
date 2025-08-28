<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HitungController;

Route::get('/hitung', [HitungController::class, 'index'])->name('hitung');
Route::post('/hitung', [HitungController::class, 'proses'])->name('hitung.proses');

Route::get('/', function () {
    return view('welcome');
});
