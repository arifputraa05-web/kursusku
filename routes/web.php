<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', [HomeController::class, 'index'])->name('home');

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