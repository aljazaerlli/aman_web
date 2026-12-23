<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="/css1/patient_nav.css">
        <link href="https://fonts.googleapis.com/css?family=Tajawal:200,300,regular,500,700,800,900" rel="stylesheet" />
    </head>
    <body>
      
        <nav class="navbar-second flex">
            <div class="Logo">
                <img src="/images/ligo.png" alt="aman logo">
            </div>
            <ul class="flex">
                <li>
                    <a href="{{ url("#") }}">My bookings</a>
                </li>
                <li>
                    <a href="{{ url("#") }}">Therapists</a>
                </li>
                <li class="dropdown">
                <a class="dropdown-item" href="{{ route('signin') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Logout
        </a>

        <form id="logout-form" action="{{ route('signout') }}" method="POST" >
            @csrf
        </form>
                    <!-- Dropdown content for the "More" section -->
                    <div class="dropdown-content">
                        <a href="{{ url('faqs') }}">FAQs</a>
                        <a href="{{ url('aboutus') }}">About us</a>
                        <a href="{{ url("#") }}">Contact us</a>
                    </div>
                    </li>
                <li>
                    <a href="{{ url("#") }}">EN</a>
                </li>
            </ul>
        </nav>