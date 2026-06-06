<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Define routes for the public pages
// Route::get('/', [HomeController::class, 'homepage'])->name('home');

Route::get('/', [HomeController::class, 'newHome'])->name('home');

Route::get('/cars');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/driverguide', [HomeController::class, 'driverguide'])->name('driverguide');
Route::get('/ownerguide', [HomeController::class, 'ownerguide'])->name('ownerguide');

Route::post('/reach-out', [HomeController::class, 'reachOut'])->name('reach.out');
Route::post('/sub-mail', [HomeController::class, 'subMail'])->name('sub.mail');

 //privacy OR Terms
 Route::get('/terms', [HomeController::class, 'getTerms'])->name('get.terms');
 Route::get('/privacy', [HomeController::class, 'getPrivacy'])->name('get.privacy');
 Route::get('/cookie', [HomeController::class, 'cookiePolicy'])->name('cookie-policy');

// Route::get('/search', [HomeController::class, 'search'])->name('search');

Route::get('/list-your-car', [HomeController::class, 'listYourCar'])->name('list-your-car');
Route::get('/car-rental', [HomeController::class, 'carRental'])->name('car-rental');
