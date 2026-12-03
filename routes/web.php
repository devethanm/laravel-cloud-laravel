<?php

use App\Http\Controllers\DemoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DemoController::class, 'home']);
Route::get('/performance', [DemoController::class, 'performance']);
Route::get('/resources', [DemoController::class, 'resources']);
Route::get('/api/status', [DemoController::class, 'status']);
