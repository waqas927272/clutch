<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Laravel\Socialite\Facades\Socialite;

use Carbon\Carbon;

use App\Models\User;

class OAuthLoginController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect(['redirect_uri' => route('oauth.google.handle')]);
    }

    public function handleGoogleCallback()
    {
        $sUser = Socialite::driver('google')->user();
        $name = $sUser->name;
        $tmp = explode(' ', $name, 2);
        $firstname = $tmp[0];
        $lastname = @$tmp[1] ?? '';
        $user = User::where('email', $sUser->email)->first();
        if($user){
            $user->update([
                'google_id' => $sUser->id,
                'google_token' => $sUser->token,
                'google_refresh_token' => $sUser->refreshToken,
            ]);
            if(!$user->email_verified_at){
                $user->email_verified_at = Carbon::now();
                $user->save();
            }
        }else{
            $user = User::create([
                'email' => $sUser->email,
                'google_id' => $sUser->id,
                'firstname' => $firstname,
                'lastname' => $lastname,
                'google_token' => $sUser->token,
                'google_refresh_token' => $sUser->refreshToken,
                'password' => Hash::make(tm_salt() . strval(time()) ), // HA! Good luck guessing that!
            ]);
            $user->email_verified_at = Carbon::now();
            $user->save();

        }
        Auth::login($user);
        return redirect()->route('home');
    }

    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function handleFacebookCallback()
    {
        $sUser = Socialite::driver('facebook')->user();
        $name = $sUser->name;
        $tmp = explode(' ', $name, 2);
        $firstname = $tmp[0];
        $lastname = @$tmp[1] ?? '';

        $user = User::where('email', $sUser->email)->first();
        if($user){
            $user->update([
                'facebook_id' => $sUser->id,
                'facebook_token' => $sUser->token,
                'facebook_refresh_token' => $sUser->refreshToken,
            ]);
            if(!$user->email_verified_at){
                $user->email_verified_at = Carbon::now();
                $user->save();
            }
        }else{
            $user = User::create([
                'email' => $sUser->email,
                'facebook_id' => $sUser->id,
                'firstname' => $firstname,
                'lastname' => $lastname,
                'facebook_token' => $sUser->token,
                'facebook_refresh_token' => $sUser->refreshToken,
                'password' => Hash::make(tm_salt() . strval(time()) ), // HA! Good luck guessing that!
            ]);
            $user->email_verified_at = Carbon::now();
            $user->save();
        }
        Auth::login($user);
        return redirect()->route('home');
    }

}

