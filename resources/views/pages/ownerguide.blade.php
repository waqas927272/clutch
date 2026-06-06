@extends('layouts.home')

@section('content')
    {{-- Section Top BAnner --}}
    <section class="section_top_banner inner_banner"
        style="background-image:url({{ asset('img/about_page_banner_bg.png') }})">
        <div class="wrapper">
            <div class="title">Owner Guide</div>
            <div class="breadcrumbs">
                <a href="{{ route('home') }}" class="crumb">Home</a>
                <a href="javascript:void(0)" class="crumb">Owner Guide</a>
            </div>
        </div>
    </section>

    {{-- Section 2 (How it works) --}}
    <section class="section_how_it_works">
        <div class="wrapper">
            <div class="left">
                <div class="pre_heading">How it works</div>
                <div class="title">How Clutch Works</div>
                <div class="text">Register, List your car and start earning. </div>
                <div class="row">
                    <div class="col icon">
                        <svg width="96" height="96" viewBox="0 0 96 96" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <circle cx="48" cy="48" r="47.5" fill="white" stroke="#5F5F5F"
                                stroke-dasharray="3 3" />
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M46.6417 70.7418H49.062L54.9254 64.8785H63.1068L64.8113 63.174V54.9244L70.7428 49.0611V46.6407L64.9135 40.7774V32.4596L63.2091 30.7892H54.9254L49.062 24.96H46.6417L40.9488 30.7892H32.5288L30.722 32.4937V40.7774L24.9609 46.6407V49.0611L30.722 54.9244V63.174L32.5288 64.8785H40.9488L46.6417 70.7418ZM41.4942 61.4696H34.1309V54.2085L33.7219 53.0154L28.5744 47.8339L33.6196 42.6864L34.1309 41.4932V34.1981H41.4942L42.7214 33.7209L47.7667 28.5734L53.0164 33.7209L54.2095 34.1981H61.4024V41.4932L61.9819 42.6864L67.1634 47.8339L61.8796 53.0154L61.4024 54.2085V61.4696H54.2095L52.9141 61.9809L47.7667 67.1284L42.7214 61.9468L41.4942 61.4696ZM43.4373 56.288H45.8577L58.7093 43.4363L56.289 41.016L44.6645 52.6745L39.9602 47.9702L37.5399 50.3905L43.4373 56.288Z"
                                fill="#336AEA" />
                        </svg>
                    </div>
                    <div class="col">
                        <div class="title">Access to Top & Vetted Drivers</div>
                        <div class="text">Clutch marketplace provides easy access to top and thoroughly vetted drivers at
                            the tap of the button.</div>
                    </div>
                </div>
                <a href="{{ route('driver.dashboard') }}" class="button blue_button">
                    Find a Car
                    <svg width="13" height="12" viewBox="0 0 13 12" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.775 1.25L4 2.025L7.975 6L4 9.975L4.775 10.75L9.5 6L4.775 1.25Z" fill="white" />
                    </svg>
                </a>

            </div>
            <div class="right">
                <div class="rows">
                    <div class="row">
                        <div class="col icon">
                            <svg width="96" height="96" viewBox="0 0 96 96" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="48" cy="48" r="47.5" fill="white" stroke="#5F5F5F"
                                    stroke-dasharray="3 3" />
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M46.6417 70.7418H49.062L54.9254 64.8785H63.1068L64.8113 63.174V54.9244L70.7428 49.0611V46.6407L64.9135 40.7774V32.4596L63.2091 30.7892H54.9254L49.062 24.96H46.6417L40.9488 30.7892H32.5288L30.722 32.4937V40.7774L24.9609 46.6407V49.0611L30.722 54.9244V63.174L32.5288 64.8785H40.9488L46.6417 70.7418ZM41.4942 61.4696H34.1309V54.2085L33.7219 53.0154L28.5744 47.8339L33.6196 42.6864L34.1309 41.4932V34.1981H41.4942L42.7214 33.7209L47.7667 28.5734L53.0164 33.7209L54.2095 34.1981H61.4024V41.4932L61.9819 42.6864L67.1634 47.8339L61.8796 53.0154L61.4024 54.2085V61.4696H54.2095L52.9141 61.9809L47.7667 67.1284L42.7214 61.9468L41.4942 61.4696ZM43.4373 56.288H45.8577L58.7093 43.4363L56.289 41.016L44.6645 52.6745L39.9602 47.9702L37.5399 50.3905L43.4373 56.288Z"
                                    fill="#336AEA" />
                            </svg>
                        </div>
                        <div class="col">
                            <div class="title">Insurance & Vehicle Protection</div>
                            <div class="text">Register and get access to flexible vehicle comprehensive Plans. Also every
                                vehicle added on Clutch is fitted with a Tracker and activity monitored 24/7.</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col icon">
                            <svg width="96" height="96" viewBox="0 0 96 96" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="48" cy="48" r="47.5" fill="white" stroke="#5F5F5F"
                                    stroke-dasharray="3 3" />
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M46.6417 70.7418H49.062L54.9254 64.8785H63.1068L64.8113 63.174V54.9244L70.7428 49.0611V46.6407L64.9135 40.7774V32.4596L63.2091 30.7892H54.9254L49.062 24.96H46.6417L40.9488 30.7892H32.5288L30.722 32.4937V40.7774L24.9609 46.6407V49.0611L30.722 54.9244V63.174L32.5288 64.8785H40.9488L46.6417 70.7418ZM41.4942 61.4696H34.1309V54.2085L33.7219 53.0154L28.5744 47.8339L33.6196 42.6864L34.1309 41.4932V34.1981H41.4942L42.7214 33.7209L47.7667 28.5734L53.0164 33.7209L54.2095 34.1981H61.4024V41.4932L61.9819 42.6864L67.1634 47.8339L61.8796 53.0154L61.4024 54.2085V61.4696H54.2095L52.9141 61.9809L47.7667 67.1284L42.7214 61.9468L41.4942 61.4696ZM43.4373 56.288H45.8577L58.7093 43.4363L56.289 41.016L44.6645 52.6745L39.9602 47.9702L37.5399 50.3905L43.4373 56.288Z"
                                    fill="#336AEA" />
                            </svg>
                        </div>
                        <div class="col">
                            <div class="title">Reliable Payments</div>
                            <div class="text">Clutch guarantees secure payments from drivers to car owners. Employing a
                                blend of operational strategies in driver management, car owners can be confident that
                                payments will be processed promptly.</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col icon">
                            <svg width="96" height="96" viewBox="0 0 96 96" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="48" cy="48" r="47.5" fill="white" stroke="#5F5F5F"
                                    stroke-dasharray="3 3" />
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M46.6417 70.7418H49.062L54.9254 64.8785H63.1068L64.8113 63.174V54.9244L70.7428 49.0611V46.6407L64.9135 40.7774V32.4596L63.2091 30.7892H54.9254L49.062 24.96H46.6417L40.9488 30.7892H32.5288L30.722 32.4937V40.7774L24.9609 46.6407V49.0611L30.722 54.9244V63.174L32.5288 64.8785H40.9488L46.6417 70.7418ZM41.4942 61.4696H34.1309V54.2085L33.7219 53.0154L28.5744 47.8339L33.6196 42.6864L34.1309 41.4932V34.1981H41.4942L42.7214 33.7209L47.7667 28.5734L53.0164 33.7209L54.2095 34.1981H61.4024V41.4932L61.9819 42.6864L67.1634 47.8339L61.8796 53.0154L61.4024 54.2085V61.4696H54.2095L52.9141 61.9809L47.7667 67.1284L42.7214 61.9468L41.4942 61.4696ZM43.4373 56.288H45.8577L58.7093 43.4363L56.289 41.016L44.6645 52.6745L39.9602 47.9702L37.5399 50.3905L43.4373 56.288Z"
                                    fill="#336AEA" />
                            </svg>
                        </div>
                        <div class="col">
                            <div class="title">Maintain Vehicle Quality</div>
                            <div class="text">Clutch offers quarterly maintenance support to uphold the quality of all
                                vehicles on the platform.</div>
                        </div>
                    </div>
                    <div class="button blue_button">
                        Find a Car
                        <svg width="13" height="12" viewBox="0 0 13 12" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M4.775 1.25L4 2.025L7.975 6L4 9.975L4.775 10.75L9.5 6L4.775 1.25Z" fill="white" />
                        </svg>
                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- Section 3 (Steps) --}}
    <section class="section_steps">
        <div class="wrapper">
            <div class="pre_heading">Steps for</div>
            <div class="title">Quick and Easy Car Rental</div>
            <div class="steps">

                <div class="step">
                    <div class="icon">
                        <div class="circle">
                            <svg width="39" height="50" viewBox="0 0 39 50" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M13.0333 0C9.48222 0 6.76667 2.67312 6.76667 6.16875C6.76667 9.66437 9.48222 12.3375 13.0333 12.3375C15.7489 12.3375 18.0467 10.6925 18.8822 8.225H23.4778V12.3375H27.6556V8.225H31.8333V4.1125H18.8822C18.0467 1.645 15.7489 0 13.0333 0ZM13.0333 4.1125C14.2867 4.1125 15.1222 4.935 15.1222 6.16875C15.1222 7.4025 14.2867 8.225 13.0333 8.225C11.78 8.225 10.9444 7.4025 10.9444 6.16875C10.9444 4.935 11.78 4.1125 13.0333 4.1125ZM7.81111 16.45C6.34889 16.45 5.30444 17.2725 4.88667 18.5062L0.5 30.8437V47.2937C0.5 48.5275 1.33556 49.35 2.58889 49.35H4.67778C5.93111 49.35 6.76667 48.5275 6.76667 47.2937V45.2375H31.8333V47.2937C31.8333 48.5275 32.6689 49.35 33.9222 49.35H36.0111C37.2645 49.35 38.1 48.5275 38.1 47.2937V30.8437L33.7133 18.5062C33.2956 17.2725 32.0422 16.45 30.7889 16.45H7.81111ZM7.81111 19.5344H30.7889L33.9222 28.7875H4.67778L7.81111 19.5344ZM7.81111 32.9C9.48222 32.9 10.9444 34.3394 10.9444 35.9844C10.9444 37.6294 9.48222 39.0687 7.81111 39.0687C6.14 39.0687 4.67778 37.6294 4.67778 35.9844C4.67778 34.3394 6.14 32.9 7.81111 32.9ZM30.7889 32.9C32.46 32.9 33.9222 34.3394 33.9222 35.9844C33.9222 37.6294 32.46 39.0687 30.7889 39.0687C29.1178 39.0687 27.6556 37.6294 27.6556 35.9844C27.6556 34.3394 29.1178 32.9 30.7889 32.9Z"
                                    fill="#FAFAFA" />
                            </svg>
                        </div>
                    </div>
                    <div class="title">Sign up to Clutch</div>
                    <div class="text">Register and complete the onboarding process. </div>
                </div>
                <div class="step">
                    <div class="icon">
                        <div class="circle">
                            <svg width="39" height="50" viewBox="0 0 39 50" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M13.0333 0C9.48222 0 6.76667 2.67312 6.76667 6.16875C6.76667 9.66437 9.48222 12.3375 13.0333 12.3375C15.7489 12.3375 18.0467 10.6925 18.8822 8.225H23.4778V12.3375H27.6556V8.225H31.8333V4.1125H18.8822C18.0467 1.645 15.7489 0 13.0333 0ZM13.0333 4.1125C14.2867 4.1125 15.1222 4.935 15.1222 6.16875C15.1222 7.4025 14.2867 8.225 13.0333 8.225C11.78 8.225 10.9444 7.4025 10.9444 6.16875C10.9444 4.935 11.78 4.1125 13.0333 4.1125ZM7.81111 16.45C6.34889 16.45 5.30444 17.2725 4.88667 18.5062L0.5 30.8437V47.2937C0.5 48.5275 1.33556 49.35 2.58889 49.35H4.67778C5.93111 49.35 6.76667 48.5275 6.76667 47.2937V45.2375H31.8333V47.2937C31.8333 48.5275 32.6689 49.35 33.9222 49.35H36.0111C37.2645 49.35 38.1 48.5275 38.1 47.2937V30.8437L33.7133 18.5062C33.2956 17.2725 32.0422 16.45 30.7889 16.45H7.81111ZM7.81111 19.5344H30.7889L33.9222 28.7875H4.67778L7.81111 19.5344ZM7.81111 32.9C9.48222 32.9 10.9444 34.3394 10.9444 35.9844C10.9444 37.6294 9.48222 39.0687 7.81111 39.0687C6.14 39.0687 4.67778 37.6294 4.67778 35.9844C4.67778 34.3394 6.14 32.9 7.81111 32.9ZM30.7889 32.9C32.46 32.9 33.9222 34.3394 33.9222 35.9844C33.9222 37.6294 32.46 39.0687 30.7889 39.0687C29.1178 39.0687 27.6556 37.6294 27.6556 35.9844C27.6556 34.3394 29.1178 32.9 30.7889 32.9Z"
                                    fill="#FAFAFA" />
                            </svg>
                        </div>
                    </div>
                    <div class="title">List your car in minutes</div>
                    <div class="text">Turn your idle car into a revenue generating asset. Add vehicle details, input
                        price,
                        location & definitely add a few great photos of your vehicle.</div>
                </div>
                <div class="step">
                    <div class="icon">
                        <div class="circle">
                            <svg width="39" height="50" viewBox="0 0 39 50" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M13.0333 0C9.48222 0 6.76667 2.67312 6.76667 6.16875C6.76667 9.66437 9.48222 12.3375 13.0333 12.3375C15.7489 12.3375 18.0467 10.6925 18.8822 8.225H23.4778V12.3375H27.6556V8.225H31.8333V4.1125H18.8822C18.0467 1.645 15.7489 0 13.0333 0ZM13.0333 4.1125C14.2867 4.1125 15.1222 4.935 15.1222 6.16875C15.1222 7.4025 14.2867 8.225 13.0333 8.225C11.78 8.225 10.9444 7.4025 10.9444 6.16875C10.9444 4.935 11.78 4.1125 13.0333 4.1125ZM7.81111 16.45C6.34889 16.45 5.30444 17.2725 4.88667 18.5062L0.5 30.8437V47.2937C0.5 48.5275 1.33556 49.35 2.58889 49.35H4.67778C5.93111 49.35 6.76667 48.5275 6.76667 47.2937V45.2375H31.8333V47.2937C31.8333 48.5275 32.6689 49.35 33.9222 49.35H36.0111C37.2645 49.35 38.1 48.5275 38.1 47.2937V30.8437L33.7133 18.5062C33.2956 17.2725 32.0422 16.45 30.7889 16.45H7.81111ZM7.81111 19.5344H30.7889L33.9222 28.7875H4.67778L7.81111 19.5344ZM7.81111 32.9C9.48222 32.9 10.9444 34.3394 10.9444 35.9844C10.9444 37.6294 9.48222 39.0687 7.81111 39.0687C6.14 39.0687 4.67778 37.6294 4.67778 35.9844C4.67778 34.3394 6.14 32.9 7.81111 32.9ZM30.7889 32.9C32.46 32.9 33.9222 34.3394 33.9222 35.9844C33.9222 37.6294 32.46 39.0687 30.7889 39.0687C29.1178 39.0687 27.6556 37.6294 27.6556 35.9844C27.6556 34.3394 29.1178 32.9 30.7889 32.9Z"
                                    fill="#FAFAFA" />
                            </svg>
                        </div>
                    </div>
                    <div class="title">Receive Rental requests</div>
                    <div class="text">Review these requests from drivers and approve. Arrange a Pickup location with the
                        driver. </div>
                </div>
                <div class="step">
                    <div class="icon">
                        <div class="circle">
                            <svg width="39" height="50" viewBox="0 0 39 50" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M13.0333 0C9.48222 0 6.76667 2.67312 6.76667 6.16875C6.76667 9.66437 9.48222 12.3375 13.0333 12.3375C15.7489 12.3375 18.0467 10.6925 18.8822 8.225H23.4778V12.3375H27.6556V8.225H31.8333V4.1125H18.8822C18.0467 1.645 15.7489 0 13.0333 0ZM13.0333 4.1125C14.2867 4.1125 15.1222 4.935 15.1222 6.16875C15.1222 7.4025 14.2867 8.225 13.0333 8.225C11.78 8.225 10.9444 7.4025 10.9444 6.16875C10.9444 4.935 11.78 4.1125 13.0333 4.1125ZM7.81111 16.45C6.34889 16.45 5.30444 17.2725 4.88667 18.5062L0.5 30.8437V47.2937C0.5 48.5275 1.33556 49.35 2.58889 49.35H4.67778C5.93111 49.35 6.76667 48.5275 6.76667 47.2937V45.2375H31.8333V47.2937C31.8333 48.5275 32.6689 49.35 33.9222 49.35H36.0111C37.2645 49.35 38.1 48.5275 38.1 47.2937V30.8437L33.7133 18.5062C33.2956 17.2725 32.0422 16.45 30.7889 16.45H7.81111ZM7.81111 19.5344H30.7889L33.9222 28.7875H4.67778L7.81111 19.5344ZM7.81111 32.9C9.48222 32.9 10.9444 34.3394 10.9444 35.9844C10.9444 37.6294 9.48222 39.0687 7.81111 39.0687C6.14 39.0687 4.67778 37.6294 4.67778 35.9844C4.67778 34.3394 6.14 32.9 7.81111 32.9ZM30.7889 32.9C32.46 32.9 33.9222 34.3394 33.9222 35.9844C33.9222 37.6294 32.46 39.0687 30.7889 39.0687C29.1178 39.0687 27.6556 37.6294 27.6556 35.9844C27.6556 34.3394 29.1178 32.9 30.7889 32.9Z"
                                    fill="#FAFAFA" />
                            </svg>
                        </div>
                    </div>
                    <div class="title">Handover and Start Earning</div>
                    <div class="text">Drivers take possession of cars and start making payments based on the Payment
                        cycle.
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 4 (We got you covered) --}}
    <section class="section_covered" style="background-image:url('{{ asset('img/ownerguide_covered.png') }}');">
        <div class="wrapper">
            <div class="content">
                <div class="pre_heading">We have got you covered</div>
                <div class="title">We Have Got You Covered</div>
                <div class="text">We ensure your vehicle's protection through secure monitoring with installed trackers
                    and
                    the availability of a flexible vehicle comprehensive insurance plan tailored to your needs.</div>
                <a href="{{ route('owner.listing.create') }}" class="button blue_button">List a car</a>
            </div>
        </div>
    </section>

    {{-- Section 5 (Our Testimonials) --}}
    <section class="section_testimonials">
        <div class="wrapper">
            <div class="pre_heading">Our testimonials</div>
            <div class="title">What Our Client Says</div>
            <div class="slider tm_slider testimonials_slider">
                <div class="slide t_slide">
                    <div class="slide_wrapper">
                        <div class="text">“Clutch is the most reliable way to access vehicles for ride-hailing now.
                            Previously it was a nightmare trying to look for car owners via various methods and channels.
                            Clutch makes it all easy, plus the benefits I enjoy on the platform is unparalleled.”</div>
                        <div class="author">
                            <div class="img">
                                <img src="{{ asset('img/John.jpeg') }}" alt="">
                            </div>
                            <div class="author_details">
                                <div class="name">John Williams</div>
                                <div class="role">Driver</div>
                            </div>
                            <div class="quotes">
                                <svg width="209.35429mm" height="143.38664mm" viewBox="0 0 209.35429 143.38664"
                                    version="1.1" id="svg5" xmlns="http://www.w3.org/2000/svg"
                                    xmlns:svg="http://www.w3.org/2000/svg">
                                    <defs id="defs2" />
                                    <g id="layer1" transform="translate(-0.29126406,-0.53014372)">
                                        <g id="g3534"
                                            transform="matrix(1.0740749,0,0,1.0740749,-5.1503234,-27.764615)">
                                            <path
                                                style="fill:#336aea;fill-opacity:1;stroke:none;stroke-width:0.264583px;stroke-linecap:butt;stroke-linejoin:miter;stroke-opacity:1"
                                                d="m 5.4070773,26.747293 82.9909867,-0.191475 0.467138,76.561522 c 0,29.87049 -9.55771,56.59155 -82.9932872,56.59155 L 5.7226412,144.87866 c 0,0 46.9941248,2.3936 41.6295418,-41.02312 l -42.1532304,0.48583 z"
                                                id="path982" />
                                            <path
                                                style="fill:#336aea;fill-opacity:1;stroke:none;stroke-width:0.264583px;stroke-linecap:butt;stroke-linejoin:miter;stroke-opacity:1"
                                                d="m 116.39181,26.667446 82.99098,-0.191475 0.46714,76.561539 c 0,29.8705 -9.55771,56.59156 -82.99329,56.59156 l -0.14927,-14.83023 c 0,0 46.99413,2.3936 41.62954,-41.02312 l -42.15323,0.48583 z"
                                                id="path982-5" />
                                        </g>
                                    </g>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="slide t_slide">
                    <div class="slide_wrapper">
                        <div class="text">“Clutch has truly revolutionized my experience as a car owner, allowing me to
                            maximize the earning potential of my spare vehicle. The quality of drivers at my disposal has
                            exceeded expectations, and the exemplary vehicle management by Clutch has been a game-changer.”
                        </div>
                        <div class="author">
                            <div class="img">
                                <img src="{{ asset('img/Franklin.jpeg') }}" alt="">
                            </div>
                            <div class="author_details">
                                <div class="name">Franklin Imeh</div>
                                <div class="role">Car Owner</div>
                            </div>
                            <div class="quotes">
                                <svg width="209.35429mm" height="143.38664mm" viewBox="0 0 209.35429 143.38664"
                                    version="1.1" id="svg5" xmlns="http://www.w3.org/2000/svg"
                                    xmlns:svg="http://www.w3.org/2000/svg">
                                    <defs id="defs2" />
                                    <g id="layer1" transform="translate(-0.29126406,-0.53014372)">
                                        <g id="g3534"
                                            transform="matrix(1.0740749,0,0,1.0740749,-5.1503234,-27.764615)">
                                            <path
                                                style="fill:#336aea;fill-opacity:1;stroke:none;stroke-width:0.264583px;stroke-linecap:butt;stroke-linejoin:miter;stroke-opacity:1"
                                                d="m 5.4070773,26.747293 82.9909867,-0.191475 0.467138,76.561522 c 0,29.87049 -9.55771,56.59155 -82.9932872,56.59155 L 5.7226412,144.87866 c 0,0 46.9941248,2.3936 41.6295418,-41.02312 l -42.1532304,0.48583 z"
                                                id="path982" />
                                            <path
                                                style="fill:#336aea;fill-opacity:1;stroke:none;stroke-width:0.264583px;stroke-linecap:butt;stroke-linejoin:miter;stroke-opacity:1"
                                                d="m 116.39181,26.667446 82.99098,-0.191475 0.46714,76.561539 c 0,29.8705 -9.55771,56.59156 -82.99329,56.59156 l -0.14927,-14.83023 c 0,0 46.99413,2.3936 41.62954,-41.02312 l -42.15323,0.48583 z"
                                                id="path982-5" />
                                        </g>
                                    </g>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="slide t_slide">
                    <div class="slide_wrapper">
                        <div class="text">“Clutch transformed how I find and connect with vehicles. In November, I
                            secured my dream car with the best weekly deal. Clutch not only provided comprehensive accident
                            cover insurance but also included health insurance, ensuring my safety on any ride-hailing
                            platform.”</div>
                        <div class="author">
                            <div class="img">
                                <img src="{{ asset('img/front_g.png') }}" alt="">
                            </div>
                            <div class="author_details">
                                <div class="name">Funsho Popoola</div>
                                <div class="role">Driver</div>
                            </div>
                            <div class="quotes">
                                <svg width="209.35429mm" height="143.38664mm" viewBox="0 0 209.35429 143.38664"
                                    version="1.1" id="svg5" xmlns="http://www.w3.org/2000/svg"
                                    xmlns:svg="http://www.w3.org/2000/svg">
                                    <defs id="defs2" />
                                    <g id="layer1" transform="translate(-0.29126406,-0.53014372)">
                                        <g id="g3534"
                                            transform="matrix(1.0740749,0,0,1.0740749,-5.1503234,-27.764615)">
                                            <path
                                                style="fill:#336aea;fill-opacity:1;stroke:none;stroke-width:0.264583px;stroke-linecap:butt;stroke-linejoin:miter;stroke-opacity:1"
                                                d="m 5.4070773,26.747293 82.9909867,-0.191475 0.467138,76.561522 c 0,29.87049 -9.55771,56.59155 -82.9932872,56.59155 L 5.7226412,144.87866 c 0,0 46.9941248,2.3936 41.6295418,-41.02312 l -42.1532304,0.48583 z"
                                                id="path982" />
                                            <path
                                                style="fill:#336aea;fill-opacity:1;stroke:none;stroke-width:0.264583px;stroke-linecap:butt;stroke-linejoin:miter;stroke-opacity:1"
                                                d="m 116.39181,26.667446 82.99098,-0.191475 0.46714,76.561539 c 0,29.8705 -9.55771,56.59156 -82.99329,56.59156 l -0.14927,-14.83023 c 0,0 46.99413,2.3936 41.62954,-41.02312 l -42.15323,0.48583 z"
                                                id="path982-5" />
                                        </g>
                                    </g>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- Section 7 (FAQs) --}}
    <section class="section_faqs">
        <div class="wrapper">
            <div class="pre_heading">FAQs</div>
            <div class="title">Frequently Asked Questions</div>
            <div class="text">Become an autopreneur by turning your car into a revenue generating asset. Drive for your
                needs. Earn on your terms. Horem ipsum dolor sit amet, consec tetur adipiscing elit. Nunc vulputate libero
                et velit interdum,</div>
            <ol class="accordion tm_accordion">

                @if (count($faqs) > 0)
                    @foreach ($faqs as $faq)
                        <li class="expanded">
                            <div class="question">{{ $faq->question ?? '' }}</div>
                            <div class="answer">{{ $faq->answer ?? '' }}</div>
                        </li>
                    @endforeach
                @endif
                {{-- <li class="expanded">
                    <div class="question">How do I terminate the rental agreement?</div>
                    <div class="answer">Rorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et
                        velit interdum, ac aliquet odio mattis. Nunc vulputate libero et velit interdum,.</div>
                </li>
                <li class="">
                    <div class="question">Can the driver pick-up my vehicle from your office instead of my place?</div>
                    <div class="answer">Rorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et
                        velit interdum, ac aliquet odio mattis. Nunc vulputate libero et velit interdum,.</div>
                </li>
                <li class="">
                    <div class="question">I have a tracker already installed; Do I need a new one from Clutch?</div>
                    <div class="answer">Rorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et
                        velit interdum, ac aliquet odio mattis. Nunc vulputate libero et velit interdum,.</div>
                </li>
                <li class="">
                    <div class="question">I have an active third-party insurance policy; Do I need additional insurance?
                    </div>
                    <div class="answer">Rorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et
                        velit interdum, ac aliquet odio mattis. Nunc vulputate libero et velit interdum,.</div>
                </li>
                <li class="">
                    <div class="question">What does the sign-up fee cover?</div>
                    <div class="answer">Rorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et
                        velit interdum, ac aliquet odio mattis. Nunc vulputate libero et velit interdum,.</div>
                </li>
                <li class="">
                    <div class="question">How much commission does Clutch charge?</div>
                    <div class="answer">Rorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et
                        velit interdum, ac aliquet odio mattis. Nunc vulputate libero et velit interdum,.</div>
                </li> --}}
            </ol>
        </div>
    </section>
    {{-- Section 8 (Contact Us) --}}
    <section class="section_contact">
        <div class="bg_elements">
            <div class="dots dots_1">
                <img src="{{ asset('img/blue dots 1.png') }}" alt="">
            </div>
            <div class="dots dots_2">
                <img src="{{ asset('img/blue dots 2.png') }}" alt="">
            </div>
        </div>
        <div class="wrapper">
            <div class="pre_heading">Contact Us</div>
            <div class="title">Reach out to us</div>
            <div class="text">Become an autopreneur by turning your car into a revenue generating asset. Driver for your
                needs. Earn on your terms.</div>
            <form class="form" action="{{ route('reach.out') }}" method="POST">
                <div class="input-group">
                    <div class="prepend">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <input type="text" class="name" name="name" placeholder="Your Name">
                </div>
                <div class="input-group">
                    <div class="prepend">
                        <i class="fa fa-phone"></i>
                    </div>
                    <input type="text" class="name" name="phone" placeholder="Phone Number">
                </div>
                <div class="input-group">
                    <div class="prepend">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                    <input type="text" class="name" name="message" placeholder="Message">
                </div>
                <div class="input-group">
                    <div class="prepend">
                        <i class="fa fa-envelope"></i>
                    </div>
                    <input type="text" class="name" name="email" placeholder="Your Email Address">
                </div>
                <button type="submit" class="button submit" style="cursor: pointer; border: 0px;">Submit Now</button>
            </form>
        </div>
    </section>

    {{-- Section Footer --}}
    <section class="section_footer">
        @include('partials.footer')
    </section>

    @if (session('status'))
        <script>
            window.addEventListener('loa d', function() {
                notifier.success('{{ session('status') }}')
            });
        </script>
    @endif
@endsection
