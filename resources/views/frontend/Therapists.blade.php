@extends('frontend.home.main_site')
@section('title', 'Therapists')

@section('cssfile')
    <link rel="stylesheet" href="{{ asset('css/pages/therapists.css') }}">
@endsection

@php
    $query = trim((string) request('q', ''));
    // Every specialty across the listed experts, for the filter buttons.
    $specialties = $experts
        ->flatMap(fn ($e) => $e->specialization)
        ->map(fn ($s) => mb_strtolower(trim($s)))
        ->filter()->unique()->sort()->values();
@endphp

@section('jsfile')
    {{-- Specialty filter: shows only the cards that list the chosen topic --}}
    <script>
        (function () {
            var chips = document.querySelectorAll('.tp-chip');
            var cards = document.querySelectorAll('.tp-card');
            var count = document.getElementById('tp-count');
            var empty = document.getElementById('tp-filter-empty');
            if (!chips.length) return;

            function apply(topic) {
                var shown = 0;
                cards.forEach(function (card) {
                    var list = (card.dataset.specialties || '').split('|');
                    var match = !topic || list.indexOf(topic) !== -1;
                    card.hidden = !match;
                    if (match) shown++;
                });
                chips.forEach(function (c) { c.setAttribute('aria-pressed', c.dataset.topic === topic ? 'true' : 'false'); });
                count.textContent = shown + (shown === 1 ? ' therapist' : ' therapists');
                empty.hidden = shown !== 0;
            }
            chips.forEach(function (chip) {
                chip.addEventListener('click', function () { apply(chip.dataset.topic); });
            });
        })();
    </script>
@endsection

@section('content')
<div class="am-container tp">

    <header class="tp-head">
        <h1>Talk to Arab therapists online, from anywhere, at any time.</h1>
        <p class="lead">Our bilingual experts help with anxiety, depression, stress and burnout, panic attacks, addiction, trauma and more. Every conversation is 100% confidential and judgment-free.</p>
    </header>

    {{-- Search (server side, same ?q= as before) --}}
    <form class="tp-search" action="{{ route('experts.list') }}" method="get" role="search">
        <label class="visually-hidden" for="tp-q">Search therapists by name or condition</label>
        <i class="ph ph-magnifying-glass tp-search__icon" aria-hidden="true"></i>
        <input class="input tp-search__input" id="tp-q" name="q" type="search" value="{{ $query }}" placeholder="Search by name or condition">
        <button class="btn btn-primary" type="submit">Search</button>
    </form>

    @if($specialties->count() > 1)
    <div class="tp-filters" role="group" aria-label="Filter by topic">
        <button class="tp-chip" type="button" data-topic="" aria-pressed="true">All</button>
        @foreach($specialties as $topic)
            <button class="tp-chip" type="button" data-topic="{{ $topic }}" aria-pressed="false">{{ $topic }}</button>
        @endforeach
    </div>
    @endif

    <div class="tp-status">
        <p id="tp-count" aria-live="polite">{{ $experts->count() }} {{ $experts->count() === 1 ? 'therapist' : 'therapists' }}</p>
        @if($query !== '')
            <p>Results for “{{ $query }}” · <a href="{{ route('experts.list') }}">Clear search</a></p>
        @endif
    </div>

    @if($experts->count())
    <ul class="tp-grid">
        @foreach($experts as $expert)
        @php
            $languages = collect(explode(',', (string) $expert->speaks))->map(fn ($l) => ucfirst(trim($l)))->filter()->implode(', ');
            $topics = collect($expert->specialization)->map(fn ($s) => mb_strtolower(trim($s)))->implode('|');
            $hasTimes = $expert->appointments->where('date', '>=', now()->toDateString())->count() > 0;
        @endphp
        <li class="card tp-card" data-specialties="{{ $topics }}">
            <img class="tp-card__photo" src="{{ asset($expert->image) }}" alt="" loading="lazy">
            <div class="tp-card__body">
                <h2 class="tp-card__name">{{ $expert->name }}</h2>
                <p class="tp-card__meta">
                    <span><i class="ph ph-briefcase" aria-hidden="true"></i> {{ $expert->years_of_experience }} years of experience</span>
                    @if($languages)<span><i class="ph ph-translate" aria-hidden="true"></i> {{ $languages }}</span>@endif
                </p>
                <div class="tp-card__tags">
                    @foreach($expert->specialization as $specialty)
                        <span class="tag">{{ $specialty }}</span>
                    @endforeach
                </div>
            </div>
            <div class="tp-card__foot">
                <div>
                    <p class="tp-card__price">${{ rtrim(rtrim(number_format((float) $expert->rate, 2), '0'), '.') }} <span>per session</span></p>
                    @if($hasTimes)
                        <p class="tp-card__avail is-open"><i class="ph ph-calendar-check" aria-hidden="true"></i> Open times available</p>
                    @else
                        <p class="tp-card__avail"><i class="ph ph-calendar-x" aria-hidden="true"></i> No open times right now</p>
                    @endif
                </div>
                <a class="btn {{ $hasTimes ? 'btn-primary' : 'btn-outline' }}" href="{{ route('create.appointment', ['expertId' => $expert->id]) }}">
                    {{ $hasTimes ? 'Book a session' : 'View profile' }}<span class="visually-hidden"> with {{ $expert->name }}</span>
                </a>
            </div>
        </li>
        @endforeach
    </ul>

    <div class="tp-empty" id="tp-filter-empty" hidden>
        <i class="ph ph-users-three" aria-hidden="true"></i>
        <h2>No therapists for this topic yet</h2>
        <p>Choose another topic, or see everyone.</p>
        <button class="btn btn-outline" type="button" onclick="document.querySelector('.tp-chip[data-topic=&quot;&quot;]').click()">Show all therapists</button>
    </div>
    @else
    <div class="tp-empty">
        <i class="ph ph-magnifying-glass" aria-hidden="true"></i>
        <h2>No therapists match “{{ $query }}”</h2>
        <p>Try a different name or condition, for example anxiety or trauma.</p>
        <a class="btn btn-outline" href="{{ route('experts.list') }}">Show all therapists</a>
    </div>
    @endif

</div>
@endsection
