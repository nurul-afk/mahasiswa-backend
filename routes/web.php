<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RuanganWebController;
use App\Http\Controllers\Api\JadwalController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Web routes untuk sistem informasi akademik
|
*/

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Ruangan
Route::post('/ruangan', [RuanganWebController::class, 'store'])->name('ruangan.store');
Route::get('/ruangan/{id}/edit', [RuanganWebController::class, 'edit'])->name('ruangan.edit');
Route::put('/ruangan/{id}', [RuanganWebController::class, 'update'])->name('ruangan.update');
Route::get('/ruangan/{id}', [RuanganWebController::class, 'show'])->name('ruangan.show');
Route::delete('/ruangan/{id}', [RuanganWebController::class, 'destroy'])->name('ruangan.destroy');
Route::resource('ruangan', RuanganWebController::class);

// Jadwal
//Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
//Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
