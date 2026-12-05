<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:20,1')->name('login.store');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::redirect('/', '/tasks');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::resource('tasks', TaskController::class);
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.status');
    Route::post('/tasks/{task}/attachments', [TaskController::class, 'addAttachments'])->name('tasks.attachments.store');

    Route::get('/tasks/{task}/attachments/{attachment}', [TaskController::class, 'showAttachment'])->scopeBindings()->name('tasks.attachments.show');
});
