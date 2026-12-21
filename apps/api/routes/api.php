<?php

use App\Modules\Identity\Http\Controllers\AuthController;
use App\Modules\Tasks\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

/*
| Cada módulo expõe suas rotas aqui, sempre sob /api/v1.
| Versionar desde o início evita quebrar o front quando um módulo virar serviço.
*/
Route::prefix('v1')->group(function () {
    Route::post('auth/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::post('auth/logout', [AuthController::class, 'logout']);

        Route::get('tasks/export', [TaskController::class, 'export']);
        Route::apiResource('tasks', TaskController::class);
    });
});
