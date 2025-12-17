<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    @yield('meta-data')

    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> @yield('page-title') </title>

    <!-- csrf token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="robots" content="index, follow">

    <meta name="keywords" content="Best hosting website">

    <x-meta-data.facebook />

    <x-meta-data.twitter />

    <link rel="apple-touch-icon" href="{{ asset('images/logo-red.webp') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('images/logo.png') }}">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/logos/favicon.ico') }}" type="image/x-icon">

    <link rel="manifest" href="{{ url('/manifest.json') }}">

    @vite(['resources/css/app.css'])

    <x-integration.head-scripts />
</head>

<body>

    <div class="grid grid-cols-2">
        <div></div>

        <div>
            {{ $slot }}
        </div>
    </div>


    @vite(['resources/js/app.js'])

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.min.js"></script>

    <!-- Slick Slider JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    @stack('scripts')
</body>

</html>
