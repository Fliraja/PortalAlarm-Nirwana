<?php

use App\Http\Controllers\AlarmApiController;
use App\Http\Controllers\QzTrayController;
use Illuminate\Support\Facades\Route;

Route::get('/alarm/{unit}/poll', [AlarmApiController::class, 'poll']);
Route::get('/alarm/{unit}/history', [AlarmApiController::class, 'history']);
Route::post('/alarm/{id}/ack', [AlarmApiController::class, 'ack']);

Route::get('/qz/certificate', [QzTrayController::class, 'certificate']);
Route::post('/qz/sign', [QzTrayController::class, 'sign']);
