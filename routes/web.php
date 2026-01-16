<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Autentikasi\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboard;
use App\Http\Controllers\Admin\KaryawanController;
use App\Http\Controllers\Admin\AbsensiController;
use App\Http\Controllers\Admin\DaftarPengajuan;
use App\Http\Controllers\Admin\TambahKaryawanController;
use App\Http\Controllers\Admin\SalaryController;


    Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
    Route::get('/admin/register', [AdminAuthController::class, 'showRegisterForm'])->name('admin.register');
    Route::post('/admin/register', [AdminAuthController::class, 'register'])->name('admin.register.submit');
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    Route::prefix('admin')->middleware(['auth:admin'])->group(function () {

    Route::get('/index', [AdminDashboard::class, 'index'])->name('admin.index');
    Route::get('/admin/absensi/export', [AbsensiController::class, 'export'])->name('admin.absensi.export');

    // bisa menghapus akun karyawan dan data karyawan
    Route::prefix('akun/karyawan')->group(function () {
    Route::get('/', [TambahKaryawanController::class, 'index'])->name('akun.karyawan.index');
    Route::get('/create', [TambahKaryawanController::class, 'createform'])->name('akun.karyawan.create');
    Route::post('/', [TambahKaryawanController::class, 'create'])->name('akun.karyawan.store');
    Route::get('/{id}/edit', [TambahKaryawanController::class, 'edit'])->name('akun.karyawan.edit');
    Route::put('/{id}', [TambahKaryawanController::class, 'update'])->name('akun.karyawan.update');
    Route::delete('/{id}', [TambahKaryawanController::class, 'destroy'])->name('akun.karyawan.destroy'); // Ganti {karyawan} dengan {id}

    // ROUTE MANAJEMEN GAJI KARYAWAN
    Route::get('/{id}/salary', [SalaryController::class, 'show'])->name('akun.karyawan.salary');
    Route::post('/{id}/salary-deduction', [SalaryController::class, 'addDeduction'])->name('akun.karyawan.salary.deduction');
    Route::delete('/salary-deduction/{deduction}', [SalaryController::class, 'removeDeduction'])->name('salary.deduction.remove');
});

    // hanya menghapus data karyawan
    Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');
    Route::get('/karyawan/{karyawan}', [KaryawanController::class, 'show'])->name('karyawan.show');
    Route::delete('/karyawan/{karyawan}', [KaryawanController::class, 'destroy'])->name('karyawan.destroy');

    // ROUTE ABSENSI ADMIN
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('admin.absensi');
    Route::get('/absensi/config', [AbsensiController::class, 'config'])->name('admin.absensi.config');
    Route::post('/absensi/config/update', [AbsensiController::class, 'updateConfig'])->name('admin.absensi.config.update');
    Route::get('/admin/absensi/detail/{id}', [AbsensiController::class, 'detail'])->name('admin.absensi.detail');


    // ROUTE PENGAJUAN ADMIN
    Route::get('/pengajuan', [DaftarPengajuan::class, 'index'])->name('admin.pengajuan');
    Route::put('/pengajuan/{pengajuan}/update-status', [DaftarPengajuan::class, 'updateStatus'])->name('pengajuan.update_status');
    Route::patch('/pengajuan/{id}/status', [DaftarPengajuan::class, 'updateStatus'])->name('admin.pengajuan.updateStatus');
    Route::get('/lampiran/{filename}', [DaftarPengajuan::class, 'viewLampiran'])->name('admin.pengajuan.lampiran');
    Route::get('/detail/{id}', [DaftarPengajuan::class, 'detail'])->name('admin.pengajuan.detail');
});