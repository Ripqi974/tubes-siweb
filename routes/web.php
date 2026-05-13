<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\FeedbackController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('menus', MenuController::class);
Route::resource('promos', PromoController::class);
Route::resource('locations', LocationController::class);
Route::resource('feedbacks', FeedbackController::class)->only([
    'index',
    'store',
    'destroy'
]);