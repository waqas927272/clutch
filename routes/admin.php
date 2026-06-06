<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ListingController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Driver\OrdersController;
use App\Http\Controllers\Owner\ODashboardController;
use App\Http\Controllers\Owner\OwnerProfileController;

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



Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::post('/change-status', [AdminDashboardController::class, 'changeStatus'])->name('change.status');
        Route::post('/suspend-listing', [AdminDashboardController::class, 'suspendListing'])->name('suspend.listing');

        Route::get('/users', [AdminDashboardController::class, 'getUsers'])->name('users.index');
        Route::post('/users/document/verification', [AdminDashboardController::class, 'verifyUserDocument'])->name('user.document.verification');
        Route::post('/doc-verify-email', [AdminDashboardController::class, 'docVerifyEmail'])->name('users.verify.mail');

        Route::get('/mods', [AdminDashboardController::class, 'getMods'])->name('mods.index');
        Route::post('/create-moderator', [AdminDashboardController::class, 'createMod'])->name('mods.create');
        Route::get('/drivers', [AdminDashboardController::class, 'getDrivers'])->name('drivers.index');
        Route::get('/owners', [AdminDashboardController::class, 'getOwners'])->name('owners.index');
        Route::any('/referals', [AdminDashboardController::class, 'getReferals'])->name('referals.index');

        Route::get('/edit-user/{id}', [AdminDashboardController::class, 'editUser'])->name('edit.user');
        Route::post('/update-user', [AdminDashboardController::class, 'updateUser'])->name('update.user');

        //listings
        Route::get('/listing-pending', [ListingController::class, 'listingPending'])->name('listings.pending');
        Route::get('/listings', [ListingController::class, 'getListings'])->name('listings.index');
        Route::get('/listing-view/{id}', [ListingController::class, 'listingView'])->name('listings.view');
        Route::get('/listing-edit/{id}', [ListingController::class, 'listingEdit'])->name('listings.edit');
        Route::post('/listing-update', [ListingController::class, 'listingUpdate'])->name('listings.update');

        Route::get('/get-model', [ListingController::class, 'getModel'])->name('get.model');

        Route::get('/refund-request', [AdminDashboardController::class, 'refundRequest'])->name('refund.request');
        Route::post('/refund-approve', [AdminDashboardController::class, 'refundApprove'])->name('refund.approve');
        Route::get('/refund-reject', [AdminDashboardController::class, 'refundReject'])->name('refund.reject');

        Route::get('/doc-verification', [ListingController::class, 'docVerification'])->name('doc.verification');

        //reservations
        Route::get('/reservations', [OrderController::class, 'getReservations'])->name('reservations.index');
        Route::get('/order-payment/{id}/{status}', [OrderController::class, 'orderPayment'])->name('order-payment');
        Route::get('/order/hander/{id}/{status}', [OrderController::class, 'handover'])->name('order.handover');

        //payments
        Route::any('/payments', [PaymentController::class, 'getPayments'])->name('payment.index');
        Route::get('/analytics', [PaymentController::class, 'getAnalytics'])->name('analytics.index');

        //Withdraw
        Route::any('/withdraw', [PaymentController::class, 'getWithdraw'])->name('withdraw.index');
        Route::any('/withdraw-approve', [PaymentController::class, 'withdrawApprove'])->name('withdraw.approve');

        //settings
        Route::get('/faqs', [SettingController::class, 'getFaqs'])->name('faqs.index');
        Route::get('/faqs-owner', [SettingController::class, 'getFaqsOwner'])->name('faqs.owner');
        Route::get('/faqs-driver', [SettingController::class, 'getFaqsDriver'])->name('faqs.driver');
        Route::get('/faqs-contact', [SettingController::class, 'getFaqsContact'])->name('faqs.contact');

        Route::post('/faqs-store', [SettingController::class, 'faqsStore'])->name('faqs.store');
        Route::get('/faqs-delete', [SettingController::class, 'faqsDelete'])->name('faqs.delete');

        Route::get('/terms', [SettingController::class, 'getTerms'])->name('terms.index');
        Route::get('/privacy', [SettingController::class, 'getPrivacy'])->name('privacy.index');


        Route::post('/term-privacy-store', [SettingController::class, 'termPrivacyStore'])->name('term.privacy.store');
        Route::get('/term-privacy-delete', [SettingController::class, 'termPrivacyDelete'])->name('term.privacy.delete');


        // Chats
        Route::get('/chats/{id?}', [AdminDashboardController::class, 'getChats'])->name('chats');
        Route::get('/chat-group/{id?}', [AdminDashboardController::class, 'chatGroup'])->name('chat.group');
        Route::get('/chat-see/{id?}', [AdminDashboardController::class, 'chatSee'])->name('chat.see');


        Route::get('/dashboard', function () {
            return redirect()->route('admin.users.index');
        })->middleware(['auth', 'verified'])->name('dashboard');

        // Settings
        Route::get('/settings', [SettingController::class, 'getSettings'])->name('settings');
        Route::post('/settings/profile/update', [SettingController::class, 'updateSettingsProfile'])->name('settings.profile.update');
        Route::post('/settings/account/update', [SettingController::class, 'updateSettingsAccount'])->name('settings.account.update');
        Route::post('/settings/bank/details/update', [SettingController::class, 'updateSettingsBankDetail'])->name('settings.bank.update');

        Route::any('/make-model', [OrderController::class, 'makeModel'])->name('make.model.index');
        Route::post('/store-car-brand', [OrderController::class, 'storeCarBrand'])->name('store.car.brand');
        Route::post('/store-car-model', [OrderController::class, 'storeCarModel'])->name('store.car.model');
        Route::get('/make-brand-delete', [OrderController::class, 'makeBrandDelete'])->name('car.brnad.delete');
        Route::get('/make-model-delete', [OrderController::class, 'makeModelDelete'])->name('car.model.delete');

        Route::post('/update-car-brand', [OrderController::class, 'updateCarBrand'])->name('update.car.brand');
        Route::post('/update-car-model', [OrderController::class, 'updateCarModel'])->name('update.car.model');


        // Banks Routes
        Route::get('/banks', [AdminDashboardController::class, 'Banks'])->name('banks.index');
        Route::post('/store-banks', [AdminDashboardController::class, 'storeBanks'])->name('store.banks');
        Route::post('/update-banks', [AdminDashboardController::class, 'updateBanks'])->name('update.banks');
        Route::get('/delete-banks', [AdminDashboardController::class, 'deleteBanks'])->name('delete.banks');

        Route::get('/owner-profile/{id?}', [AdminDashboardController::class, 'ownerProfile'])->name('owner.profile');
        Route::get('/driver-profile/{id?}', [AdminDashboardController::class, 'driverProfile'])->name('driver.get');

    });


Route::post('/get-group-chat', [AdminDashboardController::class, 'getGroupChat'])->name('get.group.chat');
Route::post('/get-group-chat-users', [AdminDashboardController::class, 'getGroupChatUsers'])->name('get.group.chat.users');
Route::post('/group-chat-store', [AdminDashboardController::class, 'groupChatStore'])->name('group.chat.store');
Route::post('/get-chat-see', [AdminDashboardController::class, 'getChatSee'])->name('get.chat.see');
