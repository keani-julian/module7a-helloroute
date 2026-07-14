<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return 'Hello from Laravel!';
});

Route::get('/greet/{River}', function ($River) {
    return "Hello, " . ucfirst($River) . "!";
});

Route::get('/greet/{Luna}', function ($Luna) {
    return "Hello, " . ucfirst($Luna) . "!";
});