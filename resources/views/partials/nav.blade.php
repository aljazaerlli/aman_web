<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header">
    <div class="am-container site-header__inner">
        <a class="brand" href="{{ url('/home') }}">
            <img src="{{ asset('images/ligo-96.png') }}" alt="" width="38" height="45">
            <span>Aman</span>
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Menu">
            <i class="ph ph-list" aria-hidden="true" style="font-size:22px"></i>
        </button>

        <nav class="nav" id="site-nav" aria-label="Main">
            <ul class="nav-links">
                <li><a href="{{ url('Therapists') }}" @if(request()->is('Therapists*', 'new-appointment*')) aria-current="page" @endif>Therapists</a></li>
                <li><a href="https://w5grdmzq44q.typeform.com/to/e8p1bkiC#email=xxxxx&user_id=xxxxx" target="_blank" rel="noopener">Check your symptoms</a></li>
                <li><a href="{{ url('faqs') }}" @if(request()->is('faqs')) aria-current="page" @endif>FAQs</a></li>
                <li><a href="{{ url('aboutus') }}" @if(request()->is('aboutus')) aria-current="page" @endif>About us</a></li>
                @auth('patient')
                <li><a href="{{ route('therapy-sessions.session') }}" @if(request()->is('therapy-sessions')) aria-current="page" @endif>My sessions</a></li>
                @endauth
            </ul>
            @auth('patient')
                <form action="{{ route('signout') }}" method="post">
                    @csrf
                    <button class="btn btn-outline" type="submit">Log out</button>
                </form>
            @else
                <a class="btn btn-primary" href="{{ url('/Auth/SignIn') }}">Log in / Sign up</a>
            @endauth
        </nav>
    </div>
</header>
<script>
(function () {
    var btn = document.querySelector('.nav-toggle'), nav = document.getElementById('site-nav');
    if (!btn || !nav) return;
    btn.addEventListener('click', function () {
        var open = nav.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && nav.classList.contains('is-open')) { nav.classList.remove('is-open'); btn.setAttribute('aria-expanded', 'false'); btn.focus(); }
    });
})();
</script>
