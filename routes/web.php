<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\ToursController;

Route::get('/', [PagesController::class, 'home']);

Route::get('/about', [PagesController::class, 'about']);

Route::get('/tours', [ToursController::class, 'index']);

Route::resource('resorts', ToursController::class);

Route::get('/resorts/{id}/booking', [App\Http\Controllers\ToursController::class, 'bookingForm'])->name('resorts.booking');

Route::post('/resorts/{id}/booking', [App\Http\Controllers\ToursController::class, 'storeBooking'])->name('resorts.booking.store');