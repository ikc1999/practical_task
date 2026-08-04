<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\EstimateController;
use App\Http\Controllers\Api\AiAssistantController;
use App\Http\Controllers\Api\AuthController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user()->load('roles', 'permissions');
    });

    Route::apiResource('contacts', ContactController::class);
    Route::apiResource('tasks', TaskController::class);
    Route::apiResource('invoices', InvoiceController::class);
    Route::apiResource('estimates', EstimateController::class);
    
    // Exports
    Route::post('exports/{entity}', [\App\Http\Controllers\Api\ExportController::class, 'initiate']);
    Route::get('exports/{entity}/status', [\App\Http\Controllers\Api\ExportController::class, 'status']);
    Route::get('exports/{entity}/download', [\App\Http\Controllers\Api\ExportController::class, 'download']);
    
    Route::post('ai/query', [AiAssistantController::class, 'query']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
