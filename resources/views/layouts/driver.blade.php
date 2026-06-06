<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title . ' | ' : '' }}{{ config('app.name', 'Clutch') }}</title>

    <script src="{{ asset('js/awn.js') }}"></script>
    <script>
        var on_load = [];
        var notifier = new AWN({})
    </script>
    <link rel="stylesheet" href="{{ asset('css/awn.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script type="text/javascript" src="https://code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

    {{-- <link rel="stylesheet" href="{{ asset("vendor/bootstrap/css/bootstrap.css")}}">
	<script src="{{asset("vendor/bootstrap/js/bootstrap.bundle.js")}}"></script>
	--}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js">
    </script>

    <link rel="stylesheet" href="{{ asset('css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('css/slick-theme') }}.css">
    <script src="{{ asset('js/slick.min.js') }}"></script>
    {{-- <link rel="stylesheet" href="{{ asset('css/ah_style.css') }}"> --}}
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsiveness.css') }}">
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    <script src="{{ asset('js/jquery.star-rating.js') }}"></script>

    <script>
        window.addEventListener('load', () => {
            {{ tm_notifiers($errors) }}
        });
    </script>
</head>

<body>
    <div id="main-container" class="main-container">

        @if (request()->path() == 'driver/dashboard')
            @include('partials.driver.topsearchbar')
        @else
            @include('partials.driver.topbar')
        @endif
        @include('partials.driver.sidebar')
        @yield('content')
    </div>

    <!-- {{-- Google maps --}} -->
    <!-- {{-- Google maps --}} -->
    {{-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAiD6pS0roHdY0sfb1BDif4QAf5vKUcsAg=&callback=initMap"
        async defer></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script>
        // Slick
        $('.tm_carousel').slick({
            dots: true,
            arrows: false
        });
        $('.tm_sync_slider').slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: false,
            fade: true,
            asNavFor: '.tm_sync_nav',
        });
        $('.tm_sync_nav').slick({
            slidesToShow: 3,
            slidesToScroll: 1,
            dots: true,
            // centerMode: true,
            focusOnSelect: true,
            asNavFor: '.tm_sync_slider',
        });

        function online_ping() {
            // ignore this
        }
        window.onload = () => {
            // Sending Online Ping to server
            setInterval(online_ping, 5000);
        }
    </script>
</body>

</html>
