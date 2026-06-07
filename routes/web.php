<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — SEGYRIC BET
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', function () {
    return view('index');
})->name('home');

// Auth Routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/signup', function () {
    return view('auth.signup');
})->name('signup');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');
