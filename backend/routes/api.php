<?php

use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SeatController;
use Illuminate\Support\Facades\Route;

Route::post('/Register',[AuthenticationController::class,'Register']);
Route::post('/Login',[AuthenticationController::class,'Login']);
Route::get('/Movies',[MovieController::class,'index']);
Route::get('/movies/{movie}',[MovieController::class,'show']);
Route::get('/rooms',[RoomController::class,'index']);
Route::get('/schedules',[ScheduleController::class,'index']);
Route::get('schedules/{schedule}/seats',[ScheduleController::class,'ScheduleSeats']);

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/Logout',[AuthenticationController::class,'Logout']);
    Route::patch('bookings/{booking}/cancel', [BookingController::class, 'cancel']);
    Route::patch('/bookings/{booking}/complete',[BookingController::class,'complete']);

   Route::middleware('role:admin')->group(function(){
    Route::apiResource('movies',MovieController::class)->except(['index', 'show']);
    Route::apiResource('rooms',RoomController::class)->except('index');
    Route::apiResource('seats',SeatController::class)->except(['store','delete','show']);
    Route::apiResource('schedules',ScheduleController::class)->except('index');
    Route::apiResource('bookings',BookingController::class);
    Route::get('user-bookings', [BookingController::class, 'userBooking']);
   });
        
});
