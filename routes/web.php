<?php

use App\Http\Controllers\MhsController;
use Illuminate\Support\Facades\Route;


Route::get('/form', [MhsController::class, 'form']);
Route::get('/data', [MhsController::class, 'data']);
