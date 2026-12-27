<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aman') | Aman</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/regular/style.css">
    <link rel="stylesheet" href="{{ asset('css/aman.css') }}">
    <link rel="icon" href="{{ asset('images/ligo-96.png') }}" type="image/png">
    {{-- Calm motion (reveals on scroll). In <head> so nothing flashes first. --}}
    <script src="{{ asset('js/motion.js') }}"></script>
    <!-- Page-specific CSS (loads after the shared styles) -->
    @yield('cssfile')
</head>
<body>
    @include('partials.nav')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.footer')

    <!-- Page-specific JavaScript -->
    @yield('jsfile')
    @include('partials.lenis')
</body>
</html>
