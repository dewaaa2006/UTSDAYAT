<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RoomController; // Tambahkan ini

// 1. Route Autentikasi (Tidak Perlu Token)
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// 2. Route yang Dilindungi (Perlu Token: Authorization: Bearer <token>)
Route::middleware('auth:sanctum')->group(function () {
    // CRUD Rooms
    Route::resource('rooms', RoomController::class)->except(['create', 'edit']);
    
    // Logout
    Route::post('logout', [AuthController::class, 'logout']);
});
