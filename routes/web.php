<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return inertia('Home');
});

Route::get('/', fn() => Inertia::render('Home'))->name('home');
Route::get('/videos', fn() => Inertia::render('Videos'))->name('videos');
Route::get('/news', fn() => Inertia::render('News'))->name('news');
Route::get('/statistics', fn() => Inertia::render('Statistics'))->name('statistics');
Route::get('/photo-galleries', fn() => Inertia::render('PhotoGalleries'))->name('photos');
