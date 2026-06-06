<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Driver\DDashboardController;
use App\Http\Controllers\Driver\OrdersController;
use App\Http\Controllers\Driver\DriverProfileController;

/*
|--------------------------------------------------------------------------
| Driver Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::middleware(['auth', 'verified', 'user', 'suspend_status'])
    ->prefix('driver')
    ->name('driver.')
    ->group(function () {

        // Dashboard
        Route::any('/dashboard', [DDashboardController::class, 'getDashboard'])->name('dashboard');

        // Profile
        Route::get('/profile/{step?}', [DriverProfileController::class, 'getProfile'])->name('profile');
        Route::post('/profile/update/basic', [DriverProfileController::class, 'updateBasicProfile'])->name('profile.update.basic');
        Route::post('/profile/verification', [DriverProfileController::class, 'profileVerification'])->name('profile.verification');

        Route::get('/wallet', [DDashboardController::class, 'getWallet'])->name('wallet');

        Route::any('/referrals', [DDashboardController::class, 'getReferrals'])->name('referrals');
        Route::get('/add-balance', [DDashboardController::class, 'addBalance'])->name('add.balance');

        Route::get('/get-makes', [DDashboardController::class, 'getMakes'])->name('get.makes');
        Route::get('/get-models', [DDashboardController::class, 'getModels'])->name('get.models');
        Route::get('/get-year', [DDashboardController::class, 'getYear'])->name('get.year');

        // Chats
        Route::get('/chats/{id?}', [DDashboardController::class, 'getChats'])->name('chats');
        Route::get('/chat-group/{id?}', [DDashboardController::class, 'chatGroup'])->name('chat.group');

        // Vehicle
        Route::get('/vehicle/{id}/', [DDashboardController::class, 'getVehicle'])->name('vehicle');

        // Orders
        Route::get('/orders/', [OrdersController::class, 'getOrders'])->name('order.index');
        Route::get('/orders/active', [OrdersController::class, 'getActiveOrders'])->name('order.active');
        Route::get('/orders/completed', [OrdersController::class, 'getCompletedOrders'])->name('order.completed');
        Route::get('/orders/cancel', [OrdersController::class, 'getCancelOrders'])->name('order.cancel');
        Route::get('/orders/approved', [OrdersController::class, 'getApprovedOrders'])->name('order.approved');
        Route::get('/order/{id}', [OrdersController::class, 'getOrder'])->name('order.get');
        Route::get('/orders/pay/{id?}', [OrdersController::class, 'orderPayment'])->name('order.pay');
        Route::post('/orders/payment-process', [OrdersController::class, 'orderPaymentProcess'])->name('order.payment-process');
        Route::post('/orders/refund', [OrdersController::class, 'refund'])->name('order.refund');
        Route::any('/refund-request', [OrdersController::class, 'refundRequest'])->name('refund.request');
        Route::post('/cancel/status', [OrdersController::class, 'cancelStatus'])->name('cancel.status');

        // Transactions
        Route::any('/transactions/', [OrdersController::class, 'getTransactions'])->name('transaction.index');
        Route::any('/transactions/profile', [OrdersController::class, 'getTransactionsPrfile'])->name('transaction.profile');

        // Booking
        Route::get('/book/{id}/{slug}', [OrdersController::class, 'getCreateOrder'])->name('book.get');
        Route::post('/book/{id}', [OrdersController::class, 'postCreateOrder'])->name('book.post');

        Route::post('/review/{id}', [OrdersController::class, 'postCreateReview'])->name('review.create');

        Route::get('/owner-profile/{id?}', [OrdersController::class, 'ownerProfile'])->name('owner.profile');
    });
