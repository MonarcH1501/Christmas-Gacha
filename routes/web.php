<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParticipanController;

Route::get('/', [ParticipanController::class, 'index'])->name('gacha');

