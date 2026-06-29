<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\BlueprintController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/blueprints', [BlueprintController::class, 'index']);
    Route::get('/blueprints/{blueprint}', [BlueprintController::class, 'show']);
    Route::post('/blueprints', [BlueprintController::class, 'store']);
});
