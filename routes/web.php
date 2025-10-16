<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;


Route::get('/home', function () {
    return view('page/home');
});

Route::get('/about', function () {
    return view('page/about');
});

Route::get('/services', function () {
    return view('page/service');
});

Route::get('/portfolio', function () {
    return view('page/potfolio');
});

Route::get('/contact', function () {
    return view('page/contact');
});


// Route::get('/', [SiteController::class, 'index'])->name('home');
// Route::get('/about', [SiteController::class, 'about'])->name('about');
// Route::get('/services', [SiteController::class, 'services'])->name('services');
// Route::get('/portfolio', [SiteController::class, 'portfolio'])->name('portfolio');
// Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::post('/contact', [SiteController::class, 'sendMessage'])->name('contact.send');
