<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JobListingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [JobListingController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Employer only — job post karna, edit karna, delete karna
    Route::middleware('role:employer')->group(function () {
        Route::get('/jobs/create', [JobListingController::class, 'create'])->name('jobs.create');
        Route::post('/jobs', [JobListingController::class, 'store'])->name('jobs.store');
        Route::get('/jobs/{job}/edit', [JobListingController::class, 'edit'])->name('jobs.edit');
        Route::put('/jobs/{job}', [JobListingController::class, 'update'])->name('jobs.update');
        Route::delete('/jobs/{job}', [JobListingController::class, 'destroy'])->name('jobs.destroy');

        // Employer apni job ke applications dekhe
        Route::get('/jobs/{job}/applications', [ApplicationController::class, 'index'])->name('applications.index');
        Route::patch('/applications/{application}/status', [ApplicationController::class, 'updateStatus'])->name('applications.updateStatus');
    });

    // Seeker only — apply karna
    Route::middleware('role:seeker')->group(function () {
        Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])->name('applications.store');
        Route::get('/my-applications', [ApplicationController::class, 'myApplications'])->name('applications.mine');
    });

    // Admin only
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
        Route::get('/jobs', [AdminController::class, 'jobs'])->name('jobs');
        Route::delete('/jobs/{job}', [AdminController::class, 'deleteJob'])->name('jobs.delete');
    });
});

// Public — job listing dekhna sabke liye khula hai
Route::get('/jobs/{job}', [JobListingController::class, 'show'])->name('jobs.show');

require __DIR__.'/auth.php';

