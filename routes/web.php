<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\DashboardController;

// halaman awal / dashboard
// Dashboard sengaja tidak pakai middleware auth
// Jadi user guest/belum login tetap bisa buka dashboard
// Nanti di view dashboard, tombol logout hanya muncul kalau user sudah login
Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');


// route untuk user yang belum login / guest
Route::middleware('guest')->group(function () {

    Route::view('/login', 'auth.login')->name('login');

    Route::view('/register', 'auth.register')->name('register');

    Route::view('/forgot-password', 'auth.forget-password')->name('password.request');

    Route::view('/reset-password', 'auth.reset-password')->name('password.reset');

    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    // buat forget password
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->name('password.email');

    // ini untuk route reset password
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.update');
});


// route untuk user yang sudah login
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // tasks routes
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    Route::patch('/tasks/{task}/complete', [TaskController::class, 'complete'])->name('tasks.complete');

    // projects routes
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
});