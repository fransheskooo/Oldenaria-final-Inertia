<?php

use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->get('/check-availability', [RoomController::class, 'checkAvailability'])
    ->name('api.rooms.check-availability');
