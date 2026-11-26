<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])
    ->name('home');

Route::get('/hello/{name?}', [PageController::class, 'hello'])
    ->name('hello');

Route::get('/user/{id}', [PageController::class, 'show'])
    ->whereNumber('id');
