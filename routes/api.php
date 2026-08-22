<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuthController;

// event
Route::get('/events',[EventController::class, 'index']);
Route::post('/events',[EventController::class, 'store']);
Route::get('/events/{id}',[EventController::class, 'show']); //id (dinamis)
Route::put('/events/{id}',[EventController::class, 'update']);
Route::delete('/events/{id}', [EventController::class, 'destroy']);

// ticket
Route::post('/tickets', [TicketController::class, 'store']);
Route::get('/tickets', [TicketController::class, 'index']);
Route::get('/events/{id}/tickets', [TicketController::class, 'byEvent']);

Route::put('/tickets/{id}', [TicketController::class, 'update']);
Route::delete('/tickets/{id}', [TicketController::class, 'destroy']);

//order
Route::post('/orders', [OrderController::class, 'store'])
    ->middleware('auth:sanctum');
Route::get('/orders', [OrderController::class, 'index'])
    ->middleware('auth:sanctum');
Route::get('/orders/{id}', [OrderController::class, 'show'])
    ->middleware('auth:sanctum');
Route::put('/orders/{id}', [OrderController::class, 'update'])
    ->middleware('auth:sanctum');
Route::delete('/orders/{id}', [OrderController::class, 'destroy'])
    ->middleware('auth:sanctum');

Route::get('/my-orders', [OrderController::class, 'myOrders'])
    ->middleware('auth:sanctum');

// auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
