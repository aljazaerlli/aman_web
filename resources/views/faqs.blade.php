@extends('frontend.home.main_site')
@section('title', 'Faqs')

@section('cssfile')
<link rel="stylesheet" href="/css1/faqs.css">
        <link rel="stylesheet" href="/css1/footer.css">
        @endsection    

        @section('jsfile')
   
        <script src="{{ asset('/app.js') }}" defer></script>
        @endsection  

        @section('content')
        <section>
            <h2 class="title">Frequently asked questions</h2>
            <div class="faq">
                <div class="question">
                    <h3>Why Aman?</h3>
                    <svg width="15" height="10" viewBox="0 0 42 25">
                        <path d="M3 3L21 21L39 3" stroke="black" stroke-width="7" stroke-linecap="round" />
                    </svg>
                </div>
                <div class="answer">
                    <p>"At Aman, we're more than just a platform – we're a team deeply passionate about mental health. Our mission is to bring compassionate, affordable mental health care to Arabic speakers everywhere. We understand that everyone's journey is unique, and we're here to connect you with caring, bilingual therapists. Your well-being is at the heart of what we do, ensuring a secure and confidential space for you to thrive."</p>
                </div>
            </div>
            <div class="faq">
                <div class="question">
                    <h3>what can i expect from therapy?</h3>
                    <svg width="15" height="10" viewBox="0 0 42 25">
                        <path d="M3 3L21 21L39 3" stroke="black" stroke-width="7" stroke-linecap="round" />
                    </svg>
                </div>
                <div class="answer">
                    <p>Counseling or therapy is a professional relationship between a certified therapist and you. In life, it can be difficult to see beyond our own limitations. Counseling provides an outside perspective and helps you to find solutions to improve your daily life from an unbiased, non-judgmental, and professional perspective. </p>
                </div>
            </div>
            <div class="faq">
                <div class="question">
                    <h3>Do i need therapy or consulting?</h3>
                    <svg width="15" height="10" viewBox="0 0 42 25">
                        <path d="M3 3L21 21L39 3" stroke="black" stroke-width="7" stroke-linecap="round" />
                    </svg>
                </div>
                <div class="answer">
                    <p>Anyone can benefit from therapy or counseling. Think of it as a tool-kit for life. Whether you struggle managing relationships, moods like anxiety, or difficult situations when life gets stressful, therapy and counseling can help you learn about what you’re feeling, why you’re feeling it, and how to navigate through it. </p>
                </div>
            </div>
            <div class="faq">
                <div class="question">
                    <h3>how will i communicate with my clinical?</h3>
                    <svg width="15" height="10" viewBox="0 0 42 25">
                        <path d="M3 3L21 21L39 3" stroke="black" stroke-width="7" stroke-linecap="round" />
                    </svg>
                </div>
                <div class="answer">
                    <p>"With Aman, you can connect with your clinician seamlessly through video calls. For every session, you have the option to engage in a secure and confidential video call with your clinician using your phone, tablet, or computer. Enjoy the convenience of receiving the help you're looking for from the comfort of your home."</p>
                </div>
            </div>
            <div class="faq">
                <div class="question">
                    <h3>what to do if i am unhappy with my clinical?</h3>
                    <svg width="15" height="10" viewBox="0 0 42 25">
                        <path d="M3 3L21 21L39 3" stroke="black" stroke-width="7" stroke-linecap="round" />
                    </svg>
                </div>
                <div class="answer">
                    <p>Our clinicians have different specialties and approaches. If at any point you feel that your initial choice of clinician is not a good fit, then simply schedule a consultation with another clinician until you find the person best suited to your needs.</p>
                </div>
            </div>
        </section>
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
                <h2>Useful Links</h2>
                <br>
                <ul>
                    <li>
                        <a href="{{ url('aboutus') }}">About us</a>
                    </li>
                    <li>
                        <a href="{{ url('aboutus') }}">Contact us</a>
                    </li>
                    <li>
                        <a href="{{ url('Therapists') }}">Experts</a>
                    </li>
                    <li>
                        <a href="faq.html">Frequently Asked Questions</a>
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