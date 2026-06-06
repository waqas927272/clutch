<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider, and all of them
| will be assigned to the "web" middleware group. Make something great!
|
*/

/************************* Coming Soon Override *******************************/
// Uncomment the following lines to temporarily show a "coming soon" page
// Route::any('{any}', function () {
//     return view('coming_soon.index');
// })->where('any', '^(?!.*\.(css|js|mp4)).*$')->name('coming_soon');
/************************* //////////////////// *******************************/
// Uncomment the following line to redirect all requests to the "coming soon" page
// Route::get('/', function(){
//     return view('coming_soon.index');
// });


// Dashboard route accessible only to authenticated and verified users
Route::get('/dashboard', [HomeController::class, 'Dashboard'])->middleware(['auth', 'verified'])->name('dashboard');

// Group of routes accessible only to authenticated, verified, and specific role users
Route::middleware(['auth', 'verified', 'user'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/online/ping', [ProfileController::class, 'ping'])->name('online.ping');

    // Redirects
    Route::get('/chats', function () {
        // Redirect driver role to specific chat page
        if (auth()->user()->role == 'driver') {
            return redirect()->route('driver.chats');
        }
    })->name('chats');
});

Route::post('/notification/read', [NotificationController::class, 'read'])->name('notifications.read');
Route::post('/message/read', [NotificationController::class, 'messageRead'])->name('message.read');

// Chat routes
Route::post('/chat', [ChatController::class, 'get'])->name('chat.get');
Route::post('/chat/post', [ChatController::class, 'post'])->name('chat.post');

// Include additional route files
require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';
require __DIR__ . '/driver.php';
require __DIR__ . '/owner.php';
require __DIR__ . '/paystack.php';
require __DIR__ . '/dev.php';
require __DIR__ . '/oauth.php';
require __DIR__ . '/message.php';
require __DIR__ . '/pages.php';
