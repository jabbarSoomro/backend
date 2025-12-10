<?php


Route::post('/login', [App\Http\Controllers\Api\AuthController::class, 'login']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [App\Http\Controllers\Api\AuthController::class, 'logout']);
    
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('/projects', [App\Http\Controllers\Api\ProjectController::class, 'index']);
    Route::get('/tags', [App\Http\Controllers\Api\TagController::class, 'index']);
    Route::apiResource('tasks', App\Http\Controllers\Api\TaskController::class);
});
