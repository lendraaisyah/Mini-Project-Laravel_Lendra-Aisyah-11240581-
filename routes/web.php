<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\CatatanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/halo',function () {
    return "Halo Mahasiswa Laravel";
});

Route::get('/dosen',function () {
    return "Halo Dosenku";
});

Route::get('/kelas',function () {
    return "Pemrograman Web
Laravel";
});

Route::get('/mahasiswa', function () {
    return view('mahasiswa');
});

Route::get('/profil', function () {
    return view('profil');
});

Route::get('/data-mahasiswa', [MahasiswaController::class, 'index']);

Route::get('/catatan', [CatatanController::class, 'index']);

Route::get('/catatan/create', [CatatanController::class, 'create']);

Route::post('/catatan', [CatatanController::class, 'store']);

Route::delete('/catatan/{id}', [CatatanController::class, 'destroy']);

Route::get('/catatan/{id}/edit', [CatatanController::class, 'edit']);
Route::put('/catatan/{id}', [CatatanController::class, 'update']);