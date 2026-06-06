<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;

// use App\Http\Controllers\Owner\PaymentController as OwnerPaymentController;
use App\Http\Controllers\PaystackController;

/*
|--------------------------------------------------------------------------
| Owner Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::middleware([])
->prefix('paystack')
->name('paystack.')
->group(function () {
    // Owner Listing
    Route::get('/listing/paid/{listing_id}/{token}', [PaystackController::class, 'payListing'])->name('listing.paid');

    // Withdraw
    Route::post('/withdraw', [PaystackController::class, 'withdraw'])->name('withdraw');
    Route::post('/withdraw/finalize', [PaystackController::class, 'finalizeWithdraw'])->name('withdraw.otp');
    
    // Add this route for the AJAX request to resolve account details
    //Route::get('/bank-list', [PaystackController::class, 'getBanks']);
    Route::post('/resolve-bank-account', [PaystackController::class, 'processAccountDetails']);
});

