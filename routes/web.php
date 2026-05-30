<?php
 
use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\PerhitunganController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Mahasiswa routes
    Route::get('/beranda', [MahasiswaController::class, 'dashboard'])->name('mahasiswa.dashboard');
    Route::get('/kandidat', [MahasiswaController::class, 'kandidat'])->name('mahasiswa.kandidat');
    Route::post('/kandidat/{alternatif}/vote', [MahasiswaController::class, 'vote'])->name('mahasiswa.vote');
    Route::post('/mahasiswa/reset-vote', [MahasiswaController::class, 'resetVote'])->name('mahasiswa.reset-vote');
    Route::get('/profil', [MahasiswaController::class, 'profil'])->name('mahasiswa.profil');

    // Admin routes
    Route::get('/partisipasi', [AdminController::class, 'mahasiswa'])->name('admin.mahasiswa');
    Route::get('/partisipasi/ekspor', [AdminController::class, 'eksporExcel'])->name('admin.ekspor');

    Route::resource('periode', PeriodeController::class)->except(['show']);
    Route::resource('kriteria', KriteriaController::class)->except(['show']);
    Route::resource('alternatif', AlternatifController::class)->except(['show']);

    Route::get('/nilai', [NilaiController::class, 'index'])->name('nilai.index');
    Route::post('/nilai', [NilaiController::class, 'store'])->name('nilai.store');

    Route::get('/perhitungan/cetak', [PerhitunganController::class, 'cetak'])->name('perhitungan.cetak');
    Route::get('/perhitungan', [PerhitunganController::class, 'index'])->name('perhitungan.index');
});
