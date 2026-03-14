<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "dashboard";
});

Route::get('/dashboard', function () {
    return view('dashboard');
});