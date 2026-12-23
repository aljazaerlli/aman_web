@extends('frontend.home.main_site')
@section('title', 'About us')

@section('cssfile')
    <link rel="stylesheet" href="{{ asset('css/pages/about.css') }}">
@endsection

@section('jsfile')
    {{-- After sending (or a validation error), bring the form back into view --}}
    <script>
        (function () {
            var flag = document.querySelector('.ab-form .notice, .ab-form .error');
            if (!flag) return;
            var target = document.getElementById('contact');
            requestAnimationFrame(function () {
                if (window.lenis) window.lenis.scrollTo(target, { immediate: true, offset: -80 });
                else target.scrollIntoView();
                var bad = document.querySelector('.ab-form [aria-invalid="true"]');
                if (bad) bad.focus({ preventScroll: true });
            });
        })();
    </script>
@endsection

@section('content')

    {{-- Our story --}}
    <section class="am-container ab-story">
        <div class="ab-story__text">
            <h1>About us</h1>
            <p class="ab-story__sub">Discover our team's story</p>
            <p>Welcome to Aman, an online therapy platform dedicated to providing mental health services to Arabic speakers.</p>
            <p>In the Syrian Arab Republic, mental health has long been overlooked, and many people are unable to access the care they need because of distance, cost, or fear of being judged.</p>
            <aside class="ab-stat" aria-label="Mental health in Syria">
                <p class="ab-stat__num">1 in 3</p>
                <p class="ab-stat__text">people in Syria deal with mental health challenges, according to studies. Most have never been able to seek help.</p>
            </aside>
            <p>Our mission is to close this gap by connecting people with qualified, bilingual therapists in a way that is convenient, confidential and culturally sensitive. Our team speaks your language and understands your culture, because we have lived in Syria our entire lives.</p>
        </div>
        <figure class="ab-story__photo">
            <img src="{{ asset('images/handi.jpg') }}" alt="A therapist holding a patient's hands for encouragement" width="508" height="338">
        </figure>
    </section>

    {{-- Why therapy --}}
    <section class="ab-why" aria-labelledby="why-therapy-title">
        <div class="am-container ab-why__grid">
            <div class="ab-why__text">
                <h2 id="why-therapy-title">Why therapy?</h2>
                <p>Therapy gives people the chance to take control of their lives, heal from past trauma, receive support and grow. It can help us reach our full potential and become the best version of ourselves.</p>
                <p>Therapy uses psychology to find practical solutions to personal and social problems, and to keep learning about ourselves and others. Aman also aims to raise public awareness and appreciation of psychology as a profession.</p>
            </div>
            <ul class="ab-why__cards">
                <li><img src="{{ asset('images/mntal clarity.png') }}" alt="Behavioral adjustment" width="177" height="223" loading="lazy"></li>
                <li><img src="{{ asset('images/mntal clarity2.png') }}" alt="Mental clarity" width="177" height="223" loading="lazy"></li>
                <li><img src="{{ asset('images/mntal clarity3.png') }}" alt="Emotional healing" width="177" height="223" loading="lazy"></li>
            </ul>
        </div>
    </section>

    {{-- Join / work with us --}}
    <section class="am-container ab-join">
        <p>Whether you are looking for support or would like to join our team of therapists, Aman is the right place for you.</p>
        <a class="btn btn-primary" href="{{ url('Therapists') }}">Meet the therapists</a>
    </section>

    {{-- Contact (same form and route as before) --}}
    <section class="ab-contact" id="contact" aria-labelledby="contact-title">
        <div class="am-container ab-contact__grid">
            <div class="ab-contact__intro">
                <h2 id="contact-title">Contact us</h2>
                <p>Questions about Aman, a session, or joining our team? Send us a message and we will reply by email.</p>
                <p class="muted"><i class="ph ph-lock-simple" aria-hidden="true"></i> Please don't share medical details in this form.</p>
            </div>

            <form class="card ab-form" action="{{ route('contactUs.sendEmail') }}#contact" method="post" novalidate>
                @csrf
                @if(session('message'))
                    <p class="notice" role="status">{{ session('message') }}</p>
                @endif

                <div class="field">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                    @error('name')<p class="error" id="name-error">Please enter your name.</p>@enderror
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email')<p class="error" id="email-error">Please enter a valid email address.</p>@enderror
                </div>

                <div class="field">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="5" required @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
                    @error('message')<p class="error" id="message-error">Please write a message.</p>@enderror
                </div>

                <button class="btn btn-primary btn-block" type="submit">Send message</button>
            </form>
        </div>
    </section>

@endsection
