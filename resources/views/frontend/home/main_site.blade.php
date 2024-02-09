<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <!-- Include CSS files -->
    @yield('cssfile')
<!-- Include js files -->
    @yield('jsfile')
</head>
<body>
    <!-- Header Section -->
    @include('frontend.layouts.header')

    <!-- Content Section -->
    @yield('content')

    <!-- Footer Section -->
   
    <!-- Include JavaScript files -->
    @yield('jsfile')
</body>
</html>
