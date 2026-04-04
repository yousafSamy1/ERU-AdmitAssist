<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Admission Routes
Route::get('/', [AdmissionController::class, 'index'])->name('admission.register');
Route::post('/admission/register', [AdmissionController::class, 'store'])->name('admission.register.store');

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'AdminDashboard'])->name('admin.dashboard');
    
    // Users management
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/edit/{id}', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::post('/users/update/{id}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/users/delete/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');

    // Admission Management (Old structure)
    Route::get('/admission-requests', [AdmissionController::class, 'adminIndex'])->name('admin.admission.index');
    Route::post('/admission-requests/{id}/accept', [AdmissionController::class, 'accept'])->name('admin.admission.accept');
    Route::post('/admission-requests/{id}/reject', [AdmissionController::class, 'reject'])->name('admin.admission.reject');

    // New University Applications Management
    Route::get('/applications', [\App\Http\Controllers\AdminApplicationController::class, 'index'])->name('admin.applications.index');
    Route::get('/applications/{id}', [\App\Http\Controllers\AdminApplicationController::class, 'show'])->name('admin.applications.show');
    Route::post('/applications/{id}/status', [\App\Http\Controllers\AdminApplicationController::class, 'updateStatus'])->name('admin.applications.status.update');
    Route::post('/applications/{id}/confirm-payment', [\App\Http\Controllers\AdminApplicationController::class, 'confirmPayment'])->name('admin.applications.payment.confirm');



    // Profile
    Route::get('/profile', [AdminController::class, 'AdminProfile'])->name('admin.profile');
    Route::post('/profile/store', [AdminController::class, 'store'])->name('admin.store');
    Route::get('/logout', [AdminController::class, 'AdminLogout'])->name('admin.logout');
    Route::get('/change-password', [AdminController::class, 'AdminchangePassword'])->name('admin.change.password');
    Route::post('/update-password', [AdminController::class, 'AdminUpdatePassword'])->name('admin.update.password');
});

// Student Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');
    Route::get('/student/profile', [StudentController::class, 'profile'])->name('student.profile');
    Route::post('/student/profile/update', [StudentController::class, 'profileUpdate'])->name('student.profile.update');

    // Applications
    Route::get('/student/application/apply', [\App\Http\Controllers\ApplicationController::class, 'create'])->name('student.application.apply');
    Route::post('/student/application/store', [\App\Http\Controllers\ApplicationController::class, 'store'])->name('student.application.store');
    Route::get('/student/application/status', [\App\Http\Controllers\ApplicationController::class, 'status'])->name('student.application.status');
    Route::post('/student/application/payment', [\App\Http\Controllers\ApplicationController::class, 'uploadPayment'])->name('student.application.payment');
});


require __DIR__.'/auth.php';
