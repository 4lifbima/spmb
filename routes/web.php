<?php

use App\Http\Controllers\Admin\ApplicantController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExamScheduleController;
use App\Http\Controllers\Admin\GraduationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SchoolController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('login');
});

Route::redirect('/dashboard', '/admin/dashboard')->name('dashboard');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('/pendaftar', ApplicantController::class)
        ->parameters(['pendaftar' => 'applicant']);
    Route::get('/verifikasi', VerificationController::class)->name('verifikasi.index');
    Route::resource('/jadwal-ujian', ExamScheduleController::class)
        ->parameters(['jadwal-ujian' => 'jadwal_ujian'])
        ->except(['create', 'show', 'edit']);
    Route::get('/kelulusan', GraduationController::class)->name('kelulusan.index');
    Route::resource('/sekolah', SchoolController::class)
        ->parameters(['sekolah' => 'school'])
        ->except(['create', 'show', 'edit']);
    Route::get('/laporan', ReportController::class)->name('laporan.index');
    Route::get('/pengaturan', SettingController::class)->name('pengaturan.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
