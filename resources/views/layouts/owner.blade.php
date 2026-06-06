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

    {{-- Libraries --}}
    <link rel="stylesheet" href="{{ asset('css/awn.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <script type="text/javascript" src="https://code.jquery.com/jquery-1.11.0.min.js"></script>
    <script type="text/javascript" src="https://code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0/dist/css/bootstrap.min.css">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/bootstrap@5.0/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
    <script src="{{ asset('js/jquery_ui.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/jquery_ui.css') }}">
    

    <link rel="stylesheet" href="{{ asset('css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('css/slick-theme.css') }}">
    <script src="{{ asset('js/slick.min.js') }}"></script>


    {{-- Local --}}
    <link rel="stylesheet" href="{{ asset('owner/css/style.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('owner/css/privacy.css') }}"> --}}
    <link rel="stylesheet" href="{{ asset('owner/css/responsiveness.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    <script src="{{ asset('js/jquery.star-rating.js') }}"></script>


    <script>
        window.addEventListener('load', ()=>{
            {{ tm_notifiers($errors) }}
        });
    </script>
    
</head>

<body>



    @include('partials.owner.topbar')
    @include('partials.owner.sidebar')
    @yield('content')



    <div class="footer">
        <div class="icons">
            <a href="#" class="current">
                <img src="{{ asset('owner/images/car.png')}}" alt="car" class="static-img">
                <img src="{{ asset('owner/images/car-hover.png')}}" alt="car" class="img-hvr">
            </a>
            <a href="#">
                <img src="{{ asset('owner/images/Group.png')}}" alt="car" class="static-img">
                <img src="{{ asset('owner/images/listing-hover.png')}}" alt="car" class="img-hvr">
            </a>
            <a href="#">
                <img src="{{ asset('owner/images/Group 1000005477.png')}}" alt="car" class="static-img">
                <img src="{{ asset('owner/images/dollar.png')}}" alt="car" class="img-hvr">
            </a>
            <a href="#">
                <img src="{{ asset('owner/images/aside-wallet.png')}}" alt="car" class="static-img">
                <img src="{{ asset('owner/images/wallet-hover.png')}}" alt="car" class="img-hvr">
            </a>
            <a href="#">
                <img src="{{ asset('owner/images/list.png')}}" alt="car" class="static-img">
                <img src="{{ asset('owner/images/hover-list.png')}}" alt="car" class="img-hvr">
            </a>
        </div>
    </div>

    <!-- SIDEBAR NAV END -->

{{--     <script src="{{ asset("owner/js/jquery.min.js")}}"></script>

    <script src="{{ asset("owner/vendor/bootstrap/js/bootstrap.bundle.js")}}"></script>

    <script src="{{ asset("owner/js/main.js")}}"></script>

    --}}
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script>
        // Slick
        $('.tm_carousel').slick({dots:true,arrows:false});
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
            fetch('{{ route('online.ping') }}');
        }
        window.onload = ()=>{
            // Sending Online Ping to server
            setInterval(online_ping, 5000);
        }
        function getBase64(file) {
            return new Promise((resolve, reject) => {
              const reader = new FileReader();
              reader.readAsDataURL(file);
              reader.onload = () => resolve(reader.result);
              reader.onerror = error => reject(error);
          });
        }
    </script>
</body>
</html>