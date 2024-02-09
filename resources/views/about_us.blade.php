@extends('frontend.home.main_site')
@section('title', 'About us')

@section('cssfile')
<link rel="stylesheet" href="css1/about.css">
    <link rel="stylesheet" href="/css1/footer.css">
    <link href="https://fonts.googleapis.com/css?family=Tajawal:200,300,regular,500,700,800,900" rel="stylesheet" />
    @endsection  



@section('content')


    <!-- end of navigation bar -->

    <div class="about-us">
        <div class="container">
            <div class="row-col-3">
                <div class="ok">
                    <h2>About Us</h2>
                    <h3>Discover Our Teams Story</h3>
                    <p>Welcome to AMAN
                        The premier online therapy platform dedicated to providing mental health services to Arabic speakers.
                        We recognize that in the Syrian Arab Republic, mental health has been overlooked and many individuals
                         are unable to access the care they need. Studies show that at least one in three people in Syria deal with 
                        mental health challenges, but have been unable to seek help due to remoteness, inaccessibility, or fear of being cast out.
                        
                        Our mission is to bridge this gap and connect people to qualified, bilingual therapists in a convenient, confidential, and culturally
                        sensitive manner. Our team speaks your language and understands your culture, having lived in Syria our entire lives. 
                        We are passionate about making a difference in our community and strive to provide a safe and supportive environment for
                        those seeking mental health support.
                        
                        Whether you are seeking help or interested in joining our team of therapists, AMAN is the right destination for you.</p>
                    </div>
                    <div class="banner">
                        <img src="/images/handi.jpg">
                    </div>
                
            </div>
        </div>
    </div>
    <div class="wrap">
        <div class="text-content">
        <h2>Why Therapy ?</h2>
        <p>Therapy provides individuals with an opportunity  to take control of their lives, heal from past traumas, receive support,
                 and>foster personal growth.
                    It has the potential to enable us to reach our full potential and become the best possible versions of ourselves.</p>
                    <br>
                    <p>therapy leverages psychology to create practical solutions for societal and personal issues,
                        while also facilitating ongoing learning about oneself and others.
                        Aman aims to not only assist individuals, but also promote greater public
                        awareness and appreciation of psychology as a professional discipline.
                        
                        </p>
            </div>
            <div class="clarit">
                <img class="img1" src="/images/mntal clarity.png" alt="">
            </div>
            <div class="clarit">
                <img class="img2" src="/images/mntal clarity2.png" alt="">
            </div>
            <div class="img3" class="clarit">
                <img src="/images/mntal clarity3.png" alt="">
            </div>


    </div>
   
    <div class="contact-form">
        <div class="container">
            <h2>Contact Us</h2>
            <!-- Your contact form HTML goes here -->
            <form action="{{ route('contactUs.sendEmail') }}" method="post">
    @csrf
                <!-- Add your form fields here -->
                <label for="name">Name:</label>
                <input type="text" id="name" name="name">

                <label for="email">Email:</label>
                <input type="email" id="email" name="email">

                <label for="message">Message:</label>
                <textarea id="message" name="message"></textarea>

                <button type="submit">Submit</button>
            </form>
        </div>
    </div>
    @include('frontend.layouts.footer');

    @endsection
