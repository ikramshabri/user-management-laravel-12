<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
// Nama route API dipisahkan dari route web (users.*) agar redirect login
// selalu menuju halaman HTML /users, bukan endpoint JSON /api/users.
Route::middleware('api.token')->apiResource('users', UserController::class)->names('api.users');
