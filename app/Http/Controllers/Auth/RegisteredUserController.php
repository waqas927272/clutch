<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\UserMeta;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Controllers\SEOs\SEO;
use App\Models\Country;
use App\Models\State;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;
use App\Providers\RouteServiceProvider;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        // $url = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'];
        $countries = Country::all();

        $data = [
            'title' => 'Sign Up - Clutch',
            'description' => 'Join Clutch today and start your journey to seamless car rental experiences. Sign up now to access a wide range of vehicles for rent from locals.',
            'keywords' => 'Clutch, car rental, peer-to-peer, sign up, register, join, rent a car, vehicle rental',
            // 'image' => $url . '/fav/favicon.ico',
            compact('countries'),
            // Other view data as needed
        ];

        array_merge($data, compact('countries'));

        // Render the view with SEO meta data and additional parameters
        $countries = Country::all();
        //return view('pages.register', compact('countries'));
        return Seo::view('pages.register', array_merge($data, compact('countries')));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
            'role' => ['required', 'string'],
            'phone' => ['required'],
            'password' => ['required', Rules\Password::defaults()],
            'referral' => ['sometimes', 'nullable', 'exists:user_metas,value']
        ]);

        try {

            DB::beginTransaction();

            $user = User::create([
                'country_id' => $request->country_id,
                'state_id' => $request->state_id,
                'firstname' => $request->firstname,
                'lastname' => $request->lastname,
                'email' => $request->email,
                'role' => $request->role,
                'phone' => '+234' . $request->phone,
                'suspend_status' => 'no',
                'password' => Hash::make($request->password),
            ]);

            UserMeta::create([
                'user_id' => $user->id,
                'key' => config('meta.referral.key'),
                'value' => get_random_number(8)
            ]);

            // Check if any referral is added
            if ($request->referral) {
                $referral = UserMeta::where('key', config('meta.referral.key'))
                    ->where('value', $request->referral)->first();
                UserMeta::create([
                    'user_id' => $user->id,
                    'key' => config('meta.referral.user'),
                    'value' => $referral->user_id
                ]);
            }

            DB::commit();

            event(new Registered($user));
            Auth::login($user);

            $redirectTo = RouteServiceProvider::HOME;

            if ($user->role === 'driver') {
                $redirectTo = route('driver.dashboard');
            } elseif ($user->role === 'owner') {
                $redirectTo = route('owner.dashboard');
            }

            return redirect($redirectTo);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('emsg', 'Registration failed. Please try again.');
        }
    }


    public function getStates(Request $request)
    {
        $states = State::where('country_id', $request->country_id)->get();
        return response()->json([
            'states' => $states
        ]);
    }
}
