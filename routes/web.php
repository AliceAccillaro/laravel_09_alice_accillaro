<?php

use App\Http\Controllers\PubblicController;
use App\Http\Controllers\MovieController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PubblicController::class, 'homepage'])->name('homepage');

Route::get('/Chi-siamo', [PubblicController::class, 'aboutUs'])->name('aboutUs');

Route::get('/Chi-siamo/detail/{nome}', [PubblicController::class, 'aboutUsDetail'])->name('aboutUsDetail');

Route::get('/Contatti', function () {
    return view('contacts');
})->name('contacts');

Route::get('/movies', [MovieController::class, 'MovieList'])->name('movie.list');

Route::get('/movie/detail/{id}', [MovieController::class, 'MovieDetail'])->name('movie.detail');

// invio mail

Route::post('/contact-us', [PubblicController::class, 'contactUs'])->name('contactUs');

// inserimento film

Route::get('/movie/create', [MovieController::class, 'create'])->name('movie.create');
Route::post('/movie/submit', [MovieController::class, 'store'])->name('movie.submit');