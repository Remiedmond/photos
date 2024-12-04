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
Route::get('/photos', [Photoscontroller::class, 'photos'])->middleware('auth');
Route::get('/apropos', [Photoscontroller::class, 'apropos']);
Route::get("/", [Photoscontroller::class, 'index']);
Route::get("/albums/{id}", [Photoscontroller::class, 'detailalbum'])->where("id", "[0-9]+");
Route::post('/photos/ajoutphotos', [Photoscontroller::class, 'ajoutphotos'])->middleware('auth');
Route::post('/photos/ajoutalbum', [Photoscontroller::class, 'ajoutalbum'])->middleware('auth');