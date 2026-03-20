<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [BookingController::class, 'index'])->name('home');

Route::get('/search', [BookingController::class, 'search'])->name('search');