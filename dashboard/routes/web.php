<?php

use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\CounterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DayController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TimerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');

Route::post('/checklist', [ChecklistController::class, 'store'])->name('checklist.store');
Route::patch('/checklist/{item}/toggle', [ChecklistController::class, 'toggle'])->name('checklist.toggle');

Route::post('/counter/{key}', [CounterController::class, 'adjust'])->name('counter.adjust');
Route::post('/timer/{action}', [TimerController::class, 'handle'])->name('timer.handle');

Route::post('/day/start', [DayController::class, 'start'])->name('day.start');

Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
Route::patch('/notes/{note}/pin', [NoteController::class, 'pin'])->name('notes.pin');
Route::post('/notes/autosave', [NoteController::class, 'autosave'])->name('notes.autosave');
