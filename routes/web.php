<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', [TaskController::class, 'index'])->name('tickets.tasks');

Route::get('/form', [TaskController::class, 'create'])->name('tickets.form');
Route::post('/form', [TaskController::class, 'store'])->name('tickets.store');

Route::get('/tasks/{id}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
Route::put('/tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');