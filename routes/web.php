<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Middleware\VerifiedUser;
use App\Http\Middleware\IsAdmin;

// Home / Welcome route
Route::get('/', function() {
    return redirect('/login');
});

// Auth / Register / Login routes (you already have)
Route::get('/register', [RegisterController::class,'show'])->name('register');
Route::post('/register', [RegisterController::class,'register']);
Route::get('/login', [LoginController::class,'show'])->name('login');
Route::post('/login', [LoginController::class,'login']);
Route::get('/otp-verify', [OtpController::class,'show']);
Route::post('/otp-verify', [OtpController::class,'verify']);

// Public scholarships listing
Route::get('/scholarships', [ScholarshipController::class,'index'])->name('scholarships.index');
Route::get('/scholarships/{scholarship}', [ScholarshipController::class,'show'])->name('scholarships.show');

// Student dashboard & apply
Route::middleware(['auth', VerifiedUser::class])->group(function(){
    Route::get('/student/dashboard', [StudentController::class,'dashboard'])->name('student.dashboard');
    Route::get('/student/scholarships', [ScholarshipController::class,'index'])->name('student.scholarships');

    Route::post('/scholarships/{id}/apply', [ApplicationController::class,'store'])->name('applications.store');
    Route::delete('/applications/{id}', [ApplicationController::class,'destroy'])->name('applications.destroy');
    
    Route::post('/logout', function() {
        Auth::logout();
        return redirect('/login');
    })->name('logout');
});

// Admin
Route::get('/admin/login', [AdminController::class,'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class,'login'])->name('admin.login.post');

Route::middleware(['auth', IsAdmin::class])->prefix('admin')->name('admin.')->group(function(){
    Route::get('/dashboard', [AdminController::class,'dashboard'])->name('dashboard');

    // Scholarship CRUD
    Route::resource('scholarships', ScholarshipController::class)->except(['index','show']);
    // Application management (status updates)
    Route::post('/applications/{id}/status', [ApplicationController::class,'updateStatus'])->name('applications.updateStatus');

    Route::post('/logout', [AdminController::class,'logout'])->name('logout');
});
