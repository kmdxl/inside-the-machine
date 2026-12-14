<?php

use App\Http\Controllers\ComponentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;

Route::post('/language', [LocaleController::class, 'update'])
    ->name('language.update');

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/components', [ComponentController::class, 'index'])
    ->name('components.index');

Route::get('/components/{id}', [ComponentController::class, 'show'])
    ->whereNumber('id')
    ->name('components.show');

Route::get('/about', [HomeController::class, 'about'])
    ->name('about');
