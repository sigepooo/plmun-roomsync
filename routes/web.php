<?php

use App\Http\Controllers\BuildingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomReservationController;
use Illuminate\Support\Facades\Route;

// Public Real-Time Campus Room Directory & Status Board
Route::get('/', [RoomController::class, 'directory'])->name('directory');

// Public Room Reservation Request, Status Tracker, Check-In & Early Time-Out
Route::get('/reservations/create', [RoomReservationController::class, 'create'])->name('reservations.create');
Route::post('/reservations', [RoomReservationController::class, 'store'])->name('reservations.store');
Route::get('/reservations/track', [RoomReservationController::class, 'track'])->name('reservations.track');
Route::post('/reservations/{reservation}/check-in', [RoomReservationController::class, 'checkIn'])->name('reservations.checkIn');
Route::post('/reservations/{reservation}/check-out', [RoomReservationController::class, 'checkOut'])->name('reservations.checkOut');

// Authenticated Custodian & Admin Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [RoomController::class, 'dashboard'])->name('dashboard');
    Route::get('/reports', [RoomController::class, 'reports'])->name('reports');

    // Admin-Only: Campus Buildings Management, Retrieve & End-of-Day Reset
    Route::resource('buildings', BuildingController::class)->except(['show']);
    Route::post('/buildings/{id}/restore', [BuildingController::class, 'restore'])->name('buildings.restore');
    Route::post('/rooms/reset-all', [RoomController::class, 'resetAll'])->name('rooms.resetAll');

    // Rooms CRUD + Quick Real-Time Status Toggle + Retrieve Deleted
    Route::resource('rooms', RoomController::class);
    Route::patch('/rooms/{room}/status', [RoomController::class, 'updateStatus'])->name('rooms.status');
    Route::post('/rooms/{id}/restore', [RoomController::class, 'restore'])->name('rooms.restore');

    // Room Reservations Review, Approval Queue & Authorized Reservers (Profs & Class Reps)
    Route::get('/reservations', [RoomReservationController::class, 'index'])->name('reservations.index');
    Route::patch('/reservations/{reservation}/approve', [RoomReservationController::class, 'approve'])->name('reservations.approve');
    Route::patch('/reservations/{reservation}/decline', [RoomReservationController::class, 'decline'])->name('reservations.decline');
    Route::post('/class-reps', [RoomReservationController::class, 'storeClassRep'])->name('class-reps.store');
    Route::delete('/class-reps/{classRep}', [RoomReservationController::class, 'destroyClassRep'])->name('class-reps.destroy');

    // User Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';