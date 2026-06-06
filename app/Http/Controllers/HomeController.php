<?php

namespace App\Http\Controllers;

use App\Http\Controllers\SEOs\SEO;
use App\Http\Middleware\User;
use App\Mail\HomeMail;
use App\Mail\SubMail;
use App\Models\Faq;
use App\Models\TermPolicy;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    public function Dashboard()
    {
        if (Auth::user()->role == 'admin') {
            return redirect()->route('admin.drivers.index');
        } elseif (Auth::user()->role == 'driver') {
            return redirect()->route('driver.dashboard');
        } elseif (Auth::user()->role == 'owner') {
            return redirect()->route('owner.dashboard');
        } else {
            return redirect()->route('home');
        }
    }

    public function homepage()
    {
        $data = [
            'title' => ' Car rental Marketplace | Clutch',
            'description' => 'A Peer to Peer car sharing marketplace car owners (Hosts) to users. It’s a collaborative way to monetize idle cars, offering affordable rentals to personal users to move around.',
            'keywords' => 'clutch, peer-to-peer car rental, car sharing platform, rent from locals, flexible car rental, affordable car rentals, unique vehicle selection, convenient car booking, rental reviews, insurance options, rental discounts, exotic car rentals, safety measures',
            'page_title' => 'homepage', // Additional parameter: page title
            'body_classes' => ['homepage_nav'], // Additional parameter: body classes
            // Other view data as needed
        ];

        // Render the view with SEO meta data and additional parameters
        return SEO::view('pages.homepage', $data);

        // return view('pages.homepage', ['page_title' => 'homepage', 'body_classes' => ['homepage_nav']]);
    }

    public function reachOut(Request $request)
    {
        $admins = DB::table('users')->where('role', 'admin')->get();

        $data = [
            'name' => $request->name,
            'phone' => $request->phone,
            'message' => $request->message,
            'email' => $request->email,
        ];

        try {
            foreach ($admins as $admin) {
                Mail::to($admin->email)->send(new HomeMail($data));
            }
            return back()->with('msg', 'Message sent successfully');
        } catch (\Exception $e) {
            return back()->with('emsg', 'Failed to send email');
        }
    }

    public function submail(Request $request)
    {
        $admins = DB::table('users')->where('role', 'admin')->get();

        $data = [
            'email' => $request->email,
        ];

        try {
            foreach ($admins as $admin) {
                Mail::to($admin->email)->send(new SubMail($data));
            }
            return back()->with('msg', 'Message sent successfully');
        } catch (\Exception $e) {
            return back()->with('emsg', 'Failed to send email');
        }
    }



    public function about()
    {
        $data = [
            'title' => 'About Clutch - Africa\'s Car-Sharing Platform | Clutch',
            'description' => 'Learn about Clutch, Africa\'s leading car-sharing platform. Discover our vision, mission, and testimonials. Join us to democratize vehicle access and earn on your terms.',
            'keywords' => 'Clutch, Clutch.Africa, car sharing, peer-to-peer car sharing, Africa, mobility, earn money with your car',
            // Other view data as needed
        ];

        // Render the view with SEO meta data and additional parameters
        return SEO::view('pages.about', $data);

        //return view('pages.about', ['page_title' => 'about']);
    }
    public function contact()
    {

        $faqs = Faq::where('type', 'contact')->get();

        $data = [
            'title' => 'Contact Us - Get in Touch | Clutch',
            'description' => 'Love to hear from you? Get in touch with Clutch, the largest car-sharing marketplace in Africa. Access 24/7 customer support, manage vehicles securely, and enjoy exclusive benefits like accident protection and maintenance support.',
            'keywords' => 'Clutch, Clutch.Africa, car sharing, peer-to-peer car sharing, Africa, contact us, customer support, accident protection, maintenance support',
            'faqs' => $faqs
        ];

        // Render the view with SEO meta data and additional parameters
        return SEO::view('pages.contact', $data);

        //return view('pages.contact', ['page_title' => 'contact', ]);
    }
    public function driverguide()
    {
        $faqs = Faq::where('type', 'driver')->get();

        $data = [
            'title' => 'How Clutch Works for Drivers | Clutch',
            'description' => 'Learn how Clutch works for drivers: register, match with preferred cars, access benefits like health insurance and maintenance support, and join a community of drivers earning on their terms.',
            'keywords' => 'Clutch, Clutch.Africa, car sharing, peer-to-peer car sharing, Africa, driver guide, how it works, health insurance, maintenance support',
            'faqs' => $faqs
        ];

        // Render the view with SEO meta data and additional parameters
        return SEO::view('pages.driverguide', $data);

        //return view('pages.driverguide', ['page_title' => 'driverguide', 'faqs' => $faqs]);
    }
    public function ownerguide()
    {
        $faqs = Faq::where('type', 'owner')->get();

        $data = [
            'title' => 'Owner Guide - How Clutch Works for Car Owners | Clutch',
            'description' => 'Learn how Clutch works for car owners: register, list your car, access top and vetted drivers, insurance & vehicle protection, reliable payments, and maintain vehicle quality with quarterly maintenance support.',
            'keywords' => 'Clutch, Clutch.Africa, car sharing, peer-to-peer car sharing, Africa, owner guide, how it works, insurance, vehicle protection, reliable payments, maintenance support',
            'faqs' => $faqs
        ];

        // Render the view with SEO meta data and additional parameters
        return SEO::view('pages.ownerguide', $data);

        //return view('pages.ownerguide', ['page_title' => 'ownerguide', 'faqs' => $faqs]);
    }

    public function getTerms()
    {
        $terms = TermPolicy::where('type', 'terms')->get();

        $data = [
            'title' => 'Terms and Conditions | Clutch',
            'description' => 'Read Clutch\'s terms and conditions governing the use of our car-sharing platform. By using our services, you agree to these terms.',
            'keywords' => 'Clutch, Clutch.Africa, terms and conditions, car sharing, peer-to-peer car sharing, Africa',
            'terms' => $terms, // Fix: Pass $terms directly, not as part of compact()
        ];

        // Render the view with SEO meta data and additional parameters
        return SEO::view('pages.terms', $data);
    }

    public function getPrivacy()
    {
        $privacy = TermPolicy::where('type', 'policy')->get();

        $data = [
            'title' => 'Privacy Policy | Clutch',
            'description' => 'Clutch\'s privacy policy outlines how we collect, use, and protect your personal information when you use our car-sharing platform. Your privacy is important to us.',
            'keywords' => 'Clutch, Clutch.Africa, privacy policy, car sharing, peer-to-peer car sharing, Africa',
            'privacy' => $privacy, // Fix: Pass $privacy directly, not as part of compact()
        ];

        // Render the view with SEO meta data and additional parameters
        return SEO::view('pages.privacy', $data);
    }

    public function cookiePolicy()
    {
        $data = [
            'title' => 'Privacy Policy | Clutch',
            'description' => 'Clutch\'s privacy policy outlines how we collect, use, and protect your personal information when you use our car-sharing platform. Your privacy is important to us.',
            'keywords' => 'Clutch, Clutch.Africa, privacy policy, car sharing, peer-to-peer car sharing, Africa',
        ];

        // Render the view with SEO meta data and additional parameters
        return SEO::view('pages.cookie', $data);
    }

    
    /**
     * search
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function search()
    {
        $data = [
            'title' => 'Search & Drive Cars | Clutch',
            'description' => 'Search for cars on Clutch\'s car-sharing platform. Access top-quality vehicles for business or personal use and earn income by listing your car.',
            'keywords' => 'Clutch, Clutch.Africa, car sharing, peer-to-peer car sharing, Africa, search cars, find cars, rent cars',
        ];

        // Render the view with SEO meta data and additional parameters
        return SEO::view('pages.search', $data);

        // return view('pages.homepage', ['page_title' => 'homepage', 'body_classes' => ['homepage_nav']]);
    }
        
    /**
     * listYourCar
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function listYourCar()
    {
        $data = [
            'title' => 'How to start a car sharing business | Clutch car sharing marketplace',
            'description' => 'How to start a car sharing business',
            'keywords' => 'Clutch, Clutch.Africa, car sharing, peer-to-peer car sharing, Africa, search cars, find cars, rent cars',
        ];

        // Render the view with SEO meta data and additional parameters
        return SEO::view('pages.list-your-car', $data);

        // return view('pages.homepage', ['page_title' => 'homepage', 'body_classes' => ['homepage_nav']]);
    }
    
    /**
     * carRental
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function carRental()
    {
        $data = [
            'title' => 'How to start a car sharing business | Clutch car sharing marketplace',
            'description' => 'How to start a car sharing business',
            'keywords' => 'Clutch, Clutch.Africa, car sharing, peer-to-peer car sharing, Africa, search cars, find cars, rent cars',
        ];

        return SEO::view('pages.car-rental', $data);

    }

    /**
     * newHome
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function newHome()
    {
        $data = [
            'title' => 'Clutch car sharing marketplace | Home',
            'description' => 'How to start a car sharing business',
            'keywords' => 'Clutch, Clutch.Africa, car sharing, peer-to-peer car sharing, Africa, search cars, find cars, rent cars',
        ];

        return SEO::view('pages.home', $data);

    }
}

