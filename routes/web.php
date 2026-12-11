<?php

use App\Http\Controllers\AmanahController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [AmanahController::class, 'index']);
Route::get('/items/{id}', [AmanahController::class, 'show'])->whereNumber('id');

// Authenticated routes (Reporter / Owner management & Claims)
Route::middleware('auth')->group(function () {
    Route::post('/items/{id}/claim', [AmanahController::class, 'submitClaim'])->whereNumber('id');

    Route::get('/items/create', [AmanahController::class, 'create']);
    Route::post('/items/create', [AmanahController::class, 'store']);
    Route::get('/items/{id}/edit', [AmanahController::class, 'edit'])->whereNumber('id');
    Route::put('/items/{id}', [AmanahController::class, 'update'])->whereNumber('id');

    Route::get('/my-items', [AmanahController::class, 'manage']);
    Route::patch('/items/{id}/status', [AmanahController::class, 'updateStatus'])->whereNumber('id');
    Route::delete('/items/{id}', [AmanahController::class, 'destroy'])->whereNumber('id');
    Route::post('/claims/{claimId}/approve', [AmanahController::class, 'approveClaim'])->whereNumber('claimId');
    Route::post('/claims/{claimId}/reject', [AmanahController::class, 'rejectClaim'])->whereNumber('claimId');
});

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');