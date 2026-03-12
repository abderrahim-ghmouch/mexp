<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ItineraryController;
use App\Http\Controllers\WishlistController;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Public routes
Route::get('itineraries', [ItineraryController::class, 'index']);

// Protected routes
Route::middleware('auth:api')->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);

    Route::post('itineraries', [ItineraryController::class, 'create']);
    Route::put('itineraries/{id}', [ItineraryController::class, 'update']);
    Route::delete('itineraries/{id}', [ItineraryController::class, 'delete']);

    // Wishlist
    Route::get('wishlist', [WishlistController::class, 'index']);
    Route::post('wishlist', [WishlistController::class, 'store']);
    Route::delete('wishlist/{itinerary_id}', [WishlistController::class, 'destroy']);
});

