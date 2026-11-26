<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\EkskulController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\MemorialController;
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
Route::get('/memorial', [MemorialController::class, 'index']);
Route::get('/tentang', [BerandaController::class, 'tentang']);
Route::get('/ekskul', [EkskulController::class, 'index']);

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::redirect('/register', '/login');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'index']);
    Route::get('/siswa', fn () => view('admin.coming-soon', ['section' => 'Siswa']));
    Route::get('/kelas', fn () => view('admin.coming-soon', ['section' => 'Kelas']));
    Route::get('/galeri', fn () => view('admin.coming-soon', ['section' => 'Galeri']));
    Route::get('/guru', fn () => view('admin.coming-soon', ['section' => 'Guru']));
});
