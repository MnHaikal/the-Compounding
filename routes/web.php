<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlueprintController;
use App\Http\Controllers\DisciplineLogController;
use App\Http\Controllers\LiteracyAssessmentController;
use App\Http\Controllers\PlatformController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PlatformController::class, 'index'])->name('home');
Route::get('/blueprint/print/{blueprint?}', [PlatformController::class, 'printBlueprint'])->name('blueprint.print');

Route::middleware('throttle:writes')->group(function () {
    Route::post('/literacy/submit', [LiteracyAssessmentController::class, 'submit'])->name('literacy.submit');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

    Route::middleware('throttle:auth')->group(function () {
        Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
        Route::post('/register', [AuthController::class, 'register'])->name('register.store');
        Route::post('/demo-login', [AuthController::class, 'demoLogin'])->name('login.demo');
    });
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('throttle:writes')->group(function () {
        Route::post('/blueprints', [BlueprintController::class, 'store'])->name('blueprints.store');
        Route::delete('/blueprints/{blueprint}', [BlueprintController::class, 'destroy'])->name('blueprints.destroy');

        Route::post('/discipline-logs', [DisciplineLogController::class, 'store'])->name('discipline-logs.store');
        Route::delete('/discipline-logs/{disciplineLog}', [DisciplineLogController::class, 'destroy'])->name('discipline-logs.destroy');
    });
});
