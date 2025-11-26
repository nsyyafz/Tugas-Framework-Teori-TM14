<?php

use Illuminate\Support\Facades\Route;

// Route utama langsung ke blank page
Route::get('/', function () {
    return view('blank-page');
})->name('home');

// Route khusus blank page
Route::get('/blank-page', function () {
    return view('blank-page');
})->name('blank-page');