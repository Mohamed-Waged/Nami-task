<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::get('/dashboard/data', [DashboardController::class, 'getData']);

Route::prefix('admin')->middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard', function () {
        return response()->json([
            'message' => 'Authorized',
            'admin' => auth()->user(),
        ]);
    });
});