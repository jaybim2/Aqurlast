<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->group(function () {
    Route::get('/', fn () => view('admin.dashboard'));
    Route::get('/siswa', fn () => view('admin.coming-soon', ['section' => 'Siswa']));
    Route::get('/kelas', fn () => view('admin.coming-soon', ['section' => 'Kelas']));
    Route::get('/galeri', fn () => view('admin.coming-soon', ['section' => 'Galeri']));
    Route::get('/guru', fn () => view('admin.coming-soon', ['section' => 'Guru']));
});
