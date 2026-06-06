@extends('layouts.driver')

@section('content')
    <style>
        .web-search-box {
            display: flex;
        }

        .page.dashboard>.left .listing .item .left span.miles {
            padding: 2px 6px;
            background: white;
            font-size: 10px;
            color: #141F2B;
            height: max-content;
            border: 0;
            margin: 10px;
        }

        .mobileTopButton {
            display: none
        }

        .page.dashboard>.left .listing .item .right .bottom .sub_right .rating p {
            display: none
        }

        .CloseFilterMb,

        .mobileFilterH {
            display: none
        }

        .mobileTopButton {

            align-items: center;
            flex-direction: column;
            align-items: flex-start;
            gap: 20px
        }

        .mobileTopButton button {
            font-size: 16px;
            border-radius: 50px;
            padding: 8px 12px;
            outline: none;
            border: 1px solid #336AEA;
            margin-bottom: 20px;
            color: #336AEA;
            background: transparent;
        }

        .FilterSearchBar {
            display: none
        }

        @media (max-width : 1169px) {
            .web-search-box {
                display: none;
            }
        }

        @media (max-width : 900px) and (min-width : 768px) {
            .page.dashboard>.left {
                position: relative;
                /* padding-top: 0; */
            }

            .openFilter {
                height: 600px
            }

            .mobileTopButton {
                display: flex
            }
        }

        @media screen and (max-width : 768px) {

            .mobileFilterH {
                display: flex;
                font-size: 20px;
                font-weight: 600;
                margin-bottom: 20px;
                margin-top: 20px
            }

            .CloseFilterMb {
                display: flex;
                flex-direction: column;
                width: 16px !important;
                position: absolute;
                top: 10px;
                right: 20px;
            }

            .mobileTopButton {
                display: flex;
                flex-direction: row;
                justify-content: space-between;
            }

            .mobileTopButton h2 {
                font-size: 16px;
                font-weight: 600;
                color: #336AEA;

            }



            .page.dashboard>.left {
                padding-top: 0;
            }


            .page.dashboard>.left>.top_row {
                flex-wrap: nowrap !important;
            }

            .FilterSearchBar {
                width: 79%;
                background: transparent;
                height: 40px;
                display: flex;
                align-items: center;
                padding-left: 10px;
                border: 1px solid #80808052;
                border-radius: 6px;
            }

            .FilterSearchBar input {
                background: transparent;
                border: 0;
                padding: 0;
                height: 100%;
                padding-left: 15px;
                width: -webkit-fill-available;
                outline: 0
            }
        }

        @media screen and (max-width : 500px) {
            /* .mobile-aside-menu {
                                                                                                                                                                                                                                position: absolute;
                                                                                                                                                                                                                                top: 96px;
                                                                                                                                                                                                                                right: 0;
                                                                                                                                                                                                                                width: 80%;
                                                                                                                                                                                                                            } */
        }

        @media screen and (max-width : 450px) {}

        @media screen and (max-width : 375px) {
            /* .mobile-aside-menu {
                                                                                                                                                                                                                                top: 100px
                                                                                                                                                                                                                            } */
        }

        .page.dashboard>.left {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .open-filter-popup {
            border-radius: 10px;
            background: #336AEA;
            color: white !important;
            display: flex;
            padding: 10px 30px;
            justify-content: center;
            align-items: center;
            width: auto !important;
            float: right;
            display: flex !important;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 155px !important;
            align-self: end;
        }

        .open-filter-popup img {
            filter: brightness(0) invert(1);
        }

        .filter-popup {
            position: fixed;
            width: 600px;
            background: #fff;
            left: 50%;
            top: 200%;
            transform: translate(-50%, -50%);
            padding: 20px;
            border-radius: 18px;
            border: 1px solid #B3B6DA;
            z-index: 101;
            transition: .5s all;
        }

        .swipe_up {
            top: 50% !important;
        }

        .filter-popup .apply-filter {
            border-radius: 10px;
            background: #336AEA;
            color: white !important;
            display: flex;
            padding: 10px 30px;
            justify-content: center;
            align-items: center;
            width: auto !important;
            float: right;
            display: flex !important;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        #overlay {
            width: 100%;
            height: 100vh;
            position: fixed;
            background: #000;
            opacity: 0.3;
            z-index: 100;
            left: 0;
            top: 0;
        }

        #close-filter-popup {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            margin-bottom: 10px;
            color: #336AEA;
        }

        .popup-top {
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: space-between;
        }

        .popup-top h2 {
            width: 100%;
            text-align: center;
            font-family: Rubik, sans-serif;
            font-size: 18px;
            font-weight: 700;
            line-height: 21px;
            letter-spacing: 0px;
            text-align: center;
        }

        .left .open-filter-popup {
            display: flex !important;
        }

        @media screen and (max-width: 768px) {
            body .mobile-aside-menu {
                display: flex !important;
            }

            .page.dashboard>.right.map {
                display: none !important;
            }

            .filter-popup {
                height: 100vh;
                width: 100%;
                padding-top: 20px;
                border-radius: 0;
                z-index: 100000;
            }

            .filter-popup .apply-filter {
                width: calc(100% - 30px) !important;
                bottom: 0;
                border-radius: 0;
                position: absolute;
                left: 0;
                margin: 15px;
                box-sizing: border-box;
                height: 50px;
            }

            .form-group select {
                border-radius: 0 !important;
            }

            .left .open-filter-popup {
                display: none !important;
            }

            .search input {
                border-radius: 0 !important;
            }

            #header .open-filter-popup {
                border-radius: 0 !important;
                display: flex !important;
                align-self: center;
                margin-bottom: 10px !important;
            }

            .profile {
                margin-right: 0px;
            }

            nav.navbar {
                padding: 0 20px;
            }

            .search {
                margin-right: 5px;
            }

            .menu__btn {
                height: auto !important
            }
        }
    </style>
    <div class="page driver dashboard article-container book-car-article-container">
        <div class="left car-book-left profile-relative">
            <!-- <div class="mobileTopButton">                                                                                                                                                                                   </div> -->
            <!-- <form action="{{ route('driver.dashboard') }}" method="GET" class="top_row"> -->
            <div id="overlay"></div>
            <button class="open-filter-popup" id="open-filter-popup">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M8.16666 2.91675H9.33332C10.1488 2.91675 10.8339 3.47446 11.0282 4.22925H12.25C12.4916 4.22925 12.6875 4.42512 12.6875 4.66675C12.6875 4.90837 12.4916 5.10425 12.25 5.10425H11.0282C10.8339 5.85904 10.1488 6.41675 9.33332 6.41675H8.16666C7.20016 6.41675 6.41666 5.63325 6.41666 4.66675C6.41666 3.70025 7.20016 2.91675 8.16666 2.91675ZM1.75 4.22925C1.50838 4.22925 1.3125 4.42512 1.3125 4.66675C1.3125 4.90837 1.50838 5.10425 1.75 5.10425H4.66667C4.90829 5.10425 5.10417 4.90837 5.10417 4.66675C5.10417 4.42512 4.90829 4.22925 4.66667 4.22925H1.75ZM9.33334 8.89587C9.09171 8.89587 8.89584 9.09175 8.89584 9.33337C8.89584 9.575 9.09171 9.77087 9.33334 9.77087H12.25C12.4916 9.77087 12.6875 9.575 12.6875 9.33337C12.6875 9.09175 12.4916 8.89587 12.25 8.89587H9.33334ZM5.83333 7.58337H4.66667C3.85124 7.58337 3.16607 8.14109 2.9718 8.89587H1.75C1.50838 8.89587 1.3125 9.09175 1.3125 9.33337C1.3125 9.575 1.50838 9.77087 1.75 9.77087H2.9718C3.16607 10.5257 3.85124 11.0834 4.66667 11.0834H5.83333C6.79983 11.0834 7.58333 10.2999 7.58333 9.33337C7.58333 8.36688 6.79983 7.58337 5.83333 7.58337Z"
                        fill="white" />
                </svg>
                Filters</button>

            <div class="listing">

                @if (
                    (request()->filled('location') && request()->filled('search_glob')) ||
                        (request()->filled('car_year') && request()->filled('price_range')) ||
                        ((request()->has('brand_name') || request()->has('models')) && $listings->isEmpty()))
                    <p style="font-weight: bold; text-align: center;">Apologies, but it seems that no cars matching your
                        criteria are currently available. Would you
                        like to adjust your filters or try again later?</p>
                @elseif(count($listings) > 0)
                    @foreach ($listings as $l)
                        <div class="item car-item-card">
                            <a href="{{ route('driver.book.get', ['slug' => $l->getSlug(), 'id' => $l->id]) }}"
                                class="left profile-relative" style="background-image: url({{ $l->getImage() }} );">
                                <!-- <span class="miles">Unlimited Miles</span> -->
                            </a>
                            <div class="right profile-relative">
                                <a class="top"
                                    href="{{ route('driver.book.get', ['slug' => $l->getSlug(), 'id' => $l->id]) }}">
                                    <div class="top_left">
                                        <h3 class="title">{{ $l->getFullName() }}</h3>
                                        <div class="text w-auto width-90-1440">
                                            {{ $l->car_year ?? '' }}
                                        </div>
                                    </div>
                                    <div class="top_right">
                                        <div class="label">Price: </div>
                                        <div class="price {{ $l->getPrice() }}">{{ number_format($l->getPrice()) }}
                                        </div>
                                        <div class="duration">/Day</div>
                                    </div>
                                </a>
                                <div class="bottom">
                                    <div class="sub_left">

                                        <div class="location row">
                                            <div class="icon m-0 pr-3 w-auto">
                                                <svg width="15" height="18" viewBox="0 0 15 18" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M12.8571 7.07143C12.8571 5.53696 12.2476 4.06534 11.1625 2.98031C10.0775 1.89528 8.6059 1.28571 7.07143 1.28571C5.53696 1.28571 4.06534 1.89528 2.98031 2.98031C1.89528 4.06534 1.28571 5.53696 1.28571 7.07143C1.28571 9.44486 3.18471 12.5383 7.07143 16.2437C10.9581 12.5383 12.8571 9.44486 12.8571 7.07143ZM7.07143 18C2.35671 13.7147 0 10.071 0 7.07143C0 5.19597 0.745024 3.39732 2.07117 2.07117C3.39732 0.745024 5.19597 0 7.07143 0C8.94689 0 10.7455 0.745024 12.0717 2.07117C13.3978 3.39732 14.1429 5.19597 14.1429 7.07143C14.1429 10.071 11.7861 13.7147 7.07143 18Z"
                                                        fill="#336AEA"></path>
                                                    <path
                                                        d="M7.07122 8.99979C7.58271 8.99979 8.07325 8.7966 8.43493 8.43493C8.7966 8.07325 8.99979 7.58271 8.99979 7.07122C8.99979 6.55973 8.7966 6.06919 8.43493 5.70751C8.07325 5.34584 7.58271 5.14265 7.07122 5.14265C6.55973 5.14265 6.06919 5.34584 5.70751 5.70751C5.34584 6.06919 5.14265 6.55973 5.14265 7.07122C5.14265 7.58271 5.34584 8.07325 5.70751 8.43493C6.06919 8.7966 6.55973 8.99979 7.07122 8.99979ZM7.07122 10.2855C6.21874 10.2855 5.40117 9.94686 4.79838 9.34406C4.19558 8.74127 3.85693 7.9237 3.85693 7.07122C3.85693 6.21874 4.19558 5.40117 4.79838 4.79838C5.40117 4.19558 6.21874 3.85693 7.07122 3.85693C7.9237 3.85693 8.74127 4.19558 9.34406 4.79838C9.94686 5.40117 10.2855 6.21874 10.2855 7.07122C10.2855 7.9237 9.94686 8.74127 9.34406 9.34406C8.74127 9.94686 7.9237 10.2855 7.07122 10.2855Z"
                                                        fill="#336AEA"></path>
                                                </svg>
                                            </div>
                                            <div class="text w-auto width-90-1440"> Location: &nbsp;
                                                {{ $l->city ?? '' }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sub_right owner-sub-right">
                                        <div class="label">Owner</div>
                                        <div>
                                            <div class="owner">
                                                <div class="image"
                                                    style="background-image: url({{ $l->user->getProfilePic() ?? '' }} );">
                                                </div>
                                                <div class="name">{{ $l->user->firstname ?? '' }} </div>
                                            </div>

                                            @php
                                                $avg = \App\Models\Review::where('owner_id', $l->user->id)->avg(
                                                    'rating',
                                                );
                                                $count_review = \App\Models\Review::where(
                                                    'owner_id',
                                                    $l->user->id,
                                                )->count();
                                                $filledStars = (int) $avg;
                                                $halfStar = $avg - $filledStars >= 0.5 ? true : false;
                                            @endphp
                                            <div class="rating d-flex">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    @if ($i <= $filledStars)
                                                        <svg style="margin-right: -50px" width="61" height="10"
                                                            viewBox="0 0 61 10" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.26316 8.03684L8.51579 10L7.65263 6.3L10.5263 3.81053L6.74211 3.48947L5.26316 0L3.78421 3.48947L0 3.81053L2.87368 6.3L2.01053 10L5.26316 8.03684Z"
                                                                fill="#FFD748" />
                                                        </svg>
                                                    @elseif ($halfStar)
                                                        <svg style="margin-right: -50px" width="61" height="10"
                                                            viewBox="0 0 61 10" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.26316 8.03684L8.51579 10L7.65263 6.3L10.5263 3.81053L6.74211 3.48947L5.26316 0L3.78421 3.48947L0 3.81053L2.87368 6.3L2.01053 10L5.26316 8.03684Z"
                                                                fill="#FFD748" />
                                                        </svg>
                                                        @php $halfStar = false; @endphp
                                                    @else
                                                        <svg style="margin-right: -50px" width="61" height="10"
                                                            viewBox="0 0 61 10" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.26316 8.03684L8.51579 10L7.65263 6.3L10.5263 3.81053L6.74211 3.48947L5.26316 0L3.78421 3.48947L0 3.81053L2.87368 6.3L2.01053 10L5.26316 8.03684Z"
                                                                fill="#E0E0E0" />
                                                        </svg>
                                                    @endif
                                                @endfor
                                                <p>{{ number_format($count_review) }} Reviews</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    {{ $listings->appends(request()->input())->links() }}
                @else
                    <p style="font-weight: bold; text-align: center;">All cars are currently booked. Please check back later
                    </p>
                @endif

                {{-- @if (request()->filled('location') || request()->filled('car_year') || request()->filled('search_glob') || request()->filled('price_range') || (request()->has('brand_name') && request()->has('models')))

                    @if ($listings->isEmpty())
                        <p style="font-weight: bold;" class="text-center">Apologies, but it seems that no cars matching your
                            criteria are currently available. Would you
                            like to adjust your filters or try again later?</p>
                    @else
                        @foreach ($listings as $l)
                            <div class="item car-item-card">
                                <a href="{{ route('driver.book.get', ['slug' => $l->getSlug(), 'id' => $l->id]) }}"
                                    class="left profile-relative" style="background-image: url({{ $l->getImage() }} );">
                                    <!-- <span class="miles">Unlimited Miles</span> -->
                                </a>
                                <div class="right profile-relative">
                                    <a class="top"
                                        href="{{ route('driver.book.get', ['slug' => $l->getSlug(), 'id' => $l->id]) }}">
                                        <div class="top_left">
                                            <h3 class="title">{{ $l->getFullName() }}</h3>
                                            <div class="text w-auto width-90-1440">
                                                {{ $l->car_year ?? '' }}
                                            </div>
                                        </div>
                                        <div class="top_right">
                                            <div class="label">Price: </div>
                                            <div class="price {{ $l->getPrice() }}">{{ $l->getPrice() * 7 }}</div>
                                            <div class="duration">/Week</div>
                                        </div>
                                    </a>
                                    <div class="bottom">
                                        <div class="sub_left">
                                            
                                            <div class="location row">
                                                <div class="icon m-0 pr-3 w-auto">
                                                    <svg width="15" height="18" viewBox="0 0 15 18"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M12.8571 7.07143C12.8571 5.53696 12.2476 4.06534 11.1625 2.98031C10.0775 1.89528 8.6059 1.28571 7.07143 1.28571C5.53696 1.28571 4.06534 1.89528 2.98031 2.98031C1.89528 4.06534 1.28571 5.53696 1.28571 7.07143C1.28571 9.44486 3.18471 12.5383 7.07143 16.2437C10.9581 12.5383 12.8571 9.44486 12.8571 7.07143ZM7.07143 18C2.35671 13.7147 0 10.071 0 7.07143C0 5.19597 0.745024 3.39732 2.07117 2.07117C3.39732 0.745024 5.19597 0 7.07143 0C8.94689 0 10.7455 0.745024 12.0717 2.07117C13.3978 3.39732 14.1429 5.19597 14.1429 7.07143C14.1429 10.071 11.7861 13.7147 7.07143 18Z"
                                                            fill="#336AEA"></path>
                                                        <path
                                                            d="M7.07122 8.99979C7.58271 8.99979 8.07325 8.7966 8.43493 8.43493C8.7966 8.07325 8.99979 7.58271 8.99979 7.07122C8.99979 6.55973 8.7966 6.06919 8.43493 5.70751C8.07325 5.34584 7.58271 5.14265 7.07122 5.14265C6.55973 5.14265 6.06919 5.34584 5.70751 5.70751C5.34584 6.06919 5.14265 6.55973 5.14265 7.07122C5.14265 7.58271 5.34584 8.07325 5.70751 8.43493C6.06919 8.7966 6.55973 8.99979 7.07122 8.99979ZM7.07122 10.2855C6.21874 10.2855 5.40117 9.94686 4.79838 9.34406C4.19558 8.74127 3.85693 7.9237 3.85693 7.07122C3.85693 6.21874 4.19558 5.40117 4.79838 4.79838C5.40117 4.19558 6.21874 3.85693 7.07122 3.85693C7.9237 3.85693 8.74127 4.19558 9.34406 4.79838C9.94686 5.40117 10.2855 6.21874 10.2855 7.07122C10.2855 7.9237 9.94686 8.74127 9.34406 9.34406C8.74127 9.94686 7.9237 10.2855 7.07122 10.2855Z"
                                                            fill="#336AEA"></path>
                                                    </svg>
                                                </div>
                                                <div class="text w-auto width-90-1440"> Location: &nbsp;
                                                    {{ $l->city ?? '' }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="sub_right owner-sub-right">
                                            <div class="label">Owner</div>
                                            <div>
                                                <div class="owner">
                                                    <div class="image"
                                                        style="background-image: url({{ $l->user->getProfilePic() ?? '' }} );">
                                                    </div>
                                                    <div class="name">{{ $l->user->firstname ?? '' }} </div>
                                                </div>

                                                @php
                                                    $avg = \App\Models\Review::where('owner_id', $l->user->id)->avg(
                                                        'rating',
                                                    );
                                                    $count_review = \App\Models\Review::where(
                                                        'owner_id',
                                                        $l->user->id,
                                                    )->count();
                                                    $filledStars = (int) $avg;
                                                    $halfStar = $avg - $filledStars >= 0.5 ? true : false;
                                                @endphp
                                                <div class="rating d-flex">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        @if ($i <= $filledStars)
                                                            <svg style="margin-right: -50px" width="61"
                                                                height="10" viewBox="0 0 61 10" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <path
                                                                    d="M5.26316 8.03684L8.51579 10L7.65263 6.3L10.5263 3.81053L6.74211 3.48947L5.26316 0L3.78421 3.48947L0 3.81053L2.87368 6.3L2.01053 10L5.26316 8.03684Z"
                                                                    fill="#FFD748" />
                                                            </svg>
                                                        @elseif ($halfStar)
                                                            <svg style="margin-right: -50px" width="61"
                                                                height="10" viewBox="0 0 61 10" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <path
                                                                    d="M5.26316 8.03684L8.51579 10L7.65263 6.3L10.5263 3.81053L6.74211 3.48947L5.26316 0L3.78421 3.48947L0 3.81053L2.87368 6.3L2.01053 10L5.26316 8.03684Z"
                                                                    fill="#FFD748" />
                                                            </svg>
                                                            @php $halfStar = false; @endphp
                                                        @else
                                                            <svg style="margin-right: -50px" width="61"
                                                                height="10" viewBox="0 0 61 10" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <path
                                                                    d="M5.26316 8.03684L8.51579 10L7.65263 6.3L10.5263 3.81053L6.74211 3.48947L5.26316 0L3.78421 3.48947L0 3.81053L2.87368 6.3L2.01053 10L5.26316 8.03684Z"
                                                                    fill="#E0E0E0" />
                                                            </svg>
                                                        @endif
                                                    @endfor
                                                    <p>{{ number_format($count_review) }} Reviews</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        {{ $listings->appends(request()->input())->links() }}
                    @endif
                @elseif($conditionMet > 0)
                    @if ($conditionMet > 0)
                        <p style="font-weight: bold;" class="text-center">All cars are currently booked. Please check back
                            later.</p>
                    @else
                        <p style="font-weight: bold;" class="text-center">Apologies, but it seems that no cars matching
                            your criteria are currently available. Would you
                            like to adjust your filters or try again later?</p>
                    @endif
                @endif --}}
            </div>
        </div>
        <div class="right map">
            <div id="map">
            </div>
        </div>
    </div>
    <div class="filter-popup" id="filter-popup">
        <div class="popup-top">
            <h2>Filter</h2>
            <div class="close" id="close-filter-popup">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1 1L15 15M1 15L15 1" stroke="#336AEA" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>
        </div>
        <form action="{{ route('driver.dashboard') }}" method="GET" class="top_row" id="driver_form">

            <div class="form-group">
                <label for="location">City</label>
                <select name="location" id="location" onchange="getMakes(this.value)">
                    <option value="">Select a location</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location }}">
                            {{ ucfirst($location) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="price_range">Price Range</label>
                <select name="price_range" id="price_range">
                    <option value="">Select a range</option>
                    @php
                        $ranges = get_ranges(0, $maxPrice);
                    @endphp
                    @foreach ($ranges as $index => $each)
                        <option value="{{ $each[0] }}-{{ $each[1] }}"
                            @if (request()->get('price_range') == $each[0] . '-' . $each[1]) selected @endif>
                            {{ tm_curr() }}{{ $each[0] }} - {{ tm_curr() }}{{ $each[1] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="sort">Sort By</label>
                <select name="sort" id="sort">
                    <option value="">Select an option</option>
                    <option value="relevance" @if (request()->get('sort') == 'relevance') selected @endif>Relevance
                    </option>
                    <option value="price_asc" @if (request()->get('sort') == 'price_asc') selected @endif>Price (lowest)
                    </option>
                    <option value="price_desc" @if (request()->get('sort') == 'price_desc') selected @endif>Price
                        (highest)
                    </option>
                </select>
            </div>
            <div class="form-group">
                <label for="sort">Make</label>
                <select name="brand_name" id="brand_name" onchange="getModel(this)">
                    <option value="">Select an option</option>
                    
                </select>
            </div>
            <div class="form-group">
                <label for="sort">Model</label>
                <select name="models" id="models" onchange="getYear(this)">
                    <option value="">Select Model</option>
                </select>
            </div>
            <div class="form-group">
                <label for="sort">Year</label>
                <select name="car_year" id="car_year">
                    <option value="">Select Year</option>
                </select>
            </div>
            <button type="submit" class="apply-filter">Search</button>
        </form>
    </div>

    {{-- <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script> --}}
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAiD6pS0roHdY0sfb1BDif4QAf5vKUcsAg=&callback=initMap"
        async defer></script>
    <script>
        // JavaScript code to initialize and display the map
        function initMap() {
            // Replace the latitude and longitude with your desired location
            const myLatLng = {
                lat: 37.7749,
                lng: -122.4194
            };
            // Create a new map centered at the specified latitude and longitude
            var map_el = document.getElementById('map');
            if (!map_el) {
                return;
            }
            const map = new google.maps.Map(map_el, {
                center: myLatLng,
                // Adjust the zoom level as needed (1 = World view, 20 = Very close)
                zoom: 12
            });

            var listings = {!! json_encode($listings) !!};
            var bounds = new google.maps.LatLngBounds();

            listings.data.forEach((item) => {
                var address = item.address;
                if (address) {
                    const geocoder = new google.maps.Geocoder();
                    geocoder.geocode({
                        'address': address
                    }, function(results, status) {
                        if (status === 'OK') {
                            map.setCenter(results[0].geometry.location);
                            var marker = new google.maps.Marker({
                                map: map,
                                position: results[0].geometry.location
                            });
                            bounds.extend(marker.getPosition());
                        }
                    });
                }
            });

            setTimeout(() => {
                map.fitBounds(bounds);
            }, 3000);
        }


        function getMakes(location) {

            var location = location || '';

            $.ajax({
                type: 'GET',
                url: '{{ route('driver.get.makes') }}',
                data: {
                    location: location,
                },
                success: function(response) {
                    var makes = response.makes;
                    console.log(makes);
                    var makesDropdown = $('#brand_name');
                    var selectedMakes = sessionStorage.getItem('selectedMakes');

                    makesDropdown.empty();
                    makesDropdown.append('<option value="">Select Make</option>');

                    makes.forEach(function(makes) {
                        var option = $('<option></option>').attr('value', makes.car_brand).text(makes
                            .car_brand);
                        if (makes.car_brand === selectedMakes) {
                            option.prop('selected', true);
                        }
                        makesDropdown.append(option);
                    });

                    makesDropdown.on('change', function() {
                        var selectedValue = $(this).val();
                        sessionStorage.setItem('selectedMakes', selectedValue);
                    });
                },
                error: function(xhr, makes, error) {
                    console.log(error);
                }
            });
        }

        function getModel(car_brand) {

            // var selectElement = document.querySelector('select[name="brand_name"]');
            // var selectedOption = selectElement.options[selectElement.selectedIndex];
            // var brand_id = selectedOption.getAttribute('data-opt-id');

            var car_brand = car_brand.value;

            $.ajax({
                type: 'GET',
                url: '{{ route('driver.get.models') }}',
                data: {
                    car_brand: car_brand,
                },
                success: function(response) {
                    var models = response.models;
                    console.log(models);
                    populateModelsDropdown(models);
                },
                error: function(xhr, models, error) {

                }
            });
        }

        function populateModelsDropdown(models) {
            var modelDropdown = $('#models');
            var selectedModel = sessionStorage.getItem('selectedModel');

            modelDropdown.empty();
            modelDropdown.append('<option value="">Select Model</option>');

            models.forEach(function(model) {
                var option = $('<option></option>').attr('value', model.car_model).text(model.car_model);
                // if (model.car_model === selectedModel) {
                //     option.prop('selected', true);
                // }
                modelDropdown.append(option);
            });

            // modelDropdown.on('change', function() {
            //     var selectedValue = $(this).val();
            //     sessionStorage.setItem('selectedModel', selectedValue);
            // });
        }

        function getYear(car_model) {

            var car_model = car_model.value;

            $.ajax({
                type: 'GET',
                url: '{{ route('driver.get.year') }}',
                data: {
                    car_model: car_model,
                },
                success: function(response) {
                    var car_years = response.car_year;
                    var select = $('#car_year');
                    var selectedYear = localStorage.getItem('selectedYear'); // Retrieve stored selected year

                    // Clear existing options
                    select.empty();

                    // Add default option
                    select.append($('<option></option>').attr('value', '').text('Select Year'));

                    // Add years to the dropdown
                    $.each(car_years, function(index, year) {
                        var option = $('<option></option>').attr('value', year).text(year);
                        // if (year ==
                        //     selectedYear
                        // ) {
                        //     option.attr('selected', 'selected');
                        // }
                        select.append(option);
                    });
                },
                error: function(xhr, models, error) {
                    console.log(error);
                }
            });
        }



        let filterToggle = false
        const OpenFilterMenu = () => {
            const form = document.querySelector("form.top_row")
            filterToggle = !filterToggle
            if (filterToggle) {
                if (window.innerWidth > 768) {

                    form.classList.add("openFilter")
                } else {

                    form.style.left = "0"
                }
            } else {
                if (window.innerWidth > 768) {
                    form.classList.remove("openFilter")
                } else {
                    form.style.left = "-100%"
                }
            }
        }
        const FilterSelectItems = document.querySelectorAll("form.top_row select")
        FilterSelectItems.forEach(element => {
            element.addEventListener("change", () => {
                OpenFilterMenu()
            })
        });

        // $('#car_year').change(function() {
        //     var selectedYear = $(this).val();
        //     localStorage.setItem('selectedYear', selectedYear);
        // });

        $(document).ready(function() {
            getMakes();
            // getModel($('#brand_name').get(0));
            // getYear(document.getElementById('models'));

            setTimeout(() => {
                getModel($('#brand_name').get(0));
            }, 1000);
            setTimeout(() => {
                getYear(document.getElementById('models'));
            }, 4000);
        });
    </script>
    <script>
        const FILTER_POPUP = document.getElementById("filter-popup");
        const FILTER_POPUP_BUTTON = document.querySelectorAll(".open-filter-popup");
        const OVERLAY = document.getElementById("overlay");
        const CLOSE_POPUP = document.getElementById("close-filter-popup");
        OVERLAY.style.display = "none"

        FILTER_POPUP_BUTTON.forEach(button => {
            button.addEventListener("click", function() {
                console.log("first");
                // OVERLAY.style.display = "block";
                FILTER_POPUP.classList.add("swipe_up");
            });
        });

        OVERLAY.addEventListener("click", function() {
            // OVERLAY.style.display = "none";
            FILTER_POPUP.classList.remove("swipe_up")
        })

        CLOSE_POPUP.addEventListener("click", function() {
            // OVERLAY.style.display = "none";
            FILTER_POPUP.classList.remove("swipe_up")
        })
    </script>
@endsection
