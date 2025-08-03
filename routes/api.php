<?php

use App\Http\Controllers\Api\v1\AuthController;
use App\Http\Controllers\Api\v1\TranslationController;
use Illuminate\Http\Request;
// echo "dd";
// die();
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:10,1')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    })->middleware('auth:sanctum');

    Route::post('login', [AuthController::class, 'login'])->name('login');
    Route::middleware('auth:sanctum')->group(function () {

        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/translations', [TranslationController::class, 'index']); // View/Search translations
        Route::post('/translations', [TranslationController::class, 'store']); // Create translation
        Route::post('/translations/{id}', [TranslationController::class, 'update']); // Update translation
        Route::get('/translations/export', [TranslationController::class, 'export']); // Export translations
    });
});
