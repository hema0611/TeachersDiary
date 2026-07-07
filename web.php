<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClerkController;
use App\Http\Controllers\WorkloadController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\DailyDiaryController;
use App\Http\Controllers\PersonalMemoController;
use App\Http\Controllers\AcademicCommitteeController;
use App\Http\Controllers\SyllabusCompletionController;
use App\Http\Controllers\ParticipationCourseController;

// Daily Diary Routes
Route::middleware('auth:teacher')->group(function () {
    Route::get('/daily_diaries', [DailyDiaryController::class, 'index'])->name('daily_diaries.index');
    Route::get('/daily_diaries/create', [DailyDiaryController::class, 'create'])->name('daily_diaries.create');
    Route::post('/daily_diaries', [DailyDiaryController::class, 'store'])->name('daily_diaries.store');
    Route::get('/daily_diaries/{daily_diary}/edit', [DailyDiaryController::class, 'edit'])->name('daily_diaries.edit');
    Route::put('/daily_diaries/{daily_diary}', [DailyDiaryController::class, 'update'])->name('daily_diaries.update');
    Route::delete('/daily_diaries/{daily_diary}', [DailyDiaryController::class, 'destroy'])->name('daily_diaries.destroy');
});

//Workload
Route::get('/workloads', [WorkloadController::class, 'index'])->name('workloads.index');    Route::get('/workloads/create', [WorkloadController::class, 'create'])->name('workloads.create');
Route::post('/workloads', [WorkloadController::class, 'store'])->name('workloads.store');
Route::get('/workloads/{workload}/edit', [WorkloadController::class, 'edit'])->name('workloads.edit');
Route::put('/workloads/{workload}', [WorkloadController::class, 'update'])->name('workloads.update');
Route::get('/workloads/{workload}', [WorkloadController::class, 'destroy'])->name('workloads.destroy');
//timetable
Route::resource('timetables', TimetableController::class);
// Workload
Route::resource('workloads', WorkloadController::class)->except(['show']);

// Timetable
Route::resource('timetables', TimetableController::class)->except(['show']);
// Index & Create
Route::get('/timetables', [TimetableController::class, 'index'])->name('timetables.index');
Route::get('/timetables/create', [TimetableController::class, 'create'])->name('timetables.create');
Route::post('/timetables', [TimetableController::class, 'store'])->name('timetables.store');
// Edit & Update
Route::get('/timetables/{timetable}/edit', [TimetableController::class, 'edit'])->name('timetables.edit');
Route::put('/timetables/{timetable}', [TimetableController::class, 'update'])->name('timetables.update');
// Delete
Route::delete('/timetables/{timetable}', [TimetableController::class, 'destroy'])->name('timetables.destroy');

//Personal memo
Route::get('/personalmemos/profile', [PersonalMemoController::class, 'show'])->name('personalmemos.profile');
Route::get('/personalmemos/show', [PersonalMemoController::class, 'show'])->name('personalmemos.show');

Route::get('/personalmemos/edit', [PersonalMemoController::class, 'edit'])->name('personalmemos.edit');
Route::put('/personalmemos/update', [PersonalMemoController::class, 'update'])->name('personalmemos.update');




//Welcome
Route::get('/', fn() => view('welcome'));
//Teacher Login
Route::get('/login', [UserController::class, 'showLoginForm'])->name('login');
Route::post('/login', [UserController::class, 'login']);
Route::get('/teacher/login', [UserController::class, 'showLoginForm'])->name('teacher.login');
//Register
Route::get('/register', [UserController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [UserController::class, 'register']);
//Logout
Route::post('/logout', [UserController::class, 'logout'])->name('teacher.logout');

//Teacher Dashboard
Route::get('/teacher/dashboard', [UserController::class, 'showDashboard'])->name('teacher.dashboard');
Route::get('/admin/dash/dashboard', [UserController::class, 'AdminDash'])->name('admin.dashboard');
Route::get('/clerk/dash/dashboard', [UserController::class, 'ClerkDash'])->name('clerk.dashboard');
Route::get('/principle/dashboard', [UserController::class, 'PrincipleDash'])->name('principle.dashboard');



// Forgot password
Route::get('/passwords/reset', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('auth.password.request');
Route::post('/passwords/email', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('auth.passwords.email');
Route::get('/passwords/email', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'passwords.email']);
// Reset password
Route::get('/passwords/reset/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/passwords/reset', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');

//Academic Committee
Route::prefix('academic_committees')->group(function () {
    Route::get('/', [AcademicCommitteeController::class, 'index'])->name('academic_committees.index');
    Route::get('/create', [AcademicCommitteeController::class, 'create'])->name('academic_committees.create');
    Route::post('/', [AcademicCommitteeController::class, 'store'])->name('academic_committees.store');
    Route::get('/{id}/edit', [AcademicCommitteeController::class, 'edit'])->name('academic_committees.edit');
    Route::put('/{id}', [AcademicCommitteeController::class, 'update'])->name('academic_committees.update');
    Route::delete('/{id}', [AcademicCommitteeController::class, 'destroy'])->name('academic_committees.destroy');
});


Route::prefix('participation_courses')->group(function () {
    Route::get('/', [ParticipationCourseController::class, 'index'])->name('participation_courses.index');
    Route::get('/create', [ParticipationCourseController::class, 'create'])->name('participation_courses.create');
    Route::post('/', [ParticipationCourseController::class, 'store'])->name('participation_courses.store');
    Route::get('/{id}/edit', [ParticipationCourseController::class, 'edit'])->name('participation_courses.edit');
    Route::put('/{id}', [ParticipationCourseController::class, 'update'])->name('participation_courses.update');
    Route::delete('/{id}', [ParticipationCourseController::class, 'destroy'])->name('participation_courses.destroy');
});

Route::resource('syllabus', App\Http\Controllers\SyllabusCompletionController::class);

Route::prefix('syllabus')->group(function () {
    Route::get('/', [SyllabusCompletionController::class, 'index'])->name('syllabus.index');
    Route::get('/create', [SyllabusCompletionController::class, 'create'])->name('syllabus.create');
    Route::post('/', [SyllabusCompletionController::class, 'store'])->name('syllabus.store');
    Route::get('/{id}/edit', [SyllabusCompletionController::class, 'edit'])->name('syllabus.edit');
    Route::put('/{id}', [SyllabusCompletionController::class, 'update'])->name('syllabus.update');
    Route::delete('/{id}', [SyllabusCompletionController::class, 'destroy'])->name('syllabus.destroy');
});


Route::get('/register', [UserController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [UserController::class, 'register']);

Route::get('/login', [UserController::class, 'showLoginForm'])->name('login');
Route::post('/login', [UserController::class, 'login'])->name('login.post');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

Route::middleware(['auth:teacher'])->group(function () {
    // Clerk
    Route::get('/clerk/dashboard', [ClerkController::class, 'dashboard'])->name('clerk.dashboard');
    Route::get('/clerk', [ClerkController::class, 'teachersIndex'])->name('clerk.index');
    Route::get('/clerk/teachers/{id}', [ClerkController::class, 'teachersShow'])->name('clerk.show');

    // Teacher
    Route::get('/teacher/dashboard', [UserController::class, 'showDashboard'])->name('teacher.dashboard');

    // Admin
    Route::get('/admin/dashboard', [UserController::class, 'AdminDash'])->name('admin.dashboard');

    // Principal
    Route::get('/principle/dashboard', [UserController::class, 'PrincipleDash'])->name('principle.dashboard');
});

Route::resource('timetables', TimetableController::class);
Route::resource('workloads', WorkloadController::class);
Route::resource('daily_diaries', DailyDiaryController::class);
Route::resource('academic_committees', AcademicCommitteeController::class);
Route::resource('participation_courses', ParticipationCourseController::class);
Route::resource('syllabus_completion', SyllabusCompletionController::class);



Route::get('dashboard', [UserController::class, 'dashboard'])->name('dashboard');
Route::get('/admin/module/{module}/{id}/edit', [UserController::class, 'editModule'])->name('admin.module.edit');
Route::put('/admin/module/{module}/{id}/update', [UserController::class, 'updateModule'])->name('admin.module.update');
 Route::get('/admin', [UserController::class, 'index'])->name('admin.index');
    Route::get('/admin/create', [UserController::class, 'create'])->name('admin.create');
    Route::post('/admin/store', [UserController::class, 'store'])->name('admin.store');
    Route::delete('/admin/{admin}', [UserController::class, 'destroy'])->name('admin.destroy');
    Route::get('/principal/teacher/{teacherId}/report', [App\Http\Controllers\UserController::class, 'generateReport'])->name('principle.teacher.report');
