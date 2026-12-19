<?php

use Illuminate\Support\Facades\Route;
use PHPUnit\Runner\HookMethod;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/register', function() {
    return 'thank you';
});

Route::get('/home', function ()  {
    return view('home');
});