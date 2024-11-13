<?php

use Illuminate\Support\Facades\Route;
use App\HTTP\Controllers\Photoscontroller;

Route::get('/', function () {
    return view('welcome');
});


Route::fallback(function() {
    return view('404'); 
});

Route::get('/contact', [Photoscontroller::class, 'Contact']);
Route::get('/apropos', [Photoscontroller::class, 'apropos']);
Route::get("/", [Photoscontroller::class, 'index']);