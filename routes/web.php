<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('p2');
});

Route::get('/p3', function () {
    return view('p3');
});
