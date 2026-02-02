<?php

use App\Http\Controllers\TaskController;
use App\Models\Task;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

// API Routes - withoutMiddleware to skip CSRF for API
Route::prefix('api')->withoutMiddleware(['web'])->group(function () {
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::post('/tasks', [TaskController::class, 'store']);
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->where('task', '[a-f0-9\-]+');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->where('task', '[a-f0-9\-]+');
});
