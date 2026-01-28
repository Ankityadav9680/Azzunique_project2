<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserControllers;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\demoController;
use App\Http\Controllers\loginController;

// Welcome page
Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [HomeController::class, 'index']);
Route::get('/demo', [demoController::class, 'demo']);
// Route::get('/login', [loginController::class, 'login']);
Route::get('/login', [loginController::class, 'login'])->name('login');





