<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title . ' | ' : '' }}{{ config('app.name', 'Clutch') }}</title>

    <!-- Libraries -->
    <link rel="stylesheet" href="{{ asset('css/awn.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        crossorigin="anonymous">

    <script src="{{ asset('js/awn.js') }}"></script>
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Local --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script>
        var on_load = [];
        var notifier = new AWN({})
        window.addEventListener('load', () => {
            {{ tm_notifiers($errors) }}
        });
    </script>
</head>

<body>
    <div class="wrapper">
        @yield('content')
    </div>
    {{-- Local --}}
    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>
