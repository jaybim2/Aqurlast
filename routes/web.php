<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index']);

Route::get('/angkatan', [SiswaController::class, 'angkatan']);
Route::get('/angkatan/{slug}', [SiswaController::class, 'showKelas']);
Route::get('/siswa', [SiswaController::class, 'index']);

// Route publik sementara sebelum halaman T07-T12 dibuat
Route::get('/siswa/{slug}', fn (string $slug) => view('coming-soon', ['title' => 'Detail Siswa']));
Route::get('/sejarah', fn () => view('coming-soon', ['title' => 'Sejarah Angkatan']));
Route::get('/galeri', fn () => view('coming-soon', ['title' => 'Galeri']));
Route::get('/guru', fn () => view('coming-soon', ['title' => 'Guru & TU']));
Route::get('/memorial', fn () => view('coming-soon', ['title' => 'Memorial']));
Route::get('/tentang', fn () => view('coming-soon', ['title' => 'Tentang']));

Route::prefix('admin')->group(function () {
    Route::get('/', fn () => view('admin.dashboard'));
    Route::get('/siswa', fn () => view('admin.coming-soon', ['section' => 'Siswa']));
    Route::get('/kelas', fn () => view('admin.coming-soon', ['section' => 'Kelas']));
    Route::get('/galeri', fn () => view('admin.coming-soon', ['section' => 'Galeri']));
    Route::get('/guru', fn () => view('admin.coming-soon', ['section' => 'Guru']));
});
