<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SampleController;
use App\Http\Controllers\SampleRegistrationController;
use App\Http\Controllers\SampleTypeController;
use App\Http\Controllers\TestTypeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman utama otomatis diarahkan ke dashboard (jika belum login akan dialihkan ke halaman login).
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// =========================================================================
// 1. HALAMAN TAMU (Belum Login)
// =========================================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    // throttle:5,1 membatasi maksimal 5 percobaan login per menit per IP (mencegah brute-force).
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.post');
});

// =========================================================================
// 2. HALAMAN TERPROTEKSI (Wajib Login)
// =========================================================================
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil petugas & upload gambar tanda tangan digital untuk Bukti Penerimaan Sampel (#10).
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Transaksi Penerimaan Sampel
    Route::get('/registrations', [SampleRegistrationController::class, 'index'])->name('registrations.index');
    Route::get('/registrations/create', [SampleRegistrationController::class, 'create'])
        ->middleware('role:admin,petugas_penerima')
        ->name('registrations.create');
    Route::post('/registrations', [SampleRegistrationController::class, 'store'])
        ->middleware('role:admin,petugas_penerima')
        ->name('registrations.store');
    Route::get('/registrations/{registration}', [SampleRegistrationController::class, 'show'])->name('registrations.show');
    Route::patch('/registrations/{registration}/payment', [SampleRegistrationController::class, 'updatePayment'])
        ->middleware('role:admin,petugas_penerima')
        ->name('registrations.update-payment');
    Route::get('/registrations/{registration}/receipt', [SampleRegistrationController::class, 'receiptPdf'])->name('registrations.receipt');

    // Daftar Sampel, Verifikasi & Update Status Pengujian (hanya admin & analis yang boleh mengubah status).
    Route::get('/samples', [SampleController::class, 'index'])->name('samples.index');
    Route::patch('/samples/{sample}/status', [SampleController::class, 'updateStatus'])
        ->middleware('role:admin,analis')
        ->name('samples.update-status');

    // Master Data (Pelanggan dapat dikelola petugas login; sisanya khusus admin).
    Route::resource('customers', CustomerController::class)->except(['show']);
    Route::resource('sample-types', SampleTypeController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->middleware('role:admin');
    Route::resource('test-types', TestTypeController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->middleware('role:admin');
    Route::resource('users', UserController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->middleware('role:admin');

    // Pusat Laporan & 7 Modul Laporan Aktif (Report #4 dan #9 dikecualikan sesuai permintaan client).
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/penerimaan', [ReportController::class, 'penerimaan'])->name('penerimaan');
        Route::get('/rekapitulasi', [ReportController::class, 'rekapitulasi'])->name('rekapitulasi');
        Route::get('/status', [ReportController::class, 'status'])->name('status');
        Route::get('/jenis-sampel', [ReportController::class, 'jenisSampel'])->name('jenis-sampel');
        Route::get('/jenis-pengujian', [ReportController::class, 'jenisPengujian'])->name('jenis-pengujian');
        Route::get('/aktivitas-petugas', [ReportController::class, 'aktivitasPetugas'])->name('aktivitas-petugas');
        Route::get('/pelanggan', [ReportController::class, 'pelanggan'])->name('pelanggan');
    });
});
