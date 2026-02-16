<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemoController;
use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/index', [DemoController::class, 'index']);
Route::get('/profile', [DemoController::class, 'profileEntry']);
Route::get('/profile', [DemoController::class, 'update']);
Route::get('/profile', [DemoController::class, 'relation']);
