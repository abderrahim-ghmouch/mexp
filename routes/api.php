<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItineraryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Public routes
Route::get('itineraries', [ItineraryController::class, 'index']);

// Protected routes
Route::middleware('auth:api')->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);

    // Itinerary management
    Route::post('itineraries', [ItineraryController::class, 'create']);
    Route::put('itineraries/{id}', [ItineraryController::class, 'update']);
    Route::delete('itineraries/{id}', [ItineraryController::class, 'delete']);

    // Wishlist managed via ItineraryController
    Route::get('wishlist', [ItineraryController::class, 'wishlistIndex']);
    Route::post('wishlist', [ItineraryController::class, 'addToWishlist']);
    Route::delete('wishlist/{itinerary_id}', [ItineraryController::class, 'removeFromWishlist']);
});
