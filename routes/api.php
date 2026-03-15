<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TranslationController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;


Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {

    Route::apiResource('translations', TranslationController::class);

    Route::get(
        '/translations/export/{locale}',
        [TranslationController::class, 'export']
    );
});
