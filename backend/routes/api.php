<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ResumeNoteController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return response()->json($request->user());
    });

    Route::put('tasks/{task}/resume-note', [ResumeNoteController::class, 'store'])->whereNumber('task');
    Route::delete('tasks/{task}/resume-note', [ResumeNoteController::class, 'destroy'])->whereNumber('task');
    Route::apiResource('tasks', TaskController::class);
});
