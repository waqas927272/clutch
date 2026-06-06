<?php

use App\Http\Controllers\Driver\DDashboardController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Owner\ODashboardController;
use App\Http\Controllers\Owner\OwnerProfileController;
use App\Http\Controllers\Owner\OrdersController as OwnerOrdersController;
use App\Http\Controllers\Owner\ListingController as OwnerListingController;
use App\Http\Controllers\Owner\ImageUploadController as OwnerImageUploadController;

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


Route::middleware(['auth', 'verified', 'user', 'suspend_status'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {

        Route::get('/dashboard', [ODashboardController::class, 'getDashboard'])->name('dashboard');

        // Profile
        Route::get('/profile/{step?}', [OwnerProfileController::class, 'getProfile'])->name('profile');
        Route::post('/profile/update/basic', [OwnerProfileController::class, 'updateBasicProfile'])->name('profile.update.basic');
        Route::post('/profile/verification', [OwnerProfileController::class, 'profileVerification'])->name('profile.verification');

        // Wallet
        Route::any('/wallet', [ODashboardController::class, 'getWallet'])->name('wallet');
        // Withdraw
        Route::post('/withdraw-request', [ODashboardController::class, 'withdrawRequest'])->name('withdraw.request');


        Route::get('/referrals', [ODashboardController::class, 'getReferrals'])->name('referrals');
        Route::get('/add-balance', [ODashboardController::class, 'addBalance'])->name('add.balance');
        // Chats
        Route::get('/chats/{id?}', [ODashboardController::class, 'getChats'])->name('chats');
        Route::get('/chat-group/{id?}', [ODashboardController::class, 'chatGroup'])->name('chat.group');

        Route::get('/refund-request', [ODashboardController::class, 'refundRequest'])->name('refund.request');

        // Orders
        Route::get('/orders/', [OwnerOrdersController::class, 'getOrders'])->name('order.index');
        Route::get('/order/{id}/approve/{listing_id?}', [OwnerOrdersController::class, 'approveOrder'])->name('order.approve');
        Route::get('/order/{id}/reject', [OwnerOrdersController::class, 'rejectOrder'])->name('order.reject');
        Route::get('/order/export/{duration?}', [OwnerOrdersController::class, 'exportOrders'])->name('order.export');
        Route::get('/order/hander/{id}/{status}', [OwnerOrdersController::class, 'handover'])->name('order.handover');

        // Transactions
        Route::any('/transactions/', [ODashboardController::class, 'getTransactions'])->name('transaction.index');

        // Listings
        Route::get('/listing/list', [OwnerListingController::class, 'getListings'])->name('listing.index');
        Route::get('/listing/edit/{id}', [OwnerListingController::class, 'editListing'])->name('listing.edit');
        Route::post('/listing/update', [OwnerListingController::class, 'postUpdateListing'])->name('listing.update');
        Route::get('/listing/create', [OwnerListingController::class, 'getCreateListing'])->name('listing.create');
        Route::post('/listing/create', [OwnerListingController::class, 'postCreateListing'])->name('listing.create');
        Route::post('/listing/part/', [OwnerListingController::class, 'getStepHTML'])->name('listing.part');
        Route::post('/listing/models', [OwnerListingController::class, 'getModels'])->name('listing.models');
        Route::get('/listing/update-status/{id}', [OwnerListingController::class, 'updateStatusListing'])->name('listing.update-status');
        Route::post('/listing/delete-image', [OwnerListingController::class, 'deleteImage'])->name('listing.delete-image');

        Route::post('/image/upload/', [OwnerImageUploadController::class, 'uploadImage'])->name('image.upload');

        // Driver
        Route::get('/driver/{id?}', [ODashboardController::class, 'getDriver'])->name('driver.get');
        Route::post('/review', [ODashboardController::class, 'postCreateReview'])->name('review.create');

        // Insurance
        Route::get('/insurance', [ODashboardController::class, 'Insurance'])->name('insurance.index');
        Route::post('/insurance-store', [ODashboardController::class, 'insuranceStore'])->name('insurance.store');

        // Settings
        Route::get('/settings', [OwnerProfileController::class, 'getSettings'])->name('settings');
        Route::post('/settings/profile/update', [OwnerProfileController::class, 'updateSettingsProfile'])->name('settings.profile.update');
        Route::post('/settings/account/update', [OwnerProfileController::class, 'updateSettingsAccount'])->name('settings.account.update');
        Route::post('/settings/bank/details/update', [OwnerProfileController::class, 'updateSettingsBankDetail'])->name('settings.bank.update');
    });
