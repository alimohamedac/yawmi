<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\CounterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DayBlockController;
use App\Http\Controllers\DayController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\RoutineController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TimerController;
use Illuminate\Support\Facades\Route;

// الدخول (مفيش تسجيل حسابات — الحساب بيتعمل بـ php artisan yawmi:user)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:20,1')->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/office', [OfficeController::class, 'page'])->name('office');
    Route::get('/c/{slug}', [CategoryController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('categories.show');

    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
    Route::patch('/tasks/{task}/move', [TaskController::class, 'move'])->name('tasks.move');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    Route::post('/checklist', [ChecklistController::class, 'store'])->name('checklist.store');
    Route::patch('/checklist/{item}/toggle', [ChecklistController::class, 'toggle'])->name('checklist.toggle');
    Route::delete('/checklist/{item}', [ChecklistController::class, 'destroy'])->name('checklist.destroy');

    Route::post('/routines', [RoutineController::class, 'store'])->name('routines.store');
    Route::patch('/routines/{routine}/toggle', [RoutineController::class, 'toggle'])->name('routines.toggle');
    Route::delete('/routines/{routine}', [RoutineController::class, 'destroy'])->name('routines.destroy');

    Route::post('/blocks', [DayBlockController::class, 'store'])->name('blocks.store');
    Route::delete('/blocks/{block}', [DayBlockController::class, 'destroy'])->name('blocks.destroy');

    Route::post('/goals', [GoalController::class, 'store'])->name('goals.store');
    Route::patch('/goals/{goal}/step', [GoalController::class, 'step'])->name('goals.step');
    Route::delete('/goals/{goal}', [GoalController::class, 'destroy'])->name('goals.destroy');

    Route::post('/counter/{key}', [CounterController::class, 'adjust'])->where('key', 'water')->name('counter.adjust');
    Route::post('/timer/{action}', [TimerController::class, 'handle'])->where('action', 'start|stop|reset')->name('timer.handle');

    Route::post('/day/start', [DayController::class, 'start'])->name('day.start');

    Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
    Route::post('/notes/autosave', [NoteController::class, 'autosave'])->name('notes.autosave');
    Route::patch('/notes/{note}/pin', [NoteController::class, 'pin'])->name('notes.pin');
    Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy');
});
