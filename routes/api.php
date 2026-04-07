<?php

use App\Http\Controllers\EventApiController;
use Illuminate\Support\Facades\Route;

Route::get('events', [EventApiController::class, 'index'])->name('events.api');