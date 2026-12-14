<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Dosen\AssignmentController as DosenAssignmentController;
use App\Http\Controllers\Dosen\ClassroomController as DosenClassroomController;
use App\Http\Controllers\Dosen\MaterialController as DosenMaterialController;
use App\Http\Controllers\Dosen\ReportController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\Mahasiswa\AssignmentController as MahasiswaAssignmentController;
use App\Http\Controllers\Mahasiswa\ClassroomController as MahasiswaClassroomController;
use App\Http\Controllers\MaterialDownloadController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\Tendik\ActivityLogController;
use App\Http\Controllers\Tendik\UserController as TendikUserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route(Auth::user()->dashboardRoute());
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])
        ->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
        ->middleware('throttle:5,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])
        ->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])
        ->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profil Pribadi (UC-02)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Unduh Materi Terproteksi (FR-12) & Komentar Forum (FR-22)
    Route::get('/materials/{material}/download', [MaterialDownloadController::class, 'download'])->name('materials.download');
    Route::post('/forum/threads/{thread}/comments', [ForumController::class, 'storeComment'])->name('forum.comments.store');
});

// TENDIK (Administrator) — FR-01 s/d FR-04, FR-25
Route::middleware(['auth', 'role:tendik'])->prefix('tendik')->name('tendik.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'tendik'])->name('dashboard');
    Route::resource('/users', TendikUserController::class)->except(['show']);
    Route::get('/logs', [ActivityLogController::class, 'index'])->name('logs.index');
});

// DOSEN (Pengajar) — FR-05, FR-06, FR-09..11, FR-13, FR-17, FR-18, FR-21, FR-23, FR-24
Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dosen'])->name('dashboard');

    Route::get('/classrooms', [DosenClassroomController::class, 'index'])->name('classrooms.index');
    Route::get('/classrooms/create', [DosenClassroomController::class, 'create'])->name('classrooms.create');
    Route::post('/classrooms', [DosenClassroomController::class, 'store'])->name('classrooms.store');
    Route::get('/classrooms/{classroom}', [DosenClassroomController::class, 'show'])->name('classrooms.show');

    Route::post('/classrooms/{classroom}/materials', [DosenMaterialController::class, 'store'])->name('materials.store');
    Route::put('/materials/{material}', [DosenMaterialController::class, 'update'])->name('materials.update');
    Route::delete('/materials/{material}', [DosenMaterialController::class, 'destroy'])->name('materials.destroy');

    Route::post('/classrooms/{classroom}/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    Route::get('/assignments', [DosenAssignmentController::class, 'index'])->name('assignments.index');
    Route::get('/assignments/create', [DosenAssignmentController::class, 'create'])->name('assignments.create');
    Route::post('/assignments', [DosenAssignmentController::class, 'store'])->name('assignments.store');
    Route::get('/assignments/{assignment}/submissions', [DosenAssignmentController::class, 'submissions'])->name('assignments.submissions');
    Route::get('/submissions/{submission}/download', [DosenAssignmentController::class, 'downloadSubmission'])->name('submissions.download');
    Route::put('/submissions/{submission}/grade', [DosenAssignmentController::class, 'grade'])->name('submissions.grade');

    Route::get('/classrooms/{classroom}/export-xlsx', [ReportController::class, 'exportXlsx'])->name('reports.export-xlsx');
    Route::get('/classrooms/{classroom}/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
});

// Forum Thread (Dosen) — FR-21
Route::post('/classrooms/{classroom}/forum/threads', [ForumController::class, 'storeThread'])
    ->middleware(['auth', 'role:dosen'])
    ->name('forum.threads.store');

// MAHASISWA (Peserta Didik) — FR-07, FR-08, FR-12, FR-14..16, FR-19, FR-20
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'mahasiswa'])->name('dashboard');

    Route::get('/classrooms', [MahasiswaClassroomController::class, 'index'])->name('classrooms.index');
    Route::post('/classrooms/join', [MahasiswaClassroomController::class, 'join'])->name('classrooms.join');
    Route::get('/classrooms/{classroom}', [MahasiswaClassroomController::class, 'show'])->name('classrooms.show');

    Route::get('/assignments', [MahasiswaAssignmentController::class, 'index'])->name('assignments.index');
    Route::get('/assignments/{assignment}', [MahasiswaAssignmentController::class, 'show'])->name('assignments.show');
    Route::post('/assignments/{assignment}/submit', [MahasiswaAssignmentController::class, 'submit'])->name('assignments.submit');

    Route::get('/grades', [MahasiswaAssignmentController::class, 'grades'])->name('grades.index');
});
