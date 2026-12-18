<?php

use App\Http\Controllers\AlarmPageController;
use App\Http\Controllers\ResepPrintController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/apotek/resep/{noResep}/data', [ResepPrintController::class, 'data'])
    ->where('noResep', '[A-Za-z0-9\/_-]+')
    ->name('apotek.resep.data');

Route::get('/apotek/resep/{noResep}/pdf', [ResepPrintController::class, 'pdf'])
    ->where('noResep', '[A-Za-z0-9\/_-]+')
    ->name('apotek.resep.pdf');

Route::get('/apotek/resep/{noResep}/print', [ResepPrintController::class, 'show'])
    ->where('noResep', '[A-Za-z0-9\/_-]+')
    ->name('apotek.resep.print');

Route::get('/{unit}', [AlarmPageController::class, 'show'])
    ->whereIn('unit', ['lab', 'radiologi', 'apotek'])
    ->name('alarm.page');
