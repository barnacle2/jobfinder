<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\JobController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CompanyDashboardController;
use App\Http\Controllers\CompanyApplicationController;

Route::get('/', function () {
    return Inertia::render('Home', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
    ]);
});

// Debug route
Route::get('/debug/user', function () {
    if (auth()->check()) {
        return response()->json([
            'user' => auth()->user(),
            'type' => auth()->user()->type,
        ]);
    }
    return response()->json(['message' => 'Not logged in']);
});

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// General authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');
    Route::post('/jobs/{job}/apply', [JobApplicationController::class, 'store'])->name('jobs.apply');
    Route::get('/applications', [JobApplicationController::class, 'index'])->name('applications.index');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Company routes
Route::middleware(['auth', 'verified', \App\Http\Middleware\CompanyMiddleware::class])
    ->prefix('company')
    ->name('company.')
    ->group(function () {
        Route::get('/dashboard', [CompanyDashboardController::class, 'index'])->name('dashboard');
        Route::get('/applications', [CompanyApplicationController::class, 'index'])->name('applications.index');
        Route::put('/applications/{application}/status', [CompanyApplicationController::class, 'updateStatus'])->name('applications.update-status');
        
        // Job routes
        Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
        Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
        Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
        Route::get('/jobs/{job}/edit', [JobController::class, 'edit'])->name('jobs.edit');
        Route::put('/jobs/{job}', [JobController::class, 'update'])->name('jobs.update');
        Route::delete('/jobs/{job}', [JobController::class, 'destroy'])->name('jobs.destroy');
    });

// Job seeker routes
Route::middleware(['auth:web', 'verified', 'jobseeker'])->prefix('jobseeker')->name('jobseeker.')->group(function () {
    Route::get('applications', [JobApplicationController::class, 'index'])->name('applications.index');
    Route::post('jobs/{job}/apply', [JobApplicationController::class, 'store'])->name('jobs.apply');
});

// Public job routes
Route::get('jobs', [JobController::class, 'publicIndex'])->name('jobs.public-index');
Route::get('jobs/{job}', [JobController::class, 'show'])->name('jobs.show');

require __DIR__.'/auth.php';
