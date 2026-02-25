<?php
use App\Http\Controllers\MapelController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\PamongController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('kelas', [KelasController::class, 'index']);
Route::get('siswa', [SiswaController::class, 'index']);
Route::get('pamong',[PamongController::class, 'index']);
Route::get('mapel',[MapelController::class, 'index']);
