<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\UserController;


Route::middleware('auth:api','blacklist')->group(function () {

    Route::get('/dashboard', [ContentController::class, 'dashboard']);

    // Только для premium
    Route::get('/video', [ContentController::class, 'video'])
        ->middleware('premium');

    // Админский роут + логирование
    Route::get('/admin', [UserController::class, 'index'])
        ->middleware('admin.log');
});