<?php

use App\Http\Controllers\MhsController;
use Illuminate\Support\Facades\Route;

// url utama default diarahkan ke tabel
Route::get('/', function () {
    return redirect()->route('mhs.data');
});

// url untuk menampilkan form
Route::get('/form', [MhsController::class, 'form'])->name('mhs.form');
// url untuk proses form
Route::post('/proses-form', [MhsController::class, 'prosesForm'])->name('proses.form');
// url untuk menampilkan tabel
Route::get('/data', [MhsController::class, 'data'])->name('mhs.data');
// url untuk menampilkan form edit
Route::get('/edit/{id}', [MhsController::class, 'edit'])->name('mhs.edit');
// url untuk proses form edit
Route::put('/update/{id}', [MhsController::class, 'update'])->name('mhs.update');
// url untuk proses form edit
Route::delete('/delete/{id}', [MhsController::class, 'delete'])->name('mhs.delete');
