<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SEOs\SEO;
use App\Http\Middleware\User;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        // $url = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'];

        $data = [
            'title' => 'Login - Clutch',
            'description' => 'Log in to your Clutch account for seamless car rental experiences. Join thousands of satisfied users accessing a wide range of vehicles for rent from locals.',
            'keywords' => 'Clutch, car rental, peer-to-peer, login, rent a car, vehicle rental',
            // 'image' => $url.'/fav/favicon.ico',
            // Other view data as needed
        ];

        // Render the view with SEO meta data and additional parameters
        // return view('auth.login');
        // return SEO::view('pages.login', $data);
        return view('pages.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        //Get Role for login
        $user = DB::table('users')->where('email', $request->email)->first();
        $request->authenticate();
        $request->session()->regenerate();

        switch ($user->role) {
            case 'admin':
            case 'moderator':
                return redirect()->intended('/admin/drivers');
            case 'driver':
                return redirect()->route('driver.dashboard');
            case 'owner':
                return redirect()->route('owner.dashboard');
            default:
                return redirect()->intended(RouteServiceProvider::HOME);
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
