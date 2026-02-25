<?php
use App\Http\Controllers\GolonganController;
use App\Http\Controllers\GajiController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\LemburController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('golongan', [GolonganController::class, 'index']);
Route::get('/golongan/tambah', [GolonganController::class, 'tambah']);
Route::get('/golongan/storetambah', [GolonganController::class, 'storetambah']);






Route::get('gaji', [GajiController::class, 'index']);
Route::get('lembur', [LemburController::class, 'index']);



Route::get('/pegawai', [PegawaiController::class, 'index']);
Route::get('/pegawai/tambah', [PegawaiController::class, 'tambah']);
Route::post('/pegawai/storetambah', [PegawaiController::class, 'storetambah']);

Route::get('/pegawai/edit/{id}', [PegawaiController::class, 'edit']);
Route::post('/pegawai/update', [PegawaiController::class, 'storeupdate']);

Route::get('/pegawai/delete/{id}',[PegawaiController::class, 'delete']);
