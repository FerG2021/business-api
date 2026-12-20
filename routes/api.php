<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\CategoryController;
use App\Events\TenantNotification;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/test-broadcast', function (Request $request) {
        $user = $request->user();

        broadcast(new TenantNotification(
            $user->tenant_id,
            $request->input('message', 'Hola desde Reverb')
        ));

        return response()->json(['status' => 'sent']);
    });

    Route::apiResource('clients', ClientController::class);
    Route::apiResource('categories', CategoryController::class);
});
