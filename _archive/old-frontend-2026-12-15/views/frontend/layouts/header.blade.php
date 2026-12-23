<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="/css1/navbar.css">
        <link href="https://fonts.googleapis.com/css?family=Tajawal:200,300,regular,500,700,800,900" rel="stylesheet" />
    </head>
    <body>
        <nav class="navbar-one flex">
            <div class="left flex">
                <div class="twitter social-icons">
                    <i class="fab fa-twitter" aria-hidden="true"></i>
                </div>
                <div class="facebook  social-icons">
                    <i class="fab fa-facebook" aria-hidden="true"></i>
                </div>
                <div class="instagram social-icons">
                    <i class="fab fa-instagram" aria-hidden="true"></i>
                </div>
            </div>
            <div class="right-flex">
            <div class="Login">
            <span><a href="{{ url('/Auth/SignIn') }}">Login/Signup</a></span>
            </div>
            </div>
        </nav>
        <nav class="navbar-second flex">
            <div class="Logo">
                <img src="/images/ligo.png" alt="aman logo">
            </div>
            <ul class="flex">
                <li>
                    <a href="{{ url('Therapists') }}">meet our experts</a>
                </li>
                <li>
                    <a href="{{ url('https://w5grdmzq44q.typeform.com/to/e8p1bkiC#email=xxxxx&user_id=xxxxx') }}">check your symptoms</a>
                </li>
                <li class="dropdown">
                    <a href="{{ url("#") }}">More</a>
                    <!-- Dropdown content for the "More" section -->
                    <div class="dropdown-content">
                        <a href="{{ url('faqs') }}">FAQs</a>
                        <a href="{{ url('aboutus') }}">About us</a>
                        @auth('patient')
                        <a href="{{ route('therapy-sessions.session') }}">Sessions</a>
                        @endauth
                        <a href="{{ url("#") }}">Contact us</a>
                    </div>
                    </li>
                <li>
                    <a href="{{ url("#") }}">EN</a>
                </li>
            </ul>
        </nav>