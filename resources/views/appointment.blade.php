@extends('frontend.home.main_site')
@section('title', ucwords($expert->name))

@section('cssfile')
    <link rel="stylesheet" href="{{ asset('css/pages/expert.css') }}">
@endsection

@php

    $languages = collect(explode(',', (string) $expert->speaks))->map(fn ($l) => ucfirst(trim($l)))->filter()->implode(', ');
    $firstName = ucfirst(strtok(trim(preg_replace('/^dr\.?\s*/i', '', $expert->name)), ' '));
    $price = rtrim(rtrim(number_format((float) $expert->rate, 2), '0'), '.');

    // Only today and future dates can be booked; past dates are hidden.
    $today = \Illuminate\Support\Carbon::today()->toDateString();
    $upcoming = collect($availableDates)->filter(fn ($d) => $d >= $today)->sort()->values();
    $isPatient = auth('patient')->check();
@endphp

@section('jsfile')
    @if($isPatient && $upcoming->count())
    <script>
        (function () {
            var form = document.getElementById('bookingForm');
            var dateInput = document.getElementById('booking-date');
            var apptInput = document.getElementById('booking-appointment');
            var summary = document.getElementById('booking-summary');
            var submit = document.getElementById('booking-submit');

            form.addEventListener('change', function (e) {
                if (e.target.name !== 'time') return;
                // Send the date and appointment that belong to the chosen time.
                dateInput.value = e.target.dataset.date;
                apptInput.value = e.target.dataset.appointment;
                summary.textContent = e.target.dataset.label + ' at ' + e.target.dataset.timeLabel;
                submit.disabled = false;
            });
            form.addEventListener('submit', function (e) {
                if (!form.querySelector('input[name="time"]:checked')) { e.preventDefault(); }
                else { submit.disabled = true; submit.textContent = 'Opening PayPal…'; }
            });
        })();
    </script>
    @endif
@endsection

@section('content')
<div class="am-container ex">

    <a class="ex-back" href="{{ route('experts.list') }}"><i class="ph ph-arrow-left" aria-hidden="true"></i> All therapists</a>

    {{-- Messages from the booking flow --}}
    @foreach($errors->all() as $error)
        <p class="notice notice--error ex-notice" role="alert">{{ $error }}</p>
    @endforeach
    @if(Session::has('message'))<p class="notice ex-notice" role="status">{{ Session::get('message') }}</p>@endif
    @if(Session::has('errmessage'))<p class="notice notice--error ex-notice" role="alert">{{ Session::get('errmessage') }}</p>@endif
    @if(Session::has('error'))<p class="notice notice--error ex-notice" role="alert">{{ Session::get('error') }}</p>@endif

    <div class="ex-layout">

        {{-- Profile --}}
        <article class="ex-profile">
            <header class="ex-head">
                <img class="ex-photo" src="{{ asset($expert->image) }}" alt="Photo of {{ $expert->name }}">
                <div class="ex-head__text">
                    <h1>{{ $expert->name }}</h1>
                    @if($expert->education)<p class="ex-edu">{{ ucfirst($expert->education) }}</p>@endif
                    <ul class="ex-facts">
                        <li><i class="ph ph-briefcase" aria-hidden="true"></i> {{ $expert->years_of_experience }} years of experience</li>
                        @if($languages)<li><i class="ph ph-translate" aria-hidden="true"></i> {{ $languages }}</li>@endif
                        <li><i class="ph ph-video-camera" aria-hidden="true"></i> Online video sessions</li>
                    </ul>
                </div>
            </header>

            <section class="ex-section" aria-labelledby="about-title">
                <h2 id="about-title">About me</h2>
                @if(trim((string) $expert->about_me) !== '')
                    <p class="ex-about">{{ $expert->about_me }}</p>
                @else
                    <p class="muted">{{ $firstName }} hasn't written an introduction yet.</p>
                @endif
            </section>

            <section class="ex-section" aria-labelledby="topics-title">
                <h2 id="topics-title">I can help with</h2>
                <div class="ex-tags">
                    @foreach($expert->specialization as $specialty)
                        <span class="tag">{{ $specialty }}</span>
                    @endforeach
                </div>
            </section>
        </article>

        {{-- Booking --}}
        <aside class="ex-book card" aria-labelledby="book-title">
            <h2 id="book-title">Book a session</h2>
            <p class="ex-price">${{ $price }} <span>per session</span></p>

            @if(!$isPatient)
                <div class="ex-gate">
                    <i class="ph ph-lock-simple" aria-hidden="true"></i>
                    <p>Log in or create an account to see {{ $firstName }}'s open times and book a session.</p>
                    <a class="btn btn-primary btn-block" href="{{ route('signin') }}">Log in / Sign up</a>
                </div>

            @elseif($upcoming->isEmpty())
                <div class="ex-gate">
                    <i class="ph ph-calendar-x" aria-hidden="true"></i>
                    <p>{{ $firstName }} has no open times right now. Please check again soon, or choose another therapist.</p>
                    <a class="btn btn-outline btn-block" href="{{ route('experts.list') }}">See other therapists</a>
                </div>

            @else
                <form action="{{ route('booking.appointment') }}" method="post" id="bookingForm">
                    @csrf
                    <input type="hidden" name="expertId" value="{{ $expertId }}">
                    <input type="hidden" name="date" id="booking-date" value="">
                    <input type="hidden" name="appointmentId" id="booking-appointment" value="">
                    <input type="hidden" name="payment_method" value="paypal">

                    <fieldset class="ex-slots">
                        <legend>Choose a time</legend>
                        @foreach($upcoming as $date)
                            @php $label = \Illuminate\Support\Carbon::parse($date)->format('l, j F'); @endphp
                            <div class="ex-day">
                                <p class="ex-day__label">{{ $label }}</p>
                                @php $any = false; @endphp
                                <div class="ex-day__times">
                                    @foreach($times[$date] as $appointmentId => $appointmentTimes)
                                        @foreach($appointmentTimes as $time)
                                            @php $any = true; @endphp
                                            <label class="ex-time">
                                                <input type="radio" name="time" value="{{ $time->time }}"
                                                       data-date="{{ $date }}" data-appointment="{{ $appointmentId }}" data-label="{{ $label }}" data-time-label="{{ \App\Models\Time::label($time->time) }}">
                                                <span>{{ \App\Models\Time::label($time->time) }}</span>
                                            </label>
                                        @endforeach
                                    @endforeach
                                </div>
                                @unless($any)<p class="ex-day__full">Fully booked</p>@endunless
                            </div>
                        @endforeach
                    </fieldset>

                    <div class="ex-summary">
                        <p class="ex-summary__line"><span class="muted">Your session:</span> <strong id="booking-summary" aria-live="polite">No time chosen yet</strong></p>
                        <button class="btn btn-primary btn-block" type="submit" id="booking-submit" disabled>Continue to payment</button>
                        <p class="ex-summary__note"><i class="ph ph-shield-check" aria-hidden="true"></i> You'll pay ${{ $price }} securely with PayPal.</p>
                    </div>
                </form>
            @endif
        </aside>

    </div>
</div>
@endsection
