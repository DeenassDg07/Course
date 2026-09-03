<?php

use App\Http\Controllers\AdminCourseController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InstructorCourseController;
use App\Http\Controllers\InstructorDashboardController;
use App\Http\Controllers\InstructorLessonController;
use App\Http\Controllers\InstructorQuestionController;
use App\Http\Controllers\InstructorQuizController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\StudentCourseController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course:slug}', [CourseController::class, 'show'])->name('courses.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::post('/courses/{course:slug}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
    Route::post('/courses/{course:slug}/rate', [CourseController::class, 'rate'])->name('courses.rate');

    Route::prefix('my-courses')->name('my-courses.')->group(function () {
        Route::get('/', [StudentCourseController::class, 'index'])->name('index');
        Route::get('/{course:slug}', [StudentCourseController::class, 'show'])->name('show');
        Route::get('/{course:slug}/lessons/{lesson}', [LessonController::class, 'show'])->name('lessons.show');
        Route::post('/{course:slug}/lessons/{lesson}/complete', [LessonController::class, 'complete'])->name('lessons.complete');
        Route::get('/{course:slug}/quizzes/{quiz}', [QuizController::class, 'take'])->name('quizzes.take');
        Route::post('/{course:slug}/quizzes/{quiz}/submit', [QuizController::class, 'submit'])->name('quizzes.submit');
        Route::get('/{course:slug}/quizzes/{quiz}/results/{result}', [QuizController::class, 'result'])->name('quizzes.result');
    });

    Route::prefix('instructor')->name('instructor.')->middleware('can:be-instructor')->group(function () {
        Route::get('dashboard', [InstructorDashboardController::class, 'index'])->name('dashboard');
        Route::get('courses/{course:slug}/students', [InstructorCourseController::class, 'students'])->name('courses.students');
        Route::resource('courses', InstructorCourseController::class)->parameters(['courses' => 'course']);
        Route::resource('courses.lessons', InstructorLessonController::class)->scoped();
        Route::resource('lessons.quizzes', InstructorQuizController::class)->scoped();
        Route::resource('quizzes.questions', InstructorQuestionController::class)->scoped();
    });

    Route::prefix('admin')->name('admin.')->middleware('can:access-admin-panel')->group(function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', AdminUserController::class)->only(['index', 'update', 'destroy']);
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::patch('courses/{course:slug}/toggle-publish', [AdminCourseController::class, 'togglePublish'])->name('courses.publish');
    });
});
