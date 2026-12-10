<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicRegistrationController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Autentikasi (Login, Logout, Lupa Password, Profil / Dashboard)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'resetPassword'])->name('password.update');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
});

// Registrasi publik visitor ke course (tanpa login)
Route::get('/pendaftaran', [PublicRegistrationController::class, 'create'])->name('public.register.create');
Route::post('/pendaftaran', [PublicRegistrationController::class, 'store'])->name('public.register.store');
Route::get('/pendaftaran/hasil/{enrollment}', [PublicRegistrationController::class, 'result'])->name('public.register.result');
Route::get('/laporan-pendaftaran', [EnrollmentController::class, 'index'])->name('enrollments.index');

// Route CRUD Kursus (hapus/destroy dipisah khusus Admin)
Route::resource('courses', CourseController::class)->except(['destroy']);

// Route Resource Enrollment (index, create, store, edit, update; destroy dipisah khusus Admin)
Route::resource('enrollments', EnrollmentController::class)->only(['index', 'create', 'store', 'edit', 'update']);

// Fitur khusus Admin: audit log, hapus data & kelola akun staff
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/activity-logs', [ActivityLogController::class, 'index'])->name('admin.activity-logs.index');

    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
    Route::delete('/enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])->name('enrollments.destroy');

    Route::get('/staff', [AuthController::class, 'staffIndex'])->name('staff.index');
    Route::post('/staff', [AuthController::class, 'storeStaff'])->name('staff.store');
    Route::patch('/staff/{user}/role', [AuthController::class, 'updateStaffRole'])->name('staff.updateRole');
    Route::delete('/staff/{user}', [AuthController::class, 'destroyStaff'])->name('staff.destroy');
});