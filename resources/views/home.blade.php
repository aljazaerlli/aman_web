@extends('frontend.home.main_site')
@section('title', 'Online therapy for the Syrian Republic')

@section('cssfile')
    <link rel="stylesheet" href="{{ asset('css/pages/home.css') }}">
    {{-- Start loading the hero photo right away (smaller file on phones) --}}
    <link rel="preload" as="image" href="{{ asset('images/idk-900.jpg') }}" media="(max-width: 760px)">
    <link rel="preload" as="image" href="{{ asset('images/idk-1600.jpg') }}" media="(min-width: 761px)">
@endsection

@section('jsfile')
    {{-- Live chat (tawk.to) --}}
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
        (function () {
            var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/656b4fedff45ca7d478633ab/1hglj0fdt';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>

    {{-- Experts carousel: the round arrows move one card at a time --}}
    <script>
        (function () {
            var track = document.querySelector('.home-carousel__track');
            if (!track) return;
            var prev = document.querySelector('.home-carousel__arrow--prev'),
                next = document.querySelector('.home-carousel__arrow--next');
            var dir = document.documentElement.dir === 'rtl' ? -1 : 1;
            function step() { var c = track.querySelector('.home-carousel__card'); return c ? c.offsetWidth + 16 : 280; }
            function update() {
                var max = track.scrollWidth - track.clientWidth - 2, x = Math.abs(track.scrollLeft);
                prev.disabled = x <= 2;
                next.disabled = x >= max;
            }
            prev.addEventListener('click', function () { track.scrollBy({ left: -step() * dir }); });
            next.addEventListener('click', function () { track.scrollBy({ left: step() * dir }); });
            track.addEventListener('scroll', update, { passive: true });
            window.addEventListener('resize', update);
            update();
        })();
    </script>
@endsection

@section('content')

    {{-- Hero --}}
    <section class="home-hero">
        <div class="am-container home-hero__inner">
            <span class="home-hero__eyebrow">Online therapy for the Syrian Republic</span>
            <h1>Book an appointment within 24 hours.</h1>
            <p class="home-hero__sub">Choose from 50+ bilingual experts. Every session is 100% confidential and judgment-free.</p>
            <div class="home-hero__actions">
                <a class="btn btn-primary" href="{{ url('Therapists') }}">Meet the therapists</a>
                <a class="btn btn-light" href="https://w5grdmzq44q.typeform.com/to/e8p1bkiC#email=xxxxx&user_id=xxxxx" target="_blank" rel="noopener">Check your symptoms</a>
            </div>
        </div>
    </section>

    {{-- Why Aman --}}
    <section class="home-why" aria-labelledby="why-title">
        <div class="am-container home-why__intro">
            <h2 id="why-title">Why Aman?</h2>
            <p class="lead">We designed Aman for the Syrian Republic. We know the culture and we understand the stigma.</p>
            <p class="home-why__tagline">Spend less time explaining and more time speaking up.</p>
        </div>

        <div class="home-why__band">
            <ul class="am-container home-why__cards">
                <li><img src="{{ asset('images/confiedentality.png') }}" alt="Confidentiality: your conversations are 100% encrypted, no one can see them" loading="lazy" width="254" height="254"></li>
                <li><img src="{{ asset('images/convienience.png') }}" alt="Convenience" loading="lazy" width="254" height="254"></li>
                <li><img src="{{ asset('images/care.png') }}" alt="Care" loading="lazy" width="254" height="254"></li>
            </ul>
        </div>
    </section>

    {{-- How it works --}}
    <section class="section home-steps" aria-labelledby="steps-title">
        <div class="am-container">
            <h2 id="steps-title">Start your therapy in 3 easy steps</h2>
            <ol class="home-steps__list">
                <li class="home-steps__item">
                    <img class="home-steps__icon" src="{{ asset('icons/search.png') }}" alt="">
                    <h3>1. Find an expert</h3>
                    <p>Choose your expert from 50+ qualified, bilingual professionals.</p>
                </li>
                <li class="home-steps__item">
                    <img class="home-steps__icon" src="{{ asset('icons/callendar.png') }}" alt="">
                    <h3>2. Book an appointment</h3>
                    <p>Select the date and time that work best for your schedule.</p>
                </li>
                <li class="home-steps__item">
                    <img class="home-steps__icon" src="{{ asset('icons/users_icon.png') }}" alt="">
                    <h3>3. Join your session</h3>
                    <p>Use your laptop or tablet for the best experience.</p>
                </li>
            </ol>
        </div>
    </section>

    {{-- Experts carousel (original Aman design) --}}
    @if(isset($experts) && $experts->count())
    <section class="home-carousel" aria-labelledby="experts-title">
        <div class="home-carousel__wrapper">
            <h2 id="experts-title">Meet Our Qualified Experts</h2>
            <p>Over 50 Arabic and English-speaking experts with therapy and counseling expertise</p>

            <div class="home-carousel__stage">
                <button class="home-carousel__arrow home-carousel__arrow--prev" type="button" aria-label="Previous experts">
                    <i class="ph ph-caret-left" aria-hidden="true"></i>
                </button>

                <ul class="home-carousel__track">
                    @foreach($experts as $expert)
                    <li class="home-carousel__card">
                        <a href="{{ route('create.appointment', ['expertId' => $expert->id]) }}">
                            <span class="home-carousel__img"><img src="{{ asset($expert->image) }}" alt="" loading="lazy"></span>
                            <span class="home-carousel__name">{{ $expert->name }}</span>
                            <span class="home-carousel__role">Therapist</span>
                        </a>
                    </li>
                    @endforeach
                </ul>

                <button class="home-carousel__arrow home-carousel__arrow--next" type="button" aria-label="Next experts">
                    <i class="ph ph-caret-right" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </section>
    @endif

    {{-- Closing (original brown band) --}}
    <section class="section home-closing">
        <div class="am-container">
            <i class="ph ph-heart home-closing__heart" aria-hidden="true"></i>
            <h2>Different stories, positive results.</h2>
            <a class="btn home-closing__btn" href="{{ url('Therapists') }}">Meet the therapists</a>
        </div>
    </section>

@endsection
