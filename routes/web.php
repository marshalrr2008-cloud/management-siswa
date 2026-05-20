<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\PengumumanController;

// ============================================
// LKPD / RESTful API TESTING
// ============================================
Route::get('/lkpd-siswa', function () {
    // Buat tabel secara dinamis jika belum ada (menghindari error migrasi 'users' table)
    if (!\Illuminate\Support\Facades\Schema::hasTable('lkpd_siswa')) {
        \Illuminate\Support\Facades\Schema::create('lkpd_siswa', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->string('nis')->unique();
            $table->string('nama_lengkap');
            $table->string('kelas');
            $table->timestamps();
        });
    }
    
    $kelasList = \App\Models\Kelas::orderBy('nama_kelas')->get();
    return view('lkpd.siswa', compact('kelasList'));
})->name('lkpd.siswa');

// ============================================
// AUTH ROUTES (Guest only)
// ============================================
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ============================================
// AUTHENTICATED ROUTES
// ============================================
Route::middleware('auth')->group(function () {

    // Dashboard (all roles)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ========================================
    // ADMIN ROUTES
    // ========================================
    Route::middleware('role:admin')->group(function () {
        Route::resource('siswa', SiswaController::class);
        Route::resource('guru', GuruController::class);
        Route::resource('kelas', KelasController::class);
        Route::resource('mapel', MataPelajaranController::class);
        Route::resource('pengumuman', PengumumanController::class);
    });

    // ========================================
    // ADMIN & GURU ROUTES
    // ========================================
    Route::middleware('role:admin,guru')->group(function () {
        Route::resource('nilai', NilaiController::class);
        Route::resource('absensi', AbsensiController::class);
    });
});
