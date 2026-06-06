<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MessageController;

/*
|--------------------------------------------------------------------------
| Messaging Routes
|--------------------------------------------------------------------------
|
| Here is where you can register Messaging routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route group for messaging-related routes
Route::prefix('messaging')->group(function () {
    // Send a WhatsApp message
    Route::post('/send-whatsapp', [MessageController::class, 'sendWhatsAppMessage']);

    // Send an SMS
    Route::post('/send-sms', [MessageController::class, 'sendSMS']);

    // Receive messages from Terragon Messaging
    Route::post('/receive-messages', [MessageController::class, 'receiveMessages']);
});
