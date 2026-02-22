<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('portfolio.index');
});

Route::get('/about', function () {
    return view('portfolio.about');
})->name('about');

Route::get('/activities', function () {
    return view('portfolio.activities');
})->name('activities');

Route::get('/experience', function () {
    return view('portfolio.experience');
})->name('experience');

Route::get('/contact', function () {
    return view('portfolio.contact');
})->name('contact');
