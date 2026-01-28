<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PendaftarController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\SeleksiController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/register', [AuthController::class, 'registerPage']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/daftar', [PendaftarController::class, 'create'])->name('daftar');
Route::post('/daftar', [PendaftarController::class, 'store'])->name('daftar.store');

// SISWA
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->group(function () {

    Route::get('/dashboard', function () {
        return view('siswa.dashboard');
    });

    Route::get('/pendaftar', [PendaftarController::class, 'indexSiswa'])
        ->name('siswa.pendaftar');

    Route::get('/pendaftar/create', [PendaftarController::class, 'create'])
        ->name('siswa.pendaftar.create');

    Route::post('/pendaftar', [PendaftarController::class, 'store'])
        ->name('siswa.pendaftar.store');

    Route::get('/pendaftar/detail', [PendaftarController::class, 'showSiswa'])
        ->name('siswa.pendaftar.show');

    Route::get('/pendaftar/edit', [PendaftarController::class, 'editSiswa'])
        ->name('siswa.pendaftar.edit');

    Route::put('/pendaftar', [PendaftarController::class, 'updateSiswa'])
        ->name('siswa.pendaftar.update');

});

// PANITIA
Route::middleware(['auth', 'role:panitia'])->prefix('panitia')->group(function () {
    Route::get('/dashboard', function () {
        return view('panitia.dashboard');
    });

    Route::resource('pendaftar', PendaftarController::class)
        ->only(['index', 'show', 'edit', 'update'])
        ->names(['index' => 'panitia.pendaftar.index', 'show' => 'panitia.pendaftar.show', 'edit' => 'panitia.pendaftar.edit', 'update' => 'panitia.pendaftar.update']);

    Route::resource('berkas', BerkasController::class)
        ->only(['index', 'show', 'destroy'])
        ->names(['index' => 'panitia.berkas.index', 'show' => 'panitia.berkas.show', 'destroy' => 'panitia.berkas.destroy']);

    Route::resource('seleksi', SeleksiController::class)
        ->only(['index', 'edit', 'update'])
        ->names(['index' => 'panitia.seleksi.index', 'edit' => 'panitia.seleksi.edit', 'update' => 'panitia.seleksi.update']);

    Route::get('/pendaftar/export/excel', [PendaftarController::class, 'exportExcel'])
    ->name('panitia.pendaftar.export.excel');

    Route::get('/pendaftar/export/pdf', [PendaftarController::class, 'exportPdf'])
    ->name('panitia.pendaftar.export.pdf');
});

// ADMIN
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    });

    Route::get('/pendaftar/trash', [PendaftarController::class, 'trash'])
    ->name('admin.pendaftar.trash');

    Route::post('/pendaftar/{id}/restore', [PendaftarController::class, 'restore'])
        ->name('admin.pendaftar.restore');

    Route::delete('/pendaftar/{id}/force', [PendaftarController::class, 'forceDelete'])
        ->name('admin.pendaftar.force');

    Route::resource('pendaftar', PendaftarController::class)
        ->names(['index' => 'admin.pendaftar.index', 'create' => 'admin.pendaftar.create', 'store' => 'admin.pendaftar.store', 'show' => 'admin.pendaftar.show', 'edit' => 'admin.pendaftar.edit', 'update' => 'admin.pendaftar.update', 'destroy' => 'admin.pendaftar.destroy']);

    Route::resource('berkas', BerkasController::class)
        ->names(['index' => 'admin.berkas.index', 'create' => 'admin.berkas.create', 'store' => 'admin.berkas.store', 'show' => 'admin.berkas.show', 'edit' => 'admin.berkas.edit', 'update' => 'admin.berkas.update', 'destroy' => 'admin.berkas.destroy']);

    Route::resource('seleksi', SeleksiController::class)
        ->names(['index' => 'admin.seleksi.index', 'create' => 'admin.seleksi.create', 'store' => 'admin.seleksi.store', 'show' => 'admin.seleksi.show', 'edit' => 'admin.seleksi.edit', 'update' => 'admin.seleksi.update', 'destroy' => 'admin.seleksi.destroy']);

    Route::get('/pendaftar/export/excel', [PendaftarController::class, 'exportExcel'])
    ->middleware(['auth'])
    ->name('admin.pendaftar.export.excel');

    Route::get('/pendaftar/export/pdf', [PendaftarController::class, 'exportPdf'])
    ->name('admin.pendaftar.export.pdf');
});
