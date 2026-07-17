<?php

use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\MetricsController;
// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::middleware('api.request.log')->group(function (): void {
    Route::post('/contact', ContactController::class);
    Route::get('/metrics', MetricsController::class);
});
