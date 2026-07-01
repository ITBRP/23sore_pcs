<?php

use App\Http\Controllers\MhsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return env('APP_NAME');
});

Route::get('/form', [MhsController::class, 'form']);
Route::post('/form-proses', [MhsController::class, 'prosesForm'])->name('proses.form');
Route::get('/data', [MhsController::class, 'data']);
