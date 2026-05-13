<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AuthController;

// openbare routes, iedereen kan deze bezoeken
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');

    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// beschermde routes, je moet ingelogd zijn om deze te bezoeken
Route::middleware('auth')->group(function () {
    
    Route::get('/', [TaskController::class, 'index'])->name('tickets.tasks');

    Route::get('/form', [TaskController::class, 'create'])->name('tickets.form');
    Route::post('/form', [TaskController::class, 'store'])->name('tickets.store');

    Route::get('/tasks/{id}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});