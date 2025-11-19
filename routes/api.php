<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParticipanController;

Route::get('/participants', [ParticipanController::class, 'list']);
Route::post('/participants', [ParticipanController::class, 'add']);
Route::post('/pick', [ParticipanController::class, 'pickRandom']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
