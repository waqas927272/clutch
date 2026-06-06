@extends('layouts.home')
<link href="{{ asset('pages/css/tailwind.css') }}" rel="stylesheet">

@section('content')
    <div class="container items-center w-full max-w-[1224px] mx-auto px-4 py-8">
        <div class="mb-8 mt-4 w-full justify-center sm:my-16">
            <h1 class="font-bold mb-4 text-4xl text-center">Cookie Policy for Clutch Car Rentals</h1>
            <p class="text-sm mb-3">Last Updated: 5/13/2024</p>

            <p class="mb-6">At Clutch Car Rentals, we understand the importance of your privacy and are committed to
                protecting
                it. This Cookie Policy explains what cookies are, how we use them, and your choices regarding their use on
                our
                website.</p>
        </div>
        <div class="">
            <h2 class="text-xl font-semibold mb-2">What are Cookies?</h2>
            <p class="mb-6">Cookies are small pieces of data stored on your device (computer or mobile device) when you
                visit a
                website. They are widely used to make websites work or to work more efficiently, as well as to provide
                information to the owners of the site.</p>
        </div>
        <div class="my-12 px-4">

            <h2 class="text-xl font-semibold mb-2">How We Use Cookies</h2>
            <p class="mb-6">Clutch Car Rentals uses cookies for various purposes, including:</p>
            <ul class="list-disc pl-6 mb-6">
                <li><strong>Essential Cookies:</strong> These cookies are necessary for the proper functioning of our
                    website.
                    They enable you to navigate our site and use its features. Without these cookies, some services may not
                    be
                    available to you.</li>
                <li><strong>Performance Cookies:</strong> These cookies collect information about how visitors use our
                    website,
                    such as which pages are visited most often, and if they receive error messages from certain pages. These
                    cookies do not collect information that identifies you. All information collected is aggregated and
                    anonymous. It is only used to improve how our website functions.</li>
                <li><strong>Functionality Cookies:</strong> These cookies allow our website to remember choices you make
                    (such
                    as your preferred language or the region you are in) and provide enhanced, more personalized features.
                    These
                    cookies can also be used to remember changes you have made to text size, fonts, and other customizable
                    parts
                    of web pages.</li>
                <li><strong>Advertising Cookies:</strong> These cookies are used to deliver advertisements that are relevant
                    to
                    you and your interests. They are also used to limit the number of times you see an advertisement, as
                    well as
                    to help measure the effectiveness of advertising campaigns. These cookies may track your browsing habits
                    and
                    share that information with third parties, such as advertisers.</li>
            </ul>
        </div>
        <div class="my-12 px-4">
            <h2 class="text-xl font-semibold mb-2">Your Choices Regarding Cookies</h2>
            <p class="mb-6">You have the option to accept or decline cookies. Most web browsers automatically accept
                cookies,
                but you can usually modify your browser setting to decline cookies if you prefer. However, please note that
                declining cookies may prevent you from taking full advantage of the features of our website.</p>
            <p class="mb-6">If you wish to manage cookies on our site, you can do so through your browser settings or by
                using
                the cookie consent tool provided on our website.</p>
        </div>
        <div class="my-12 px-4">
            <h2 class="text-xl font-semibold mb-2">Changes to this Cookie Policy</h2>
            <p class="mb-6">Clutch Car Rentals may update this Cookie Policy from time to time to reflect changes in our
                practices or for other operational, legal, or regulatory reasons. We encourage you to review this policy
                periodically for any updates.</p>
        </div>
        <div class="my-12 px-4">
            <h2 class="text-xl font-semibold mb-2">Contact Us</h2>
            <p class="mb-6">If you have any questions about our Cookie Policy, please contact us at support@clutch.africa.</p>
        </div>
        <div class="my-12 px-4">
            <p class="mb-8">By continuing to use our website, you consent to the use of cookies as described in this
                Cookie
                Policy.</p>

        </div>

    </div>

    {{-- Section Footer --}}
    <section class="section_footer">
        @include('partials.footer')
    </section>

    @if (session('status'))
        <script>
            window.addEventListener('load', function() {
                notifier.success('{{ session('status') }}')
            });
        </script>
    @endif
@endsection
