<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SejarahController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index']);

Route::get('/sejarah', [SejarahController::class, 'index']);
Route::get('/angkatan', [SiswaController::class, 'angkatan']);
Route::get('/angkatan/{slug}', [SiswaController::class, 'showKelas']);
Route::get('/siswa', [SiswaController::class, 'index']);
Route::get('/siswa/{slug}', [SiswaController::class, 'show']);
Route::get('/galeri', [GaleriController::class, 'index']);
Route::get('/galeri/{slug}', [GaleriController::class, 'show']);
Route::get('/guru', [GuruController::class, 'index']);
Route::get('/tentang', [BerandaController::class, 'tentang']);

// Route publik sementara sebelum halaman T11-T12 dibuat
Route::get('/memorial', fn () => view('coming-soon', ['title' => 'Memorial']));

Route::prefix('admin')->group(function () {
    Route::get('/', fn () => view('admin.dashboard'));
    Route::get('/siswa', fn () => view('admin.coming-soon', ['section' => 'Siswa']));
    Route::get('/kelas', fn () => view('admin.coming-soon', ['section' => 'Kelas']));
    Route::get('/galeri', fn () => view('admin.coming-soon', ['section' => 'Galeri']));
    Route::get('/guru', fn () => view('admin.coming-soon', ['section' => 'Guru']));
});
