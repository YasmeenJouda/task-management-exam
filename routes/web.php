<?php

use App\Http\Controllers\TaskController;

Route::middleware('auth')->group(function () {
    Route::get('tasks/trashed', [TaskController::class, 'trashed'])->name('tasks.trashed');
    Route::post('tasks/{id}/restore', [TaskController::class, 'restore'])->name('tasks.restore');
    Route::delete('tasks/{id}/force', [TaskController::class, 'forceDelete'])->name('tasks.forceDelete');
    Route::resource('tasks', TaskController::class);
});