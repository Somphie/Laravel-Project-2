<?php

use App\Http\Controllers\GroupController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AuthController;

// openbare routes, iedereen kan deze bezoeken
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// beschermde routes, je moet ingelogd zijn om deze te bezoeken
Route::middleware('auth')->group(function () {
    Route::get('/', [GroupController::class, 'index'])->name('groups.groups');
    Route::get('/group/create', [GroupController::class, 'create'])->name('groups.create');
    Route::post('/group/create', [GroupController::class, 'store'])->name('groups.store');

    Route::get('/tasks/{group}', [TaskController::class, 'index'])->name('tickets.tasks');
    Route::get('/form/{group}', [TaskController::class, 'create'])->name('tickets.form');
    Route::post('/form/{group}/create', [TaskController::class, 'store'])->name('tickets.store');
   
    Route::get('/tasks/{id}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');
    Route::patch('/tasks/{id}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');
    Route::delete('/tasks/{id}', [TaskController::class, 'delete'])->name('tasks.delete');

    Route::get('/group/{id}/edit', [GroupController::class, 'edit'])->name('groups.edit');
    Route::put('/group/{id}', [GroupController::class, 'update'])->name('groups.update');
    Route::delete('/group/{id}', [GroupController::class, 'delete'])->name('groups.delete');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});