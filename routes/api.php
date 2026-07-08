<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BukuController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', function (Request $request) {
        return response()->json([
            'user' => $request->user()
        ]);
    });

    Route::get('/bukus', [BukuController::class, 'index']);
    Route::post('/bukus', [BukuController::class, 'store']);
    Route::put('/bukus/{id}', [BukuController::class, 'update']);
    Route::delete('/bukus/{id}', [BukuController::class, 'destroy']);
});