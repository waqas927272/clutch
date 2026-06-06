<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- <!-- SEO meta tags -->
    @seo --}}
    <meta http-equiv="x-content-type-options" content="nosniff">
    <!-- Google Analytics (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-GZNXT34G6S"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-GZNXT34G6S');
    </script>
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-NKHPD2QP');
    </script>
    <!-- End Google Tag Manager -->

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Libraries -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

    <link rel="stylesheet" href="{{ asset('css/awn.css') }}">
    <script src="{{ asset('js/awn.js') }}"></script>

    {{-- Stylesheets --}}
    <link rel="stylesheet" href="{{ asset('css/home_styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home_resp.css') }}">

    <!-- Scripts -->
    <script>
        var notifier = new AWN({})
    </script>

    <script>
        window.addEventListener('load', () => {
            {{ tm_notifiers($errors) }}
        });
    </script>

    <link href='https://fonts.googleapis.com/css?family=Inter' rel='stylesheet'>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
        rel="stylesheet">
    <style>
        body * {
            font-family: Inter, Roboto, system-ui, sans-serif !important;
        }
        h1, h1 *{
            font-family: Museo,Roboto,system-ui,sans-serif !important;
        }
    </style>
</head>

<body
    class="page-static {{ isset($page_title) ? 'page-' . $page_title : '' }} {{ isset($body_classes) ? implode(' ', $body_classes) : '' }}">
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NKHPD2QP" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    @if (!in_array('homepage_nav', @$body_classes ?? []))
        <section class="section_nav">
            <div class="wrapper">
                <nav class="nav">
                    {{ static_main_nav() }}
                </nav>
            </div>
        </section>
    @endif

    @yield('content')

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            $('.tm_slider').slick({
                infinite: true,
                slidesToShow: 2,
                slidesToScroll: 1,
                responsive: [{
                    breakpoint: 950,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                    }
                }, ]
            });
            tm_setup_accordions();

        });

        function tm_setup_accordions() {
            var plus = `
            <svg class="plus" width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"> <g clip-path="url(#clip0_1411_7747)"> <path fill-rule="evenodd" clip-rule="evenodd" d="M20.5 10C20.5 10.5523 20.0523 11 19.5 11H1.5C0.947715 11 0.5 10.5523 0.5 10C0.5 9.44772 0.947715 9 1.5 9H19.5C20.0523 9 20.5 9.44772 20.5 10Z" fill="#666666"/> <path fill-rule="evenodd" clip-rule="evenodd" d="M10.5 20C9.94771 20 9.5 19.5523 9.5 19L9.5 1C9.5 0.447715 9.94772 0 10.5 0C11.0523 0 11.5 0.447716 11.5 1L11.5 19C11.5 19.5523 11.0523 20 10.5 20Z" fill="#666666"/> </g> <defs> <clipPath id="clip0_1411_7747"> <rect width="20" height="20" fill="white" transform="translate(0.5)"/> </clipPath> </defs> </svg>
            `;
            var minus = `
            <svg class="minus" width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"> <g clip-path="url(#clip0_1411_7739)"> <path fill-rule="evenodd" clip-rule="evenodd" d="M20.5 10C20.5 10.5523 20.0523 11 19.5 11H1.5C0.947715 11 0.5 10.5523 0.5 10C0.5 9.44772 0.947715 9 1.5 9H19.5C20.0523 9 20.5 9.44772 20.5 10Z" fill="#666666"/> </g> <defs> <clipPath id="clip0_1411_7739"> <rect x="0.5" width="20" height="20" fill="white"/> </clipPath> </defs> </svg>
            `;
            var accordion_icons = `<div class="accordion_icons">${plus} ${minus}</div>`;

            for (let i of document.querySelectorAll('.tm_accordion')) {
                for (let entry of i.children) {
                    entry.querySelector('.question').innerHTML += accordion_icons;
                    entry.onclick = () => {
                        update_accordion(entry);
                    }
                }
            }
        }

        function update_accordion(acc) {
            var expanded = acc.classList.contains('expanded');
            for (let i of acc.parentElement.children) {
                console.log(i);
                i.classList.remove('expanded');
            }
            if (!expanded) {
                acc.classList.add('expanded');
            }
        }
    </script>
</body>

</html>
