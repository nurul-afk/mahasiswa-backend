<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MahasiswaController;
use App\Http\Controllers\Api\DosenController;
use App\Http\Controllers\Api\MataKuliahController;
use App\Http\Controllers\Api\NilaiController;
use App\Http\Controllers\Api\RuanganController;
use App\Http\Controllers\Api\JadwalController; // ✅ ini WAJIB betul!

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::apiResource('mahasiswa', MahasiswaController::class);
Route::apiResource('dosen', DosenController::class);
Route::apiResource('mata-kuliah', MataKuliahController::class);
Route::apiResource('nilai', NilaiController::class);
Route::apiResource('ruangans', RuanganController::class);
Route::apiResource('jadwal', JadwalController::class); // ✅ ini juga
