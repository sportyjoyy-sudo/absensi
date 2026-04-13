<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\CoachController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\SesiController;
use Illuminate\Support\Facades\Route;

// ─────────────────────────────────────────────
// REDIRECT root ke dashboard sesi
// ─────────────────────────────────────────────
Route::get('/', fn() => redirect()->route('admin.sesis.index'));

// ─────────────────────────────────────────────
// PUBLIK — Halaman scan QR untuk coach
// (tidak perlu login, dibuka dari HP coach)
// ─────────────────────────────────────────────
Route::prefix('absensi')->name('absensi.')->group(function () {

    // Coach buka link QR → tampil halaman absen
    Route::get('/scan/{token}', [AbsensiController::class, 'scan'])
        ->name('scan');

    // Coach submit absensi (AJAX POST dari halaman scan)
    Route::post('/checkin/{token}', [AbsensiController::class, 'checkin'])
        ->name('checkin');

    // Halaman sudah pernah absen
    Route::get('/sudah-absen', fn() => view('absensi.sudah-absen'))
        ->name('sudah-absen');
});

// ─────────────────────────────────────────────
// ADMIN — Semua fitur manajemen klub
// Tambahkan ->middleware('auth') jika pakai login
// ─────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {

    // ── Coach ──────────────────────────────
    Route::get   ('coaches',         [CoachController::class, 'index'])  ->name('coaches.index');
    Route::post  ('coaches',         [CoachController::class, 'store'])  ->name('coaches.store');
    Route::delete('coaches/{coach}', [CoachController::class, 'destroy'])->name('coaches.destroy');

    // ── Lokasi ─────────────────────────────
    Route::get   ('lokasis',           [LokasiController::class, 'index'])  ->name('lokasis.index');
    Route::post  ('lokasis',           [LokasiController::class, 'store'])  ->name('lokasis.store');
    Route::delete('lokasis/{lokasi}',  [LokasiController::class, 'destroy'])->name('lokasis.destroy');

    // ── Sesi & QR ──────────────────────────
    Route::get   ('sesis',           [SesiController::class, 'index'])  ->name('sesis.index');
    Route::post  ('sesis',           [SesiController::class, 'store'])  ->name('sesis.store');
    Route::get   ('sesis/{sesi}/qr', [SesiController::class, 'qr'])     ->name('sesis.qr');
    Route::delete('sesis/{sesi}',    [SesiController::class, 'destroy'])->name('sesis.destroy');

    // ── Rekap Absensi ──────────────────────
    Route::get('rekap',        [RekapController::class, 'index']) ->name('rekap.index');
    Route::get('rekap/export', [RekapController::class, 'export'])->name('rekap.export');
});