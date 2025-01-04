<?php

use Illuminate\Support\Facades\Route;
use App\HTTP\Controllers\Photoscontroller;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('welcome');
});


Route::fallback(function() {
    return view('404'); 
});

Route::get('/contact', [Photoscontroller::class, 'Contact']);
Route::get('/photos', [Photoscontroller::class, 'photos']);
Route::get('/recherche', [Photoscontroller::class, 'recherche']);
Route::get('/apropos', [Photoscontroller::class, 'apropos']);
Route::get("/", [Photoscontroller::class, 'index']);
Route::get("/tags", [Photoscontroller::class, 'tags']);
Route::get("/albums/{id}", [Photoscontroller::class, 'detailalbum'])->where("id", "[0-9]+");
Route::post("/albums/supprimer/{id}", [Photoscontroller::class, 'supprimerAlbum'])->where("id", "[0-9]+")->middleware('auth');
Route::post('/photos/ajoutphotos', [Photoscontroller::class, 'ajoutphotos'])->middleware('auth');
Route::post('/photos/ajoutalbum', [Photoscontroller::class, 'ajoutalbum'])->middleware('auth');
Route::post("/photos/supprimer/{id}", [Photoscontroller::class, 'supprimerPhoto'])->where("id", "[0-9]+")->middleware('auth');
Route::get('/mesphotos', [Photoscontroller::class, 'mesphotos'])->middleware('auth');
Route::get("/tags/{id}", [Photoscontroller::class, 'detailTag'])->where("id", "[0-9]+")->name('detailTag');
Route::post('/contact', [ContactController::class, 'envoyerMessage'])->name('contact.envoyer');