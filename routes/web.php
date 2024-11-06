<?php

use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::fallback(function() {
    return view('404'); // la vue 404.blade.php
});

Route::get('/contact', [Photoscontroller::class, 'Contact']);
Route::get('/apropos', [FirstController::class, 'apropos']);