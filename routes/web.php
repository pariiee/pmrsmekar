<?php

use Illuminate\Support\Facades\Route;

// Controllers Publik
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\TentangPmrController;
use App\Http\Controllers\TentangLogoController;
use App\Http\Controllers\PrinsipController;
use App\Http\Controllers\HymneMarsPmiController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\PendaftaranPmrController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\PengurusController;

// Controllers Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\GaleriAdminController;
use App\Http\Controllers\Admin\PesanKontakAdminController;
use App\Http\Controllers\Admin\PendaftaranPMRAdminController;
use App\Http\Controllers\Admin\MateriPMRAdminController;


/*
|--------------------------------------------------------------------------
| 🌍 Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/pengurus', [\App\Http\Controllers\PengurusController::class, 'index'])->name('pengurus');

// Kontak
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::post('/kontak', [KontakController::class, 'kirim'])->name('kontak.kirim');

// Tentang
Route::get('/tentang-pmr', [TentangPmrController::class, 'index'])->name('tentang.pmr');
Route::get('/tentang-logo', [TentangLogoController::class, 'index'])->name('tentang.logo');

// Prinsip & Hymne
Route::get('/prinsip-dasar', [PrinsipController::class, 'index'])->name('prinsip.dasar');
Route::get('/hymne-mars-pmi', [HymneMarsPmiController::class, 'index'])->name('hymne.mars.pmi');

// Galeri Publik
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');
Route::get('/galeri/{id}', [GaleriController::class, 'show'])->name('galeri.show');

// Pendaftaran PMR Publik
Route::get('/pendaftaran-pmr', [PendaftaranPmrController::class, 'create'])->name('pendaftaran.pmr');
Route::post('/pendaftaran-pmr', [PendaftaranPmrController::class, 'store'])->name('pendaftaran.pmr.kirim');

/*
|--------------------------------------------------------------------------
| 📚 Materi PMR Publik
|--------------------------------------------------------------------------
*/
Route::get('/materi-pmr', [MateriController::class, 'index'])->name('materi.index');
Route::get('/materi-pmr/{id}/view', [MateriController::class, 'view'])->name('materi.view');

/*
|--------------------------------------------------------------------------
| 🧭 Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:admin,super-admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Galeri
        Route::get('/galeri', [GaleriAdminController::class, 'index'])->name('galeri.index');
        Route::get('/galeri/create', [GaleriAdminController::class, 'create'])->name('galeri.create');
        Route::post('/galeri', [GaleriAdminController::class, 'store'])->name('galeri.store');
        Route::get('/galeri/{id}/edit', [GaleriAdminController::class, 'edit'])->name('galeri.edit');
        Route::put('/galeri/{id}', [GaleriAdminController::class, 'update'])->name('galeri.update');
        Route::delete('/galeri/{id}', [GaleriAdminController::class, 'destroy'])->name('galeri.destroy');

        // Pesan Kontak
        Route::get('/pesan-kontak', [PesanKontakAdminController::class, 'index'])->name('kontak.index');
        Route::get('/pesan-kontak/{id}', [PesanKontakAdminController::class, 'show'])->name('kontak.show');
        Route::delete('/pesan-kontak/{id}', [PesanKontakAdminController::class, 'destroy'])->name('kontak.destroy');

        // User
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::put('/users/{id}/update-role', [UserController::class, 'updateRole'])->name('users.updateRole');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');


        // Pendaftaran PMR
        Route::get('/pendaftaran-pmr', [PendaftaranPMRAdminController::class, 'index'])->name('pmr.index');
        Route::get('/pendaftaran-pmr/{id}', [PendaftaranPMRAdminController::class, 'show'])->name('pmr.show');
        Route::get('/pendaftaran-pmr/{id}/pdf', [PendaftaranPMRAdminController::class, 'pdf'])->name('pmr.pdf');

        // Materi PMR Admin
        Route::get('/materi-pmr', [MateriPMRAdminController::class, 'index'])->name('materi.index');
        Route::get('/materi-pmr/create', [MateriPMRAdminController::class, 'create'])->name('materi.create');
        Route::post('/materi-pmr', [MateriPMRAdminController::class, 'store'])->name('materi.store');
        Route::get('/materi-pmr/{id}/edit', [MateriPMRAdminController::class, 'edit'])->name('materi.edit');
        Route::put('/materi-pmr/{id}', [MateriPMRAdminController::class, 'update'])->name('materi.update');
        Route::get('/materi-pmr/{id}/pdf', [MateriPMRAdminController::class, 'showPdf'])->name('materi.showPdf');
        Route::delete('/materi-pmr/{id}', [MateriPMRAdminController::class, 'destroy'])->name('materi.destroy');
    });

/*
|--------------------------------------------------------------------------
| 👤 Profile Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| 🔐 Authentication Routes
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
