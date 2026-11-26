<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\DB;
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

// Halaman pendaftaran kursus (alias custom)
Route::get('/pendaftaran', function () {
    $participants = DB::table('participants')->orderBy('id')->get();
    $courses = DB::table('courses')->orderBy('id')->get();

    return view('enrollments.create', compact('participants', 'courses'));
})->name('enrollments.create');

Route::post('/pendaftaran', [EnrollmentController::class, 'store'])->name('enrollments.store');
Route::get('/laporan-pendaftaran', [EnrollmentController::class, 'index'])->name('enrollments.index');

// Route CRUD lengkap Kursus (termasuk index, create, store, show, edit, update, destroy)
Route::resource('courses', CourseController::class);

// Route Resource Enrollment tambahan
Route::resource('enrollments', EnrollmentController::class)->only(['index', 'create', 'store']);