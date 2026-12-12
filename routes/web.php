<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SchoolSettingController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GateAttendanceController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TeacherAttendanceController;
use App\Http\Controllers\ParentPortalController;
use App\Http\Controllers\PermissionApprovalController;
use App\Http\Controllers\CounselingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StudentExitController;

Route::get('/', function () { return view('landing'); })->name('home');

// ==========================================
// AREA PUBLIK (PORTAL SISWA & ORANG TUA)
// ==========================================
Route::prefix('portal/izin')->name('portal.izin.')->group(function () {
    Route::get('/', [ParentPortalController::class, 'index'])->name('index');
    Route::post('/search', [ParentPortalController::class, 'search'])->name('search');
    Route::get('/form/{student_id}', [ParentPortalController::class, 'form'])->name('form');
    Route::post('/submit/{student_id}', [ParentPortalController::class, 'submit'])->name('submit');
});

// ==========================================
// AUTENTIKASI (LOGIN & LOGOUT)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');

    // Reset Password Routes
    Route::get('/password/reset', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/password/email', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/password/reset/{token}', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/password/reset', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');
});

// ==========================================
// AREA DALAM SISTEM (SETELAH LOGIN)
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // 1. MANAJEMEN UTAMA (Super Admin & Admin Sekolah)
    Route::middleware(['role:Super Admin|Admin Sekolah|Kepala Sekolah|Guru BK'])->group(function () {
        Route::resource('schools', SchoolController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
    });

    // 1.5. MANAJEMEN IKLAN (Hanya Super Admin)
    Route::middleware(['role:Super Admin'])->group(function () {
        Route::resource('banners', \App\Http\Controllers\BannerController::class)->except(['show']);
    });

    // 2. PENGATURAN SEKOLAH 
    Route::middleware(['role:Super Admin|Admin Sekolah|Petugas Piket|Guru BK|Kepala Sekolah'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/settings', [SchoolSettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SchoolSettingController::class, 'update'])->name('settings.update');
    });

    // 3. AREA ADMIN SEKOLAH & PETUGAS PIKET
    Route::middleware(['role:Super Admin|Admin Sekolah|Petugas Piket|Kepala Sekolah|Guru BK'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('classrooms', ClassroomController::class)->except(['show', 'create', 'edit']);
        Route::resource('subjects', SubjectController::class)->except(['show', 'create', 'edit']);
        
        Route::get('/students/template', [StudentController::class, 'downloadTemplate'])->name('students.template');
        Route::post('/students/import', [StudentController::class, 'import'])->name('students.import');
        Route::get('/students/bulk-print', [StudentController::class, 'bulkPrint'])->name('students.bulk_print')->middleware('role:Super Admin');
        Route::get('/students/{id}/print', [StudentController::class, 'printCard'])->name('students.print_card')->middleware('role:Super Admin');
        Route::resource('students', StudentController::class)->except(['show']);
        
        Route::delete('/schedules/class/{classroom}', [ScheduleController::class, 'destroyClass'])->name('schedules.destroy_class');
        Route::resource('schedules', ScheduleController::class)->except(['show']);
        
        Route::get('/scan', [GateAttendanceController::class, 'index'])->name('attendances.gate');
        Route::post('/scan/process', [GateAttendanceController::class, 'scan'])->name('attendances.scan_process');
    });

    // 3.5. LAPORAN & REKAPITULASI
    Route::middleware(['role:Super Admin|Admin Sekolah|Petugas Piket|Kepala Sekolah|Guru BK|Guru'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/export', [ReportController::class, 'export'])->name('reports.export');
        Route::post('/reports/send-weekly-email', [ReportController::class, 'sendWeeklyEmail'])->name('reports.send_weekly_email');
        Route::post('/reports/send-custom-email', [ReportController::class, 'sendCustomEmail'])->name('reports.send_custom_email');
        Route::get('/analytics', [\App\Http\Controllers\AnalyticController::class, 'index'])->name('analytics.index');
    });

    // 4. AREA GURU, WALI KELAS & GURU BK (ABSENSI MAPEL)
    Route::middleware(['role:Super Admin|Guru|Guru BK'])->prefix('teacher')->name('teacher.')->group(function () {
        Route::get('/attendances', [TeacherAttendanceController::class, 'index'])->name('attendances.index');
        Route::get('/attendances/{schedule}', [TeacherAttendanceController::class, 'show'])->name('attendances.show');
        Route::post('/attendances/{schedule}', [TeacherAttendanceController::class, 'store'])->name('attendances.store');
    });

    // 4.5. AREA GURU & WALI KELAS (PERIZINAN & IZIN KELUAR)
    Route::middleware(['role:Super Admin|Guru'])->prefix('teacher')->name('teacher.')->group(function () {
        Route::get('/permissions', [PermissionApprovalController::class, 'index'])->name('permissions.index');
        Route::get('/permissions/{id}', [PermissionApprovalController::class, 'show'])->name('permissions.show');
        Route::post('/permissions/{id}/approve', [PermissionApprovalController::class, 'approve'])->name('permissions.approve');
        Route::post('/permissions/{id}/reject', [PermissionApprovalController::class, 'reject'])->name('permissions.reject');

        Route::middleware(['role:Super Admin|Admin Sekolah|Petugas Piket|Guru'])->group(function () {
            Route::get('/exits', [StudentExitController::class, 'index'])->name('exits.index');
            Route::post('/exits', [StudentExitController::class, 'store'])->name('exits.store');
        });
    });

    // 5. AREA BK & KEPALA SEKOLAH
    Route::middleware(['role:Super Admin|Guru BK|Kepala Sekolah'])->prefix('bk')->name('bk.')->group(function () {
        Route::get('/dashboard', [CounselingController::class, 'index'])->name('dashboard');
        Route::post('/send-sp', [CounselingController::class, 'sendSp'])->name('send_sp');
    });
});