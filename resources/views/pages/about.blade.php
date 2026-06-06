@extends('layouts.home')

@section('content')
    <link href="{{ asset('pages/css/tailwind.css') }}" rel="stylesheet">
    <link href="{{ asset('pages/css/about.css') }}" rel="stylesheet">


    <div class="mx-auto flex max-w-[1224px] flex-col items-center px-4">
        <div class="mb-8 mt-4 flex w-full flex-wrap-reverse justify-center sm:my-16 xl:justify-between">
            <div class="w-full max-w-[585px] HAgsHiu">

                <div class="flex flex-col justify-center gap-4 lg:gap-6">
                    <h1 class=" css-zpxwxu">About Clutch</h1>
                    <p class=" css-1vh56pr">Clutch is a peer-to-peer car-sharing platform where car owners rent out their vehicles 
                        for short-term use. This convenient and cost-effective alternative to traditional rentals lets owners earn 
                        extra income and offers renters a variety of vehicles, from everyday cars to luxury models.
                    </p>
                    <p class=" css-1vh56pr">Clutch provides comprehensive insurance, telematics for real-time monitoring, and customer support 
                        to ensure a smooth and secure experience.</p>
                </div>

            </div>
            <div class="relative h-[250px] sm:h-[340px] lg:h-[402px] ghshYYgl">
                <img src="{{ asset('pages/img/about/clutch_about_hero.jpg') }}" alt="Turn your car into extra money"
                    class="h-full w-full rounded-xl object-cover object-center lg:rounded-l-none">
            </div>
        </div>
    </div>

    {{-- Business Logo --}}
    <div class="business-logos flex h-[126px] w-full flex-col items-center justify-evenly overflow-x-hidden border-b border-gray-10 bg-gray-0 px-4 py-6"
        style="zoom: 1.2;">
        <div class="mb-4 flex h-[18px] flex-row sm:h-6 md:h-full">

            <img src="{{ asset('pages/img/logos/7.png') }}" alt="Axios-logo"
                class="h-full w-auto object-scale-down px-1 sm:px-2 md:px-3 lg:px-6" loading="lazy" style="max-height:30px">
            <img src="{{ asset('pages/img/logos/1.png') }}" alt="Forbes-logo"
                class="h-full w-auto object-scale-down px-1 sm:px-2 md:px-3 lg:px-6" loading="lazy"
                style="max-height:30px"><img src="{{ asset('pages/img/logos/2.png') }}" alt="MyCover-logo"
                class="h-full w-auto object-scale-down px-1 sm:px-2 md:px-3 lg:px-6" loading="lazy"
                style="max-height:30px"><img src="{{ asset('pages/img/logos/3.png') }}" alt="Techpoint-logo"
                class="h-full w-auto object-scale-down px-1 sm:px-2 md:px-3 lg:px-6" loading="lazy"
                style="max-height:30px"><img src="{{ asset('pages/img/logos/4.png') }}" alt="Bloomberg-logo"
                class="h-full w-auto object-scale-down px-1 sm:px-2 md:px-3 lg:px-6" loading="lazy" style="max-height:30px">
        </div>
        <div class="flex h-[14px] flex-row sm:h-6 md:h-full">
            <img src="{{ asset('pages/img/logos/5.png') }}" alt="Usnews-logo"
                class="h-full w-auto object-scale-down px-1 sm:px-2 md:px-3 lg:px-6" loading="lazy" style="max-height:30px">
            <img src="{{ asset('pages/img/logos/6.png') }}" alt="Vanguard-logo"
                class="h-full w-auto object-scale-down px-1 sm:px-2 md:px-3 lg:px-6" loading="lazy"
                style="max-height:30px"><img src="{{ asset('pages/img/logos/8.png') }}" alt="TalkOfNaija-logo"
                class="h-full w-auto object-scale-down px-1 sm:px-2 md:px-3 lg:px-6" loading="lazy"
                style="max-height:30px"><img src="{{ asset('pages/img/logos/9.png') }}" alt="Businessinsider-logo"
                class="h-full w-auto object-scale-down px-1 sm:px-2 md:px-3 lg:px-6" loading="lazy" style="max-height:30px">

        </div>
    </div>
    {{-- Content section 1 --}}
    <div class="mx-auto w-full max-w-7xl px-6 md:px-8 py-4 md:py-16">
        <div class="flex w-full items-center justify-center gap-4 md:gap-24 md:flex-row flex-col">
            <div class="grow basis-[214px] self-stretch md:basis-1/2 md:self-center md:px-4"><img
                    src="{{ asset('pages/img/about/clutch_photoraphy.jpg') }}" class="object-cover"></div>
            <div class="grow md:basis-1/2">
                <div class="flex flex-col gap-2">
                    <p class=" css-153weae">At Clutch, we aspire to be Africa's leading car-sharing platform,
                        revolutionizing mobility by connecting car owners with renters across the continent. Our vision is
                        to empower individuals with affordable, convenient, and sustainable transportation options,
                        while enabling car owners to maximize the value of their vehicles. We are committed to fostering a
                        community of trust and innovation, driving economic growth, and making a positive impact on the
                        environment through shared mobility solutions.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Content section 2 --}}
    <div class="flex w-full justify-center bg-gray-0">
        <div class="mx-auto w-full max-w-7xl px-6 md:px-8 py-4 md:py-16">
            <div class="flex w-full items-center justify-center gap-4 md:gap-24 md:flex-row-reverse flex-col">
                <div class="grow basis-[214px] self-stretch md:basis-1/2 md:self-center md:px-4"><img
                        src="{{ asset('pages/img/about/clutch_photoraphy-2.jpg') }}" class="object-cover"
                        sizes="(min-width: 1024px) 50vw, 100vw"></div>
                <div class="grow md:basis-1/2">
                    <div class="flex flex-col gap-2">
                        <p class=" css-153weae">Clutch aims to establish an expansive presence across Africa,
                            offering car-sharing options in more places than any other platform—ensuring accessibility in
                            urban centers,
                            suburban neighborhoods, and the serene countryside.</p>
                        <p class=" css-153weae">Whether you need a vehicle for a weekend getaway, a business trip, or daily
                            commutes,
                            Clutch connects you with friendly local hosts who have the perfect car for every occasion.</p>
                        <p class=" css-153weae">With a diverse range of vehicles available, from luxury cars to
                            budget-friendly options,
                            Clutch makes it easy to find the right ride for your needs. Our commitment to convenience and
                            quality ensures a
                            seamless rental experience every time.</p>
                        <p class=" css-153weae">Join the car-sharing revolution with Clutch and experience a new way to
                            travel.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- How to list a car  --}}
    <div class="flex w-full justify-center">
        <div class="mx-auto w-full max-w-7xl px-6 md:px-8 flex py-10 lg:flex-row lg:gap-12 lg:py-20">
            <div class="mt-8 hidden h-full pl-4 py-2 lg:flex lg:py-8 lg:pl-8 xl:pl-16 lg:w-2/5"><img
                    src="{{ asset('pages/img/about/car_rent.jpg') }}" class="h-full object-cover" style="object-position: top;">
            </div>
            <div class="flex flex-col gap-8 lg:w-3/5">
                <div class="flex flex-col gap-5">
                    <h2 class=" css-1gixg1s">How to List Your Car on Clutch</h2>
                    <p class="!text-[18px] md:!text-[24px] css-1vh56pr">Clutch makes it easy for car owners to earn extra income by renting out their vehicles. 
                     Here’s how to get started:</p>
                </div>
                <div class="flex max-h-[400px] self-stretch justify-center py-4 lg:hidden">
                    <img src="{{ asset('pages/img/about/car_rent.jpg') }}"
                        class="object-cover object-top" sizes="(min-width: 1024px) 50vw, 100vw">
                </div>
                <div class="shrink grow self-end lg:mt-8">
                    <ol class="flex flex-col gap-8">
                        <li class="flex items-start justify-start gap-4">
                            <div>
                                <div
                                    class="flex h-[31px] w-[31px] items-center justify-center rounded-full border border-solid border-black lg:h-[36px] lg:w-[36px]">
                                    1</div>
                            </div>
                            <div class="flex flex-col gap-1 lg:gap-2">
                                <p class="!text-[18px] md:!text-[24px] css-z1ifgt">List Your Car</p>
                                <p class="!text-[18px] md:!text-[24px] css-153weae">Sign up on the Clutch app or website, 
                                    provide details about your car, and upload some photos.</p>
                            </div>
                        </li>
                        <li class="flex items-start justify-start gap-4">
                            <div>
                                <div
                                    class="flex h-[31px] w-[31px] items-center justify-center rounded-full border border-solid border-black lg:h-[36px] lg:w-[36px]">
                                    2</div>
                            </div>
                            <div class="flex flex-col gap-1 lg:gap-2">
                                <p class="!text-[18px] md:!text-[24px] css-z1ifgt">Set Your Preferences</p>
                                <p class="!text-[18px] md:!text-[24px] css-153weae">Choose your availability, set your price, 
                                    and select any additional options or requirements for renters.</p>
                            </div>
                        </li>
                        <li class="flex items-start justify-start gap-4">
                            <div>
                                <div
                                    class="flex h-[31px] w-[31px] items-center justify-center rounded-full border border-solid border-black lg:h-[36px] lg:w-[36px]">
                                    3</div>
                            </div>
                            <div class="flex flex-col gap-1 lg:gap-2">
                                <p class="!text-[18px] md:!text-[24px] css-z1ifgt">Welcome Your Renters</p>
                                <p class="!text-[18px] md:!text-[24px] css-153weae">Once your listing is live, receive booking requests, 
                                    coordinate with renters for pickup, and start earning money with each rental. It’s that easy!</p>
                            </div>
                        </li>
                    </ol>
                </div>
            </div>

        </div>
    </div>

    {{-- How to rent a car --}}
    <div class="flex w-full justify-center bg-gray-0">
        <div class="mx-auto w-full max-w-7xl px-6 md:px-8 flex py-10 lg:flex-row lg:gap-12 lg:py-20">
            <div class="flex flex-col gap-8 lg:w-3/5">
                <div class="flex flex-col gap-5">
                    <h2 class=" css-1gixg1s">How to Rent a Car on Clutch</h2>
                    <p class="!text-[18px] md:!text-[24px] css-1vh56pr">Clutch connects car owners with individuals 
                        seeking a short-term vehicle rental. Here's how it works:</p>
                </div>
                <div class="flex max-h-[400px] self-stretch justify-center py-4 lg:hidden">
                    <img src="{{ asset('pages/img/about/car_driving.jpeg') }}"
                        class="object-cover">
                </div>
                <div class="shrink grow self-end lg:mt-8">
                    <ol class="flex flex-col gap-8">
                        <li class="flex items-start justify-start gap-4">
                            <div>
                                <div
                                    class="flex h-[31px] w-[31px] items-center justify-center rounded-full border border-solid border-black lg:h-[36px] lg:w-[36px]">
                                    1</div>
                            </div>
                            <div class="flex flex-col gap-1 lg:gap-2">
                                <p class="!text-[18px] md:!text-[24px] css-z1ifgt">Search for your preferred car</p>
                                <p class="!text-[18px] md:!text-[24px] css-153weae">Register, enter location, date 
                                    and browse thousands of cars shared by local car owners.</p>
                            </div>
                        </li>
                        <li class="flex items-start justify-start gap-4">
                            <div>
                                <div
                                    class="flex h-[31px] w-[31px] items-center justify-center rounded-full border border-solid border-black lg:h-[36px] lg:w-[36px]">
                                    2</div>
                            </div>
                            <div class="flex flex-col gap-1 lg:gap-2">
                                <p class="!text-[18px] md:!text-[24px] css-z1ifgt">Book your Car</p>
                                <p class="!text-[18px] md:!text-[24px] css-153weae">Choose between chauffeur driven or self driven,
                                     Make Payment and say hi to your car.</p>
                            </div>
                        </li>
                        <li class="flex items-start justify-start gap-4">
                            <div>
                                <div
                                    class="flex h-[31px] w-[31px] items-center justify-center rounded-full border border-solid border-black lg:h-[36px] lg:w-[36px]">
                                    3</div>
                            </div>
                            <div class="flex flex-col gap-1 lg:gap-2">
                                <p class="!text-[18px] md:!text-[24px] css-z1ifgt">Pick up and drive</p>
                                <p class="!text-[18px] md:!text-[24px] css-153weae">Schedule a pickup time with your host, 
                                    grab the keys, and start your journey. That's it!</p>
                            </div>
                        </li>
                    </ol>
                </div>
            </div>
            <div class="mt-8 hidden h-full pl-4 py-2 lg:flex lg:py-8 lg:pl-8 xl:pl-16 lg:w-2/5"><img
                    src="{{ asset('pages/img/about/car_driving.jpeg') }}" class="h-full object-cover object-center">
            </div>
        </div>
    </div>

    {{-- Contact --}}
    <div class="mx-auto w-full max-w-7xl px-6 md:px-8 py-4 md:py-16">
        <div class="flex flex-col items-center justify-center gap-8 rounded-[16px] bg-blue-0 px-4 py-10 md:mx-16 lg:p-16">
            <div class="flex flex-col items-center justify-center gap-5 text-center">
                <h3 class=" css-vyzewm">Still have questions?</h3>
                <p class=" css-19x5cj1">Our dedicated team is here to assist you with any inquiries regarding listing your car or renting a car on Clutch. 
                    Reach out to our support team by calling the number below.</p>
            </div><a title="Call Clutch" href="tel:+2349135033563"
                class="flex flex-row items-center justify-center gap-2"><svg viewBox="0 0 32 32"
                    data-testid="PhoneFillIcon" fill="currentColor"
                    style="user-select:none;width:1em;height:1em;display:inline-block;flex-shrink:0;transition:all cubic-bezier(0.4, 0, 0.2, 1) 300ms"
                    color="inherit" font-size="1.5rem" focusable="false" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M18.9382 28.1297C21.4982 29.5597 23.2082 29.9997 24.4282 29.9997C25.0478 29.9967 25.6591 29.8567 26.2182 29.5897C27.2445 29.0834 28.0998 28.2872 28.6782 27.2997C29.0646 26.7378 29.3993 26.142 29.6782 25.5197L29.7582 25.3397C30.2582 24.2297 29.8882 23.6697 28.8882 22.6697C27.4214 21.3949 25.8024 20.3066 24.0682 19.4297C22.3682 18.5797 21.8082 18.3797 20.1882 19.5797L19.8982 19.7997C19.2582 20.3297 19.0682 20.3997 18.7382 20.3297C17.1295 19.723 15.6797 18.7587 14.4982 17.5097C13.2373 16.3104 12.2542 14.8495 11.6182 13.2297C11.5482 12.8997 11.6482 12.7297 12.1282 12.0997L12.3682 11.7797C13.5282 10.2297 13.3082 9.6197 12.5282 7.9297C11.6587 6.18025 10.5626 4.55292 9.26817 3.0897C8.25817 2.0997 7.69817 1.7197 6.58817 2.2197L6.40817 2.2997C5.78765 2.56256 5.19194 2.8805 4.62817 3.2497C3.63873 3.82116 2.84161 4.67398 2.33817 5.6997C1.89817 6.6397 1.49817 8.8397 3.80817 12.9997C5.47566 16.2267 7.66901 19.1534 10.2982 21.6597C12.8331 24.2424 15.7465 26.4241 18.9382 28.1297Z">
                    </path>
                </svg>
                <p class=" css-dk8qii">(234) 913-503-3563</p>
            </a>
        </div>
    </div>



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
