<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return "Welcome! Your account is active, and you have access to this page.";
})->middleware(['auth', 'check.status']);

Route::get('/home', function () {
    return "This is the home page. Inactive users are redirected here.";
});