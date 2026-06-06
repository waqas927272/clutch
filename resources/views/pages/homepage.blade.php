@extends('layouts.home')

@section('content')
    {{-- Section Top BAnner --}}
    <!-- background-image:url({{ asset('img/home_top_bg.png') }}) -->
    <section class="section_top_banner homepage-hero-banner" style="">
        <div class="wrapper">
            <nav class="nav">
                {{ static_main_nav() }}
            </nav>
            <div class="content">
                <div class="left">
                    <div class="pre_heading">
                        <div class="icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12.1038 -0.000430297C12.4968 -0.000430297 12.8838 0.0250697 13.2438 0.0850697C13.5983 0.131529 13.9482 0.208821 14.2893 0.31607C14.6313 0.41957 14.9658 0.54857 15.3003 0.71057C15.6258 0.86507 15.9603 1.05407 16.2948 1.25957C16.8603 1.61957 17.4168 1.91057 17.9838 2.14307C19.1 2.58982 20.2803 2.85566 21.4803 2.93057C22.0893 2.97407 22.7148 2.99957 23.3658 2.99957V8.99957C23.3658 10.1396 23.2203 11.2196 22.9293 12.2486C22.6497 13.2629 22.2526 14.241 21.7458 15.1631C21.2411 16.0838 20.6441 16.9508 19.9638 17.7506C19.2731 18.5685 18.5252 19.3365 17.7258 20.0486C16.9158 20.7628 16.0627 21.4265 15.1713 22.0361C14.2803 22.6541 13.3803 23.2286 12.4803 23.7506L12.1203 23.9651L11.7603 23.7506C10.8351 23.2149 9.93138 22.643 9.05128 22.0361C8.15487 21.4334 7.30132 20.7693 6.49678 20.0486C5.69786 19.3364 4.95048 18.5685 4.26028 17.7506C3.58182 16.9474 2.98206 16.0809 2.46928 15.1631C1.97118 14.2369 1.57438 13.2598 1.28578 12.2486C0.992933 11.1907 0.848551 10.0972 0.856778 8.99957V2.99957C1.50928 2.99957 2.13478 2.97407 2.74378 2.93057C3.34327 2.88893 3.93888 2.8032 4.52578 2.67407C5.10028 2.54507 5.67478 2.37407 6.24028 2.14307C6.82708 1.90624 7.38969 1.61339 7.92028 1.26857C8.58028 0.83957 9.24928 0.52307 9.90928 0.31457C10.6201 0.0966671 11.3604 -0.00959756 12.1038 -0.000430297ZM21.8568 4.47407C20.7213 4.41898 19.5964 4.22914 18.5058 3.90857C17.4209 3.58495 16.3875 3.10868 15.4368 2.49407C14.9436 2.17036 14.408 1.91646 13.8453 1.73957C13.2831 1.56967 12.6985 1.48572 12.1113 1.49057C11.5197 1.48674 10.9308 1.57066 10.3638 1.73957C9.80018 1.91071 9.26529 2.16501 8.77678 2.49407C7.82436 3.11203 6.78834 3.59039 5.70028 3.91457C4.63678 4.22357 3.52378 4.41257 2.35678 4.48157V9.00707C2.35678 10.0016 2.48578 10.9526 2.74378 11.8691C3.00662 12.7776 3.3688 13.6544 3.82378 14.4836C4.2842 15.3214 4.82688 16.1113 5.44378 16.8416C6.06928 17.5781 6.73678 18.2636 7.45678 18.9146C8.17678 19.5671 8.93128 20.1671 9.72028 20.7236C10.5168 21.2816 11.3148 21.7871 12.1113 22.2491C12.9269 21.7743 13.7221 21.2653 14.4948 20.7236C15.289 20.1688 16.0475 19.5646 16.7658 18.9146C17.4858 18.2636 18.1548 17.5781 18.7803 16.8416C19.3972 16.1113 19.9399 15.3214 20.4003 14.4836C20.8532 13.6554 21.2101 12.7782 21.4638 11.8691C21.7296 10.9385 21.8619 9.97486 21.8568 9.00707V4.47407Z"
                                    fill="#336AEA" />
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M17.6962 7.06309L17.0362 6.49609L16.4272 6.54859L9.88722 14.2706L7.65972 11.0906L7.05972 10.9886L6.36522 11.4851L6.26172 12.0851L9.12522 16.1741L9.45072 16.3541L10.1362 16.3961L10.4872 16.2431L17.7397 7.67059L17.6962 7.06309Z"
                                    fill="#336AEA" />
                            </svg>
                        </div>
                        <div class="text">100% Trusted Car Sharing marketplace in Africa</div>
                    </div>
                    <div class="title">
                        <div class="black">Rent Your Dream</div>
                        <div class="blue">Car For Ride-Hailing, Delivery And More</div>
                    </div>
                    <div class="text">
                        Access top cars for your business needs and earn on your terms.
                    </div>
                    <a href="{{ route('driver.dashboard') }}" class="button blue_button">
                        Rent a car
                        <div class="icon">
                            <svg width="15" height="16" viewBox="0 0 15 16" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M0 8C0 6.01088 0.790176 4.10322 2.1967 2.6967C3.60322 1.29018 5.51088 0.5 7.5 0.5C9.48912 0.5 11.3968 1.29018 12.8033 2.6967C14.2098 4.10322 15 6.01088 15 8C15 9.98912 14.2098 11.8968 12.8033 13.3033C11.3968 14.7098 9.48912 15.5 7.5 15.5C5.51088 15.5 3.60322 14.7098 2.1967 13.3033C0.790176 11.8968 0 9.98912 0 8ZM7.072 11.21L11.39 5.812L10.61 5.188L6.928 9.789L4.32 7.616L3.68 8.384L7.072 11.211V11.21Z"
                                    fill="#FAFAFA" />
                            </svg>
                        </div>

                    </a>
                </div>
                <div class="right">
                    <img src="{{ asset('img/home_top_bg.png') }}" alt="">
                </div>
            </div>
        </div>
    </section>
    {{-- 2nd Section (2 Boxes) --}}
    <section class="section_2_boxes">
        <div class="wrapper">
            <div class="boxes">
                <div class="box">
                    <div class="icon">
                        <svg width="96" height="96" viewBox="0 0 96 96" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <circle cx="48" cy="48" r="48" fill="#336AEA" />
                            <path
                                d="M41.7054 23.6064C38.1382 23.6064 35.4103 26.2917 35.4103 29.8032C35.4103 33.3146 38.1382 35.9999 41.7054 35.9999C44.4333 35.9999 46.7415 34.3474 47.5808 31.8687H52.1972V35.9999H56.3939V31.8687H60.5906V27.7376H47.5808C46.7415 25.2589 44.4333 23.6064 41.7054 23.6064ZM41.7054 27.7376C42.9644 27.7376 43.8038 28.5638 43.8038 29.8032C43.8038 31.0425 42.9644 31.8687 41.7054 31.8687C40.4464 31.8687 39.607 31.0425 39.607 29.8032C39.607 28.5638 40.4464 27.7376 41.7054 27.7376ZM36.4595 40.131C34.9906 40.131 33.9415 40.9573 33.5218 42.1966L29.1152 54.59V71.1146C29.1152 72.354 29.9546 73.1802 31.2136 73.1802H33.312C34.571 73.1802 35.4103 72.354 35.4103 71.1146V69.0491H60.5906V71.1146C60.5906 72.354 61.43 73.1802 62.689 73.1802H64.7874C66.0464 73.1802 66.8857 72.354 66.8857 71.1146V54.59L62.4792 42.1966C62.0595 40.9573 60.8005 40.131 59.5415 40.131H36.4595ZM36.4595 43.2294H59.5415L62.689 52.5245H33.312L36.4595 43.2294ZM36.4595 56.6556C38.1382 56.6556 39.607 58.1015 39.607 59.754C39.607 61.4064 38.1382 62.8523 36.4595 62.8523C34.7808 62.8523 33.312 61.4064 33.312 59.754C33.312 58.1015 34.7808 56.6556 36.4595 56.6556ZM59.5415 56.6556C61.2202 56.6556 62.689 58.1015 62.689 59.754C62.689 61.4064 61.2202 62.8523 59.5415 62.8523C57.8628 62.8523 56.3939 61.4064 56.3939 59.754C56.3939 58.1015 57.8628 56.6556 59.5415 56.6556Z"
                                fill="#FAFAFA" />
                        </svg>
                    </div>
                    <div class="title">Rent a Car</div>
                    <div class="text">Access to thousands of cars for your earning needs.</div>
                    <a href="{{ route('driver.dashboard') }}" class="button blue_button">Rent Now</a>
                </div>
                <div class="box">
                    <div class="icon">
                        <svg width="96" height="96" viewBox="0 0 96 96" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <circle cx="48" cy="48" r="48" fill="#336AEA" />
                            <path
                                d="M41.7054 23.6064C38.1382 23.6064 35.4103 26.2917 35.4103 29.8032C35.4103 33.3146 38.1382 35.9999 41.7054 35.9999C44.4333 35.9999 46.7415 34.3474 47.5808 31.8687H52.1972V35.9999H56.3939V31.8687H60.5906V27.7376H47.5808C46.7415 25.2589 44.4333 23.6064 41.7054 23.6064ZM41.7054 27.7376C42.9644 27.7376 43.8038 28.5638 43.8038 29.8032C43.8038 31.0425 42.9644 31.8687 41.7054 31.8687C40.4464 31.8687 39.607 31.0425 39.607 29.8032C39.607 28.5638 40.4464 27.7376 41.7054 27.7376ZM36.4595 40.131C34.9906 40.131 33.9415 40.9573 33.5218 42.1966L29.1152 54.59V71.1146C29.1152 72.354 29.9546 73.1802 31.2136 73.1802H33.312C34.571 73.1802 35.4103 72.354 35.4103 71.1146V69.0491H60.5906V71.1146C60.5906 72.354 61.43 73.1802 62.689 73.1802H64.7874C66.0464 73.1802 66.8857 72.354 66.8857 71.1146V54.59L62.4792 42.1966C62.0595 40.9573 60.8005 40.131 59.5415 40.131H36.4595ZM36.4595 43.2294H59.5415L62.689 52.5245H33.312L36.4595 43.2294ZM36.4595 56.6556C38.1382 56.6556 39.607 58.1015 39.607 59.754C39.607 61.4064 38.1382 62.8523 36.4595 62.8523C34.7808 62.8523 33.312 61.4064 33.312 59.754C33.312 58.1015 34.7808 56.6556 36.4595 56.6556ZM59.5415 56.6556C61.2202 56.6556 62.689 58.1015 62.689 59.754C62.689 61.4064 61.2202 62.8523 59.5415 62.8523C57.8628 62.8523 56.3939 61.4064 56.3939 59.754C56.3939 58.1015 57.8628 56.6556 59.5415 56.6556Z"
                                fill="#FAFAFA" />
                        </svg>
                    </div>
                    <div class="title">List a Car</div>
                    <div class="text">Earn on your idle vehicles</div>
                    <a href="{{ route('owner.listing.create') }}" class="button blue_button">List Now</a>
                </div>
            </div>
        </div>
    </section>
    {{-- 3rd SEction (Rent a Car) --}}
    <section class="section_3_rac">
        <div class="wrapper">
            <div class="pre_heading global-pre-heading">
                Rent a Car
            </div>
            <div class="title global-heading">
                Rent a car for any mobility or Delivery Service
            </div>
            <div class="main">

                <div class="mid_col col_5">
                    <div class="img">
                        <img src="{{ asset('img/driver-dashboard.png') }}" alt="">
                    </div>
                </div>
                <div class="item col col_1">
                    <div class="number">1</div>
                    <div class="title">Rentals on your terms</div>
                    <div class="text">Choose preferred cars and how long you want to rent.</div>
                </div>
                <div class="item col col_2">
                    <div class="number">2</div>
                    <div class="title">Health Insurance & Accident Cover</div>
                    <div class="text">Clutch Provides Health insurance and accident cover to drivers on every rental made
                        on the platform.</div>
                </div>
                <div class="item col col_3">
                    <div class="number">3</div>
                    <div class="title">Vehicle Maintenance Support</div>
                    <div class="text">Drivers can unlock quarterly maintenance support on every rented vehicle on the
                        platform</div>
                </div>
                <div class="item col col_4">
                    <div class="number">4</div>
                    <div class="title">Fast & Responsive Support</div>
                    <div class="text">We provide responsive support channels that ensure fast & reliable response to
                        queries.</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 4 (Why Chose US) --}}
    <section class="section_why_chose_us">
        <div class="wrapper">
            <div class="left">
                <div class="pre_heading global-pre-heading">Why choose us</div>
                <div class="title global-heading">Why choose us?</div>
                <div class="text global-text">We're the largest car-sharing marketplace in Africa, democratizing vehicle
                    access in every urban city.</div>
                <div class="button blue_button">
                <a href="{{ route('about') }}" style="text-decoration: none; color: #fff;">Read More
                    <svg width="13" height="12" viewBox="0 0 13 12" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.775 1.25L4 2.025L7.975 6L4 9.975L4.775 10.75L9.5 6L4.775 1.25Z" fill="white" />
                    </svg>
                </a>
                </div>
            </div>
            <div class="right">
                <div class="rows">
                    <div class="row">
                        <div class="col icon">
                            <svg width="96" height="96" viewBox="0 0 96 96" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="48" cy="48" r="48" fill="#336AEA" fill-opacity="0.1" />
                                <path
                                    d="M41.7044 23.6074C38.1372 23.6074 35.4093 26.2927 35.4093 29.8041C35.4093 33.3156 38.1372 36.0009 41.7044 36.0009C44.4323 36.0009 46.7405 34.3484 47.5798 31.8697H52.1962V36.0009H56.3929V31.8697H60.5897V27.7386H47.5798C46.7405 25.2599 44.4323 23.6074 41.7044 23.6074ZM41.7044 27.7386C42.9634 27.7386 43.8028 28.5648 43.8028 29.8041C43.8028 31.0435 42.9634 31.8697 41.7044 31.8697C40.4454 31.8697 39.6061 31.0435 39.6061 29.8041C39.6061 28.5648 40.4454 27.7386 41.7044 27.7386ZM36.4585 40.132C34.9897 40.132 33.9405 40.9582 33.5208 42.1976L29.1143 54.591V71.1156C29.1143 72.355 29.9536 73.1812 31.2126 73.1812H33.311C34.57 73.1812 35.4093 72.355 35.4093 71.1156V69.05H60.5897V71.1156C60.5897 72.355 61.429 73.1812 62.688 73.1812H64.7864C66.0454 73.1812 66.8848 72.355 66.8848 71.1156V54.591L62.4782 42.1976C62.0585 40.9582 60.7995 40.132 59.5405 40.132H36.4585ZM36.4585 43.2304H59.5405L62.688 52.5255H33.311L36.4585 43.2304ZM36.4585 56.6566C38.1372 56.6566 39.6061 58.1025 39.6061 59.755C39.6061 61.4074 38.1372 62.8533 36.4585 62.8533C34.7798 62.8533 33.311 61.4074 33.311 59.755C33.311 58.1025 34.7798 56.6566 36.4585 56.6566ZM59.5405 56.6566C61.2192 56.6566 62.688 58.1025 62.688 59.755C62.688 61.4074 61.2192 62.8533 59.5405 62.8533C57.8618 62.8533 56.3929 61.4074 56.3929 59.755C56.3929 58.1025 57.8618 56.6566 59.5405 56.6566Z"
                                    fill="#336AEA" />
                            </svg>
                        </div>
                        <div class="col">
                            <!--<div class="title">24/7 Customer Support</div > -->
                            <div class="text"><strong>Access top-quality drivers with thorough background checks.</strong></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col icon">
                            <svg width="96" height="96" viewBox="0 0 96 96" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="48" cy="48" r="48" fill="#336AEA" fill-opacity="0.1" />
                                <path
                                    d="M41.7044 23.6074C38.1372 23.6074 35.4093 26.2927 35.4093 29.8041C35.4093 33.3156 38.1372 36.0009 41.7044 36.0009C44.4323 36.0009 46.7405 34.3484 47.5798 31.8697H52.1962V36.0009H56.3929V31.8697H60.5897V27.7386H47.5798C46.7405 25.2599 44.4323 23.6074 41.7044 23.6074ZM41.7044 27.7386C42.9634 27.7386 43.8028 28.5648 43.8028 29.8041C43.8028 31.0435 42.9634 31.8697 41.7044 31.8697C40.4454 31.8697 39.6061 31.0435 39.6061 29.8041C39.6061 28.5648 40.4454 27.7386 41.7044 27.7386ZM36.4585 40.132C34.9897 40.132 33.9405 40.9582 33.5208 42.1976L29.1143 54.591V71.1156C29.1143 72.355 29.9536 73.1812 31.2126 73.1812H33.311C34.57 73.1812 35.4093 72.355 35.4093 71.1156V69.05H60.5897V71.1156C60.5897 72.355 61.429 73.1812 62.688 73.1812H64.7864C66.0454 73.1812 66.8848 72.355 66.8848 71.1156V54.591L62.4782 42.1976C62.0585 40.9582 60.7995 40.132 59.5405 40.132H36.4585ZM36.4585 43.2304H59.5405L62.688 52.5255H33.311L36.4585 43.2304ZM36.4585 56.6566C38.1372 56.6566 39.6061 58.1025 39.6061 59.755C39.6061 61.4074 38.1372 62.8533 36.4585 62.8533C34.7798 62.8533 33.311 61.4074 33.311 59.755C33.311 58.1025 34.7798 56.6566 36.4585 56.6566ZM59.5405 56.6566C61.2192 56.6566 62.688 58.1025 62.688 59.755C62.688 61.4074 61.2192 62.8533 59.5405 62.8533C57.8618 62.8533 56.3929 61.4074 56.3929 59.755C56.3929 58.1025 57.8618 56.6566 59.5405 56.6566Z"
                                    fill="#336AEA" />
                            </svg>
                        </div>
                        <div class="col">
                            <!--<div class="title">24/7 Customer Support</div > -->
                            <div class="text"><strong>Manage vehicles securely for reliable earnings.</strong></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col icon">
                            <svg width="96" height="96" viewBox="0 0 96 96" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="48" cy="48" r="48" fill="#336AEA" fill-opacity="0.1" />
                                <path
                                    d="M41.7044 23.6074C38.1372 23.6074 35.4093 26.2927 35.4093 29.8041C35.4093 33.3156 38.1372 36.0009 41.7044 36.0009C44.4323 36.0009 46.7405 34.3484 47.5798 31.8697H52.1962V36.0009H56.3929V31.8697H60.5897V27.7386H47.5798C46.7405 25.2599 44.4323 23.6074 41.7044 23.6074ZM41.7044 27.7386C42.9634 27.7386 43.8028 28.5648 43.8028 29.8041C43.8028 31.0435 42.9634 31.8697 41.7044 31.8697C40.4454 31.8697 39.6061 31.0435 39.6061 29.8041C39.6061 28.5648 40.4454 27.7386 41.7044 27.7386ZM36.4585 40.132C34.9897 40.132 33.9405 40.9582 33.5208 42.1976L29.1143 54.591V71.1156C29.1143 72.355 29.9536 73.1812 31.2126 73.1812H33.311C34.57 73.1812 35.4093 72.355 35.4093 71.1156V69.05H60.5897V71.1156C60.5897 72.355 61.429 73.1812 62.688 73.1812H64.7864C66.0454 73.1812 66.8848 72.355 66.8848 71.1156V54.591L62.4782 42.1976C62.0585 40.9582 60.7995 40.132 59.5405 40.132H36.4585ZM36.4585 43.2304H59.5405L62.688 52.5255H33.311L36.4585 43.2304ZM36.4585 56.6566C38.1372 56.6566 39.6061 58.1025 39.6061 59.755C39.6061 61.4074 38.1372 62.8533 36.4585 62.8533C34.7798 62.8533 33.311 61.4074 33.311 59.755C33.311 58.1025 34.7798 56.6566 36.4585 56.6566ZM59.5405 56.6566C61.2192 56.6566 62.688 58.1025 62.688 59.755C62.688 61.4074 61.2192 62.8533 59.5405 62.8533C57.8618 62.8533 56.3929 61.4074 56.3929 59.755C56.3929 58.1025 57.8618 56.6566 59.5405 56.6566Z"
                                    fill="#336AEA" />
                            </svg>
                        </div>
                        <div class="col">
                            <!--<div class="title">24/7 Customer Support</div>-->
                            <div class="text"><strong>Enjoy exclusive benefits like accident protection, life insurance, and
                                maintenance support provided on Clutch.</strong></div>
                        </div>
                    </div>

                </div>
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
                <!-- <div class="slide t_slide">
        <div class="slide_wrapper">
         <div class="text">“Clutch transformed how I find and connect with vehicles. In November, I secured my dream car with the best weekly deal. Clutch not only provided comprehensive accident cover insurance but also included health insurance, ensuring my safety on any ride-hailing platform.”</div>
         <div class="author">
          <div class="img">
           <img src="{{ asset('img/front_g.png') }}" alt="">
          </div>
          <div class="author_details">
           <div class="name">Funsho Popoola</div>
           <div class="role">Driver</div>
          </div>
          <div class="quotes">
           <svg width="209.35429mm" height="143.38664mm" viewBox="0 0 209.35429 143.38664" version="1.1" id="svg5" xmlns="http://www.w3.org/2000/svg" xmlns:svg="http://www.w3.org/2000/svg"> <defs id="defs2" /> <g id="layer1" transform="translate(-0.29126406,-0.53014372)"> <g id="g3534" transform="matrix(1.0740749,0,0,1.0740749,-5.1503234,-27.764615)"> <path style="fill:#336aea;fill-opacity:1;stroke:none;stroke-width:0.264583px;stroke-linecap:butt;stroke-linejoin:miter;stroke-opacity:1" d="m 5.4070773,26.747293 82.9909867,-0.191475 0.467138,76.561522 c 0,29.87049 -9.55771,56.59155 -82.9932872,56.59155 L 5.7226412,144.87866 c 0,0 46.9941248,2.3936 41.6295418,-41.02312 l -42.1532304,0.48583 z" id="path982" /> <path style="fill:#336aea;fill-opacity:1;stroke:none;stroke-width:0.264583px;stroke-linecap:butt;stroke-linejoin:miter;stroke-opacity:1" d="m 116.39181,26.667446 82.99098,-0.191475 0.46714,76.561539 c 0,29.8705 -9.55771,56.59156 -82.99329,56.59156 l -0.14927,-14.83023 c 0,0 46.99413,2.3936 41.62954,-41.02312 l -42.15323,0.48583 z" id="path982-5" /> </g> </g> </svg>
          </div>
         </div>
        </div>
       </div> -->
            </div>
        </div>
    </section>

    {{-- Section 6 (Welcome to dream rent) --}}
    <section class="section_rent">
        <div class="wrapper">
            <div class="left img">
                <img src="{{ asset('img/driver-dashboard.png') }}" alt="">
            </div>
            <div class="right">
                <div class="pre_heading global-pre-heading">Owners</div>
                <div class="title global-heading">Welcome to Clutch </div>
                <div class="text global-text">List a car today and join the growing numbers of car owners who have
                    monetized their idle vehicles.</div>
                <div class="list">
                    <div class="item">
                        <div class="icon">
                            <svg width="30" height="30" viewBox="0 0 30 30" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect width="30" height="30" rx="15" fill="#336AEA" />
                                <path d="M9 15.4L12.85 19.25L20.55 11" stroke="white" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="text">List your car in minutes</div>
                    </div>
                    <div class="item">
                        <div class="icon">
                            <svg width="30" height="30" viewBox="0 0 30 30" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect width="30" height="30" rx="15" fill="#336AEA" />
                                <path d="M9 15.4L12.85 19.25L20.55 11" stroke="white" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="text">Receive Rental requests</div>
                    </div>
                    <div class="item">
                        <div class="icon">
                            <svg width="30" height="30" viewBox="0 0 30 30" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect width="30" height="30" rx="15" fill="#336AEA" />
                                <path d="M9 15.4L12.85 19.25L20.55 11" stroke="white" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="text">Handover and Start Earning</div>
                    </div>
                </div>
                <a href="{{ route('owner.listing.create') }}" class="button blue_button">List a Car</a>

            </div>
        </div>
    </section>

    {{-- Section 7 (FAQs) --}}
    <section class="section_faqs">
        <div class="wrapper">
            <div class="pre_heading global-pre-heading">FAQs</div>
            <div class="title global-heading">Frequently Asked Questions</div>
            <div class="text global-text">Become an autopreneur by turning your car into a revenue generating asset. Drive
                for your needs. Earn on your terms.</div>
            <ol class="accordion tm_accordion">
                <li class="expanded">
                    <div class="question">Can I upload a temporary driver’s license on my profile?</div>
                    <div class="answer">Yes, as long as it is valid.</div>
                </li>
                <li class="">
                    <div class="question">Can I change my personal information on my profile after registration?</div>
                    <div class="answer">Changes can only be made upon request.</div>
                </li>
                <li class="">
                    <div class="question">Can I have more than one active car on my profile?</div>
                    <div class="answer">No, only one car can be linked to an account.</div>
                </li>
                <li class="">
                    <div class="question">How can I access the accident cover and health insurance when the need arises?
                    </div>
                    <div class="answer">Email our insurance provider at hello@mycovergenius.com for detailed guidance.
                    </div>
                </li>
                <li class="">
                    <div class="question">What happens if I am unable to make rental payment on the due date?</div>
                    <div class="answer">Vehicles will be immobilized or fines imposed on the driver. </div>
                </li>
                <!--<li class="">
        <div class="question">Why haven't I been paired with a car owner since I registered?</div>
        <div class="answer">Rorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vulputate libero et velit interdum, ac aliquet odio mattis. Nunc vulputate libero et velit interdum,.</div>
       </li>-->
                <li class="">
                    <div class="question">How do I rent a car and start driving?</div>
                    <div class="answer">Sign up as a driver, and complete a one-time background check before requesting a
                        rental. After approval, submit insurance, registration, and inspection forms. Upload these documents
                        to your rideshare or delivery service account. Finally, coordinate with the car owner for check-in,
                        key pickup, and start driving!</div>
                </li>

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
            <form action="{{ route('reach.out') }}" method="POST" class="form">
                @csrf
                <div class="input-group">
                    <div class="prepend">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <input type="text" class="name" name="name" placeholder="Your Name" required>
                </div>
                <div class="input-group">
                    <div class="prepend">
                        <i class="fa fa-phone"></i>
                    </div>
                    <input type="text" class="name" name="phone" placeholder="Phone Number" required>
                </div>
                <div class="input-group">
                    <div class="prepend">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                    <input type="text" class="name" name="message" placeholder="Message" required>
                </div>
                <div class="input-group">
                    <div class="prepend">
                        <i class="fa fa-envelope"></i>
                    </div>
                    <input type="text" class="name" name="email" placeholder="Your Email Address" required>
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
            window.addEventListener('load', function() {
                notifier.success('{{ session('status') }}')
            });
        </script>
    @endif
@endsection
