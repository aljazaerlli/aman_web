
@extends('frontend.home.main_site')
@section('title', 'Home')

@section('cssfile')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="/css1/home/home.css">
        <link rel="stylesheet" href="/css1/footer.css">
 @endsection       
@section('jsfile')
<script type="text/javascript">
    var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
    (function(){
    var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
    s1.async=true;
    s1.src='https://embed.tawk.to/656b4fedff45ca7d478633ab/1hglj0fdt';
    s1.charset='UTF-8';
    s1.setAttribute('crossorigin','*');
    s0.parentNode.insertBefore(s1,s0);
    })();
    </script>
    <script src="{{ asset('/script.js') }}" defer></script>
@endsection



<!-- main content -->
@section('content')
     
        <!-- hero section -->
        <div class="banner">
            <div class="container">
                <div class="banner-content">
                    <span>Online Therapy for syrian Republic</span>
                    <h1>Book An Appointment Within 24 Hours. <br> Choose From 50+ Bilingual Experts. </h1>
                    <button class="btn-start">Start now</button>
                    <br>
                    <p>Aman is 100% confidential and judgment-free</p>
                </div>
            </div>
        </div>
       
        <div class="images-conatiner">
            <h1>Why Aman?</h1>
            <h2>We designed Aman for the Syrian Republic. We know the culture and we understand the stigma</h2>
            <h3>spend less time explaining and more time speaking up.</h3>
        </div>
        <!-- just images -->
        <div class="images-conatiner1">
            
            <div class="img3">
                <img src="/images/confiedentality.png" alt="Confidentiality">
            </div>
            <div class="img3">
                <img src="/images/convienience.png" alt="convienience">
            </div>
            <div class="img3">
                <img src="/images/care.png" alt="care">
            </div>
        </div>
        <div class="btn-container">
            <a href="{{ url('Therapists') }}">
                <button class="btn-meet">Meet the Experts</button>
            </a>
        </div>
       
        <!--feature box  -->
        <div class="feature-setion">
            <div class="container">
                <div class="start-text">Start your therapy in 3 easy steps</div>
                <div class="features-inner">
                    <div class="features-box">
                        <div class="icon">
                            <img src="/icons/search.png" alt="search-bar">
                        </div>
                        <h1>1. Find an expert</h1>
                        <p>choose your expert from 50+ qualified, bilingual professionals.</p>
                    </div>
                    <div class="features-box">
                        <div class="icon">
                            <img src="/icons/callendar.png" alt="">
                        </div>
                        <h1>2. Book appointment</h1>
                        <p>select the date and time that work best for your schedule.</p>
                    </div>
                    <div class="features-box">
                        <div class="icon">
                            <img src="/icons/users_icon.png" alt="">
                        </div>
                        <h1>3. Join session</h1>
                        <p>use your laptop or tablet for best experience.</p>
                    </div>
                </div>
            </div>
        </div>
         <!--doctors cards -->
         <div class="whole-wrapper">
            <div class="wrapper">
                <h1>Meet Our Qualified Experts</h1>
                <p>Over 50 Arabic and English-speaking experts with therapy and counseling expertise</p>
                <i id="left" class="fa-solid fa-angle-left"></i>
                <ul class="carousel">
                    <li class="card1">
                        <div class="img">
                            <img src="/images/aman_logo.jpeg" alt="img">
                        </div>
                        <h2>mohammed </h2>
                        <p>therpaist</p>
                    </li>
                    <li class="card1">
                        <div class="img">
                            <img src="/images/fahad.png" alt="img">
                        </div>
                        <h2>fahad alaiban</h2>
                        <p>therpaist</p>
                    </li>
                    <li class="card1">
                        <div class="img">
                            <img src="/images/aman_logo.jpeg"" alt="img">
                        </div>
                        <h2>dr</h2>
                        <p>therpaist</p>
                    </li>
                    <li class="card1">
                        <div class="img">
                            <img src="/images/aman_logo.jpeg" alt="img">
                        </div>
                        <h2>dr</h2>
                        <p>therpaist</p>
                    </li>
                    <li class="card1">
                        <div class="img">
                            <img src="/images/aman_logo.jpeg" alt="img">
                        </div>
                        <h2>dr</h2>
                        <p>therpaist</p>
                    </li>
                  
                      
                </ul>
                <i id="right" class="fa-solid fa-angle-right"></i>
            </div>
        </div>
        <div class="conatiner-clients">
            <div class="client-img">
            <img src="/images/love clint.png" alt="our clients">
            </div>
            </div>
        <footer class="footer" id="footer">
            <div class="social-media">
                <h2>Follow us on social media</h2>
                <!-- Add your social media icons or links here -->
            </div>
            <div class="connect-amman">
                <h2>About us</h2>
                <br>
                <p>Aman connects you with qualified, bilingual experts from Syria and the Middle East through secure video therapy sessions.</p>
            </div>
            <div class="quick-links">
                <h2>useful Links</h2>
                <br>
                <ul>
                    <li>
                        <a href="{{ url('') }}">About us</a>
                    </li>
                    <li>
                        <a href="{{ url('aboutus') }}">Contact us</a>
                    </li>
                    <li>
                        <a href="{{ url('Therapists') }}">Experts</a>
                    </li>
                    <li>
                        <a href="{{ url('faqs') }}">Frequently Asked Questions</a>
                    </li>
                </ul>
            </div>
            <div class="copyright">
                <p>&copy; 2023 Aman. All Rights Reserved.</p>
            </div>
            <div class="logo-footer">
                <img src="/images/ligo.png" alt="footer logo">
            </div>
        </footer>
        @endsection

    