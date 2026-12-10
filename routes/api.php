<?php

use App\Http\Controllers\OfficeController;
use Illuminate\Support\Facades\Route;

// المكتب (/office). القراءة بتقبل سيشن الدخول أو التوكن، الكتابة بالتوكن بس (Bearer).
Route::get('/office', [OfficeController::class, 'index'])
    ->middleware(['web', 'office.auth:session'])
    ->name('api.office');

Route::middleware(['office.auth', 'throttle:60,1'])->group(function () {
    Route::post('/office/tasks', [OfficeController::class, 'store'])->name('api.office.tasks.store');
    // الواجهة بتبعت الـ id زي ما بيرجع في الـ JSON ("t6")، والأرقام لوحدها مقبولة برضه
    Route::patch('/office/tasks/{officeTask}', [OfficeController::class, 'update'])
        ->where('officeTask', 't?\d+')
        ->name('api.office.tasks.update');
});
