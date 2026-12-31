<?php

use App\Http\Controllers\Academy\CourseController;
use App\Http\Controllers\Academy\LessonController;
use App\Http\Controllers\Admin\CourseManageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LessonManageController;
use App\Http\Controllers\Admin\QuizManageController;
use App\Http\Controllers\Admin\StudentManageController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Quiz\CertificateController;
use App\Http\Controllers\Quiz\QuizController;
use Illuminate\Support\Facades\Route;

// Public Pages
Route::get('/', [LandingController::class, 'index'])->name('landing.index');
Route::get('/academy', [CourseController::class, 'index'])->name('academy.index');
Route::get('/academy/courses/{course:slug}', [CourseController::class, 'show'])->name('academy.courses.show');
Route::get('/academy/courses/{course:slug}/{lesson:slug}', [LessonController::class, 'show'])
    ->scopeBindings()
    ->name('academy.lessons.show');
// Keep /verify before /{certificate} so "verify" is not captured as a certificate ID.
Route::get('/certificates/verify/{code?}', [CertificateController::class, 'verify'])->name('certificates.verify');

// Guest Authentication Routes
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.submit');
});

// Authenticated Student & Shared Routes
Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Keep /attempts/{attempt} before /{quiz} so "attempts" is not captured as a quiz ID.
    Route::get('/quiz/attempts/{attempt}', [QuizController::class, 'result'])->name('quiz.result');
    Route::get('/quiz/{quiz}', [QuizController::class, 'show'])->name('quiz.show');
    Route::post('/internal/quizzes/{quiz}/submit', [QuizController::class, 'submit'])->name('internal.quizzes.submit');

    Route::get('/my-certificates', [CertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/{certificate}', [CertificateController::class, 'show'])->name('certificates.show');
});

// Admin-Only Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('manage')->group(function (): void {
        Route::get('/students', [StudentManageController::class, 'index'])->name('students.index');
        Route::delete('/students/{student}', [StudentManageController::class, 'destroy'])->name('students.destroy');

        Route::get('/courses/create', [CourseManageController::class, 'create'])->name('courses.create');
        Route::post('/courses', [CourseManageController::class, 'store'])->name('courses.store');
        Route::get('/courses/{course:slug}/edit', [CourseManageController::class, 'edit'])->name('courses.edit');
        Route::put('/courses/{course:slug}', [CourseManageController::class, 'update'])->name('courses.update');
        Route::delete('/courses/{course:slug}', [CourseManageController::class, 'destroy'])->name('courses.destroy');

        Route::get('/courses/{course:slug}/lessons', [LessonManageController::class, 'index'])->name('lessons.index');
        Route::post('/courses/{course:slug}/lessons', [LessonManageController::class, 'store'])->name('lessons.store');
        Route::delete('/courses/{course:slug}/lessons/{lesson}', [LessonManageController::class, 'destroy'])->name('lessons.destroy');

        Route::get('/quizzes/{course:slug}/questions', [QuizManageController::class, 'questions'])->name('quizzes.questions');
        Route::post('/quizzes/{course:slug}/questions', [QuizManageController::class, 'storeQuestion'])->name('quizzes.questions.store');
        Route::delete('/quizzes/{course:slug}/questions/{question}', [QuizManageController::class, 'destroyQuestion'])->name('quizzes.questions.destroy');
    });
});

// Internal Admin Analytics JSON Endpoint
Route::get('/internal/admin/analytics', [DashboardController::class, 'stats'])
    ->middleware(['auth', 'admin'])
    ->name('internal.admin.analytics');
