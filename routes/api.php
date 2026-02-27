<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\Api\OTPController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ApartmentController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\NotificationController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Public
Route::get('/apartments', [ApartmentController::class, 'index']);
Route::get('/apartments/{apartment}', [ApartmentController::class, 'show']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// - OTP -
Route::prefix('forgot-password')->group(function () {
    Route::post('/send-otp', [OTPController::class, 'sendResetOtp']);
    Route::post('/verify-otp', [OTPController::class, 'verifyResetOtp']);
    Route::post('/reset', [AuthController::class, 'resetPassword']);
});

// Protected: require token and approved
Route::middleware(['auth:sanctum', 'ensure.approved'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/apartments', [ApartmentController::class, 'store']);
    Route::post('/bookings', [BookingController::class, 'store']);

    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel']);
    Route::post('/bookings/{booking}/request-update', [BookingController::class, 'requestUpdate']);
    Route::get('/bookings/my', [BookingController::class, 'myBookings']);
    Route::post('/apartments/{apartment}/rate', [ApartmentController::class, 'rate']);

    // Favorites
    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/favorites/{apartment}', [FavoriteController::class, 'store']);
    Route::delete('/favorites/{apartment}', [FavoriteController::class, 'destroy']);

    Route::get('/notifications', [NotificationController::class, 'getNotifications']);

    // conversations
    Route::get('/conversations', [ConversationController::class, 'index']);
    Route::post('/conversations', [ConversationController::class, 'store']);
    Route::get('/conversations/{conversation}/messages', [ConversationController::class, 'messages']);
    Route::post('/conversations/{conversation}/mark-read', [ConversationController::class, 'markRead']);

    // messages
    Route::post('/conversations/{conversation}/messages', [MessageController::class, 'store']);
    Route::post('/messages/{message}/mark-read', [MessageController::class, 'markAsRead']);


    Route::prefix('owner')->group(function () {
        Route::get('/bookings/pending', [OwnerController::class, 'pendingBookings']);
        Route::get('/bookings/all', [OwnerController::class, 'indexAllBookings']);
        Route::post('/bookings/{booking}/approve', [OwnerController::class, 'approveBooking']);
        Route::post('/bookings/{booking}/reject', [OwnerController::class, 'rejectBooking']);
        Route::post('/bookings/{booking}/approve-update', [OwnerController::class, 'approveUpdate']);
        Route::post('/bookings/{booking}/reject-update', [OwnerController::class, 'rejectUpdate']);
    });
});

// Admin routes: require auth + approved + admin
Route::prefix('admin')->middleware(['auth:sanctum', 'ensure.approved', 'ensure.admin'])->group(function () {
    // users
    Route::get('/users/pending', [AdminController::class, 'pendingUsers']);
    Route::post('/users/{user}/approve', [AdminController::class, 'approveUser']);
    Route::post('/users/{user}/reject', [AdminController::class, 'rejectUser']);
    Route::get('/users', [AdminController::class, 'allUsers']);
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser']);

    // apartments
    Route::get('/apartments/pending', [AdminController::class, 'pendingApartments']);
    Route::post('/apartments/{apartment}/approve', [AdminController::class, 'approveApartment']);
    Route::post('/apartments/{apartment}/reject', [AdminController::class, 'rejectApartment']);
});
