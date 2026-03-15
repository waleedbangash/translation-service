<?php

use Illuminate\Support\Facades\Route;


Route::get('api/docs', function () {
    return view('welcome');
});
Route::get('/', function () {
    return view('welcome');
});
