<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Business Dashboard — Users (Week 1-2), login required (Day 15).
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    // Days 19-20: "Ask your data" (any logged-in user — read-only).
    Route::post('/users/ask', [UserController::class, 'ask'])->name('users.ask');
    // Day 18: Excel export (admin only — enforced by the Gate in the controller).
    Route::get('/users/export', [UserController::class, 'export'])->name('users.export');
    // Day 17: CSV import (admin only — enforced by the Gate in the controller).
    Route::get('/users/import', [UserController::class, 'importForm'])->name('users.import.form');
    Route::post('/users/import', [UserController::class, 'import'])->name('users.import');
    // Activity log (admin only — enforced by the Gate in the controller).
    Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activity-log.index');
});

require __DIR__.'/auth.php';
