<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\PackageController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\BookingDetailController;
use App\Http\Controllers\Api\PaymentController;

// Auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Users
Route::apiResource('users', UserController::class);

// Packages
Route::apiResource('packages', PackageController::class);

// Bookings
Route::apiResource('bookings', BookingController::class);

// Booking Details
Route::apiResource('booking-details', BookingDetailController::class);

// Payments
Route::apiResource('payments', PaymentController::class);
