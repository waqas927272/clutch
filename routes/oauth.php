<?php

use App\Http\Controllers\OAuthLoginController;
use Illuminate\Support\Facades\Route;



/***** Google *****/
Route::get('/login/google', [OAuthLoginController::class, 'redirectToGoogle'])
    ->name('oauth.google.get');
Route::get('/oauth/google', [OAuthLoginController::class, 'handleGoogleCallback'])
    ->name('oauth.google.handle');


/***** Facebook *****/
Route::get('/login/facebook', [OAuthLoginController::class, 'redirectToFacebook'])
    ->name('oauth.facebook.get');
Route::get('/oauth/facebook', [OAuthLoginController::class, 'handleFacebookCallback'])
    ->name('oauth.facebook.handle');
