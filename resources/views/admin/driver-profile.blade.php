@extends('layouts.admin')


@section('content')
    <style>
        article {
            padding-left: 375px;
            padding-top: 108px;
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

        .btn-primary {
            background-color: #0d6efd;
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

        .listing-article .container-fluid {
            border: 1px solid #B3B6DA;
            border-radius: 18px;
            margin-top: 27px;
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
    <article class="listing-article">
        <div class="container-fluid pt-8">
            <div class="">
                <div class="rental-title-listing">
                    <h1>Profile Info</h1>
                </div>
                <div class="driver-upper-row">
                    <div class="verify-message-row mt-6">
                        <div class="verified">
                            <h1>
                                Verified
                            </h1>
                            <img src="{{ asset('owner/images/verified.png') }}" alt="#.">
                        </div>
                        <div class="">
                            <a href="{{ route('owner.chats', $driver->id) }}" class="btn btn-primary">Message</a><br>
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
                                {!! getStarsHtml($driver->id, 'driver') !!}
                            </div>

                        </div>
                        <div class="driver-card driver-card-profile">
                            <div class="driver-id text-center px-4">
                                <img src="{{ $driver->getProfilePic() }}" alt="#." class="mx-auto driver_dp">
                                <h1>
                                    {{ $driver->getFullName() }}
                                </h1>
                                <p>
                                    {{-- {{ $driver->email }} --}}
                                </p>
                                {{-- {{ $driver->getRatingHTML() }} --}}
                            </div>
                        </div>
                        <div class="driver-card">

                            <div class="vahicle">
                                <div class="rating-title">
                                    <h2>
                                        Numbers Of Car Rented
                                    </h2>
                                </div>
                                <div class="rating-star car-id">
                                    <img class="vahicle-img" src="{{ asset('owner/images/vehicle-car-profile-.png') }}"
                                        alt="#.">
                                    <span>
                                        {{ $driver->getRentedCarsCount() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- RATING COMMENTS SECTION -->
                <div class="rating-comments">
                    <div class="review-title">
                        <h1>
                            Reviews
                        </h1>
                    </div>
                    <div class="row align-items-center pb-4">
                        <div class="col-md-12">
                            @foreach ($driver_review as $r)
                                <div class="fisrt-profile d-flex align-items-center mt-4">
                                    <img src="{{ $r->user->getProfilePic() }}" alt="#." class="review_dp">
                                    {{-- <img src="" alt="#." class="review_dp"> --}}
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
                                                {{ $r->text ?? '' }}
                                            </p>

                                        </h1>
                                    </div>
                                </div>
                            @endforeach
                            {{-- {{ $reviews->links() }} --}}
                        </div>
                    </div>
                </div>

                {{-- Sub Write Review --}}
                @if (Auth::user()->role != 'admin')
                <div class="subsection write_review">
                    <div class="title_row">
                        <div class="title">
                            <label for="review">Write a Review<span class="reqstar"></span></label>
                        </div>
                    </div>
                    <div class="inner write_review">

                        <form action="{{ route('owner.review.create') }}" method="POST">
                            @csrf
                            <input type="hidden" name="driver_id" value="{{ $driver->id }}">
                            <div class="form-group full_width width-100-830 ">
                                <textarea name="review" id="review" class="form-control" cols="30" rows="4" required></textarea>
                            </div>

                            <div class="bottom_row width-100-830 ">
                                <div class="left profile-relative">
                                    <label>Give a rating<span class="reqstar"></span></label>
                                    <div class="rating rating-star-box">
                                    </div>
                                </div>
                                <div class="right profile-relative">
                                    <button type="submit" class="submit btn_review mt-4">Submit Review</button>
                                </div>
                            </div>


                        </form>


                    </div>
                </div>
                @endif
                
                <!-- RATING COMMENTS SECTION -->
            </div>
        </div>


    </article>
@endsection

<script>
    window.addEventListener('load', () => {
        $('.rating-star-box').starRating({
            starIconEmpty: 'fa fa-star',
            starIconFull: 'fa fa-star',
            starColorEmpty: 'lightgray',
            starColorFull: '#FFC107',
            starsSize: 2, // em
            stars: 5,
            showInfo: false,
        });
    })
</script>
