@extends('layouts.driver')


@section('content')
    <style>
        #aside button.add-btn {
            color: #fff !important;
        }

        article {
            padding-left: 375px;
            padding-top: 108px;
            padding-bottom: 30px;
            padding-right: 30px;
        }

        .driver_dp {
            width: 137px;
            height: 137px;
            border-radius: 100%;
            object-fit: cover;
        }

        .review_dp {
            width: 84px;
            height: 84px;
            border-radius: 100%;
            margin-right: 10px;
            object-fit: cover;
        }

        .rental-title-listing {
            gap: 15px;
            width: 100%;
            border-bottom: 1px solid #e0e0e0;
            padding: 0px 14px 12px 14px;
        }

        .rental-title-listing h1 {
            color: #141f2b;
            font-family: 'Rubik', sans-serif;
            font-size: 20px;
            font-style: normal;
            font-weight: 600;
            letter-spacing: -0.2px;
            margin: 0;
        }

        .verify-message-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* .rating {
            border-radius: 18px;
            border: 1px solid #b3b6da;
            padding: 24px 22px 51px 22px;
            background: #fff;
            box-shadow: 0px 7px 24px 0px rgba(0, 0, 0, 0.1);
        } */

        .driver-cards-row .rating .rating-title {
            display: none;
            border-bottom: 1px solid #b3b6da;
            padding-left: 13px;
        }

        .rating-title h2 {
            color: #727272;
            font-family: 'Rubik', sans-serif;
            font-size: 22px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
        }
        .right.profile-relative {
            width: 100%;
        }
        .right.profile-relative .top {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .driver-cards-row .rating .rating-star {
            margin-top: 8px;
            width: 86px;
            display: flex;
            gap: 10px;
            margin-left: 15px;
        }
        .driver-cards-row .rating .rating-star svg {
            width: 100px;
            height: 15px;
        }
        .rating-star {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 51px;
        }
        .listing .item .right .top .top_right .label {
            color: #141F2B;
            font-size: 18px;
            font-weight: 700;
            margin-right: 8px;
        }
        .listing .item .right .top .top_right .price {
            color: #336AEA;
            font-size: 18px;
            font-weight: 600;
        }
        .listing .item .right .top .top_right .duration {
            color: #336AEA;
            font-size: 16px;
        }
        .rating.d-flex p {
            display: none;
        }
        
        .profiler-comment p,
        .profiler-comment h1 span {
            color: #8F92A1;
            font-size: 14px;
        }
        .listing .item .left{
            min-width: 254px;
            height: auto;
            display: flex;
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            border-radius: 12px;
            margin-right: 12px;
        }
        .listing .item .right .bottom {
            width: 100%;
            border-top: 1px solid #E0E0E0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 12px;
            padding: 14px;
        }
        .listing .item .right .bottom .sub_left {
            padding-right: 1rem;
            width: 60%;
        }
        .listing .item .right .bottom .sub_left .row {
            display: flex;
            align-items: center;
            color: #8F92A1;
            font-size: 16px;
            flex-wrap: nowrap !important;
            align-items: flex-start;
        }
        .listing .item .right .bottom .sub_left .row .text {
            display: flex;
            padding: 0;
            white-space: normal;
        }
        .listing .item .right .bottom .sub_left .row .icon {
            margin-right: 8px;
        }
        .listing .item .right .bottom .sub_right {
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .listing .item .right .bottom .sub_right .label {
            color: #141F2B;
            font-size: 18px;
            font-weight: 700;
            line-height: normal;
            margin-bottom: 8px;
            margin-left: 30px;
        }
        .listing .item .right .bottom .sub_right .owner {
            display: flex;
            justify-content: flex-start;
            margin-bottom: 4px;
            align-items: center;
        }
        .right.profile-relative .top .top_right {
            display: flex;
            align-items: center;
        }
        .listing .item .right .bottom .sub_right .owner .image {
            width: 24px;
            height: 24px;
            display: flex;
            margin-right: 8px;
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            border-radius: 100%;
        }
        .listing .item .right .bottom .sub_right .owner .name {
            color: #8F92A1;
            font-family: "Poppins", sans-serif;
            font-size: 14px;
        }
        .driver-card {
            width: 33%;
        }

        .driver-cards-row .driver-id {
            margin-top: 0;
        }

        .driver-id h1 {
            margin: 0px;
            color: #141f2b;
            font-family: 'Rubik', sans-serif;
            font-size: 46px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
        }

        .vahicle {
            border-radius: 18px;
            border: 1px solid #b3b6da;
            padding: 24px 22px 36px 22px;
            background: #fff;
            box-shadow: 0px 7px 24px 0px rgba(0, 0, 0, 0.1);
        }

        .rating-comments {
            margin-top: 48px;
            border-radius: 18px;
            padding: 32px 18px 0px 38px;
            border: 1px solid rgba(179, 182, 218, 0.5);
            background: #fff;
        }

        .review-title {
            border-bottom: 1px solid rgba(179, 182, 218, 0.5);
        }

        .driver-cards-row {
            display: flex;
            align-items: center;
            flex-direction: column-reverse;
        }

        .driver-cards-row .rating {
            width: 86px;
            margin-left: -37px;
            background: transparent;
            border: 0;
            box-shadow: none;
            height: max-content;
            padding: 0;
        }

        .btn-primary {
            background-color: #0d6efd;
        }

        .review-title h1 {
            color: #141f2b;
            font-family: 'Rubik', sans-serif;
            font-size: 20px;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
        }

        .btn-primary:hover {
            color: #fff;
            background-color: #0b5ed7;
            border-color: #0a58ca;
        }

        .write_review .btn_review {
            color: #FFF;
            text-align: center;
            font-size: 16px;
            font-weight: 500;
            line-height: 26.709px;
            border-radius: 10px;
            background: #336AEA;
            padding: 10px 30px;
        }

        .verify-message-row,
        .verified {
            display: flex;
            align-items: center;
        }

        .listing-article .container-fluid {
            border: 1px solid #B3B6DA;
            border-radius: 18px;
            margin-top: 27px;
            padding-bottom: 1rem;
        }

        .driver-cards-row {
            gap: 20px;
        }

        .profiler-comment h1 .rating_row {
            margin-bottom: 15px;
            margin-top: 10px;
        }

        .profiler-comment h1 .rating_row svg {
            width: 85px;
        }

        .write_review form .profile-relative .rating-star-box {
            width: max-content;
            padding: 0;
            border: 0;
            background: transparent !important;
            box-shadow: none;
        }
        .review-title h1{
            margin-bottom: 14px;
        }
        .listing .item {
            border-radius: 18px;
            border: 1px solid #B3B6DA;
            background: #FFF;
            padding: 12px 14px;
            display: flex;
            margin: 18px 0px;
        }
        @media (max-width : 1169px) {
            article.listing-article {
                padding-left: 20px;
                padding-right: 20px;
            }

            .listing-article .container-fluid {
                padding: 2rem
            }
        }

        @media (max-width : 768px) {
            .driver-cards-row {
                align-items: center;
            }

            .rating-comments {
                padding: 24px;
            }

            .listing-article .container-fluid {
                border-radius: 0;

            }

            .listing-article .container-fluid {
                padding: 0;
            }

            .rental-title-listing {
                background: #336AEA;
            }

            .review-title,
            .verify-message-row,
            .subsection.write_review {
                padding: 0 20px
            }

            .rating-comments {
                border-radius: 0;
                margin: 20px !important;
            }

            .form-control {
                border-radius: 0
            }

            .review-title {
                padding-bottom: 10px;
            }

            .review-title {
                padding: 0
            }

            .review-title h1 {
                background: #336AEA;
                color: white !important;
                padding: 0;
                height: 40px;
                display: flex;
                align-items: center;
                object-fit: contain;
                padding-left: 18px;
            }

            .rating-comments {
                padding: 0;
                padding-bottom: 1rem;
            }
        }

        @media (max-width : 500px) {
            .write_review form .profile-relative .rating-star-box i {
                font-size: 1.5em !important
            }
        }
    </style>
    <article class="listing-article owner-profile">
        <div class="container-fluid pt-8">
            <div class="">
                <div class="rental-title-listing">
                    <h1>Profile Info</h1>
                </div>
                <div class="driver-upper-row">
                    <div class="verify-message-row mt-6">
                        <div class="verified" style="visibility: hidden;">
                            <h1>
                                Verified
                            </h1>
                            <img src="{{ asset('owner/images/verified.png') }}" alt="#.">
                        </div>
                        <div class="">
                            {{-- <a href="{{ route('driver.chats', $driver->id) }}" class="btn btn-primary">Message</a> --}}
                            <a href="{{ route('driver.chats', $owner->id) }}" class="btn btn-primary">Message</a>
                        </div>
                    </div>
                    <div class="driver-cards-row">
                        <div class="rating driver-card">
                            <div class="rating-title">
                                <h2>
                                    Rating
                                </h2>
                            </div>

                            <div class="rating-star">
                                {!! getStarsHtml($owner->id, 'owner') !!}
                            </div>

                        </div>
                        <div class="driver-card driver-card-profile">
                            <div class="driver-id text-center px-4">
                                <img src="{{ $owner->getProfilePic() }}" alt="#." class="mx-auto driver_dp">
                                <h1>
                                    {{ $owner->getFullName() }}
                                </h1>
                            </div>
                        </div>
                        <div class="driver-card">
                        </div>
                    </div>
                </div>

                <!-- Cars List -->
                <div class="rating-comments">
                    <div class="review-title">
                        <h1>
                            Cars List
                        </h1>
                    </div>
                    <div class="row align-items-center pb-4">
                        <div class="col-md-12">
                            <div class="listing">
                                @foreach ($listing->user->listings as $l)
                                    <div class="item car-item-card">
                                        <a href="{{ route('driver.book.get', ['slug' => $l->getSlug(), 'id' => $l->id]) }}"
                                            class="left profile-relative"
                                            style="background-image: url({{ $l->getImage() }});">
                                            <!-- <span class="miles">Unlimited Miles</span> -->
                                        </a>
                                        {{-- <img src="{{ $l->getImage() }}" style="width: 25%;" alt=""> --}}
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
                                                            {{ $l->address ?? '' }}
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
                                                            $avg = \App\Models\Review::where(
                                                                'owner_id',
                                                                $l->user->id,
                                                            )->avg('rating');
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
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Cars List -->

                <!-- RATING COMMENTS SECTION -->
                <div class="rating-comments">
                    <div class="review-title">
                        <h1>
                            Reviews
                        </h1>
                    </div>
                    <div class="row align-items-center pb-4">
                        <div class="col-md-12">
                            @foreach ($owner_review as $r)
                                <div class="fisrt-profile d-flex align-items-center mt-4">
                                    <img src="{{ $r->user->getProfilePic() }}" alt="#." class="review_dp">
                                    <div class="profiler-comment">
                                        <h1>
                                            {{ $r->user->getFullName() }} <span>{{ $r->getDate() }}</span>
                                            <div class="row rating_row">
                                                <svg width="61" height="10" viewBox="0 0 61 10" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M5.26316 8.03684L8.51579 10L7.65263 6.3L10.5263 3.81053L6.74211 3.48947L5.26316 0L3.78421 3.48947L0 3.81053L2.87368 6.3L2.01053 10L5.26316 8.03684Z"
                                                        fill="{{ $r->rating >= 1 ? '#FFD748' : '#E3E3E3' }}" />
                                                    <path
                                                        d="M17.7895 8.03684L21.0422 10L20.179 6.3L23.0527 3.81053L19.2685 3.48947L17.7895 0L16.3106 3.48947L12.5264 3.81053L15.4001 6.3L14.5369 10L17.7895 8.03684Z"
                                                        fill="{{ $r->rating >= 2 ? '#FFD748' : '#E3E3E3' }}" />
                                                    <path
                                                        d="M30.3159 8.03684L33.5685 10L32.7054 6.3L35.579 3.81053L31.7948 3.48947L30.3159 0L28.8369 3.48947L25.0527 3.81053L27.9264 6.3L27.0633 10L30.3159 8.03684Z"
                                                        fill="{{ $r->rating >= 3 ? '#FFD748' : '#E3E3E3' }}" />
                                                    <path
                                                        d="M42.8423 8.03684L46.0949 10L45.2317 6.3L48.1054 3.81053L44.3212 3.48947L42.8423 0L41.3633 3.48947L37.5791 3.81053L40.4528 6.3L39.5896 10L42.8423 8.03684Z"
                                                        fill="{{ $r->rating >= 4 ? '#FFD748' : '#E3E3E3' }}" /> />
                                                    <path
                                                        d="M55.3686 8.03684L58.6213 10L57.7581 6.3L60.6318 3.81053L56.8476 3.48947L55.3686 0L53.8897 3.48947L50.1055 3.81053L52.9792 6.3L52.116 10L55.3686 8.03684Z"
                                                        fill="{{ $r->rating >= 5 ? '#FFD748' : '#E3E3E3' }}" /> />

                                                </svg>
                                            </div>
                                            <p>
                                                {{ $r->listing->getFullName() ?? '' }}
                                            </p>
                                            <p>
                                                {{ $r->text ?? '' }}
                                            </p>

                                        </h1>
                                    </div>
                                </div>
                            @endforeach
                            {{-- {{$reviews->links()}} --}}
                        </div>
                    </div>
                </div>
                <!-- RATING COMMENTS SECTION -->
            </div>
        </div>


    </article>
@endsection
