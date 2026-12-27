@php
    // Who is signed in to the dashboard (admins and experts share it).
    $dashUser = auth('admin')->user() ?? auth('expert')->user();
    $dashRole = auth('admin')->check() ? ucfirst(auth('admin')->user()->role ?? 'admin') : (auth('expert')->check() ? 'Expert' : '');
@endphp
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Aman dashboard</title>
        <link rel="icon" href="{{ asset('images/ligo-96.png') }}" type="image/png">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

        {{-- Template (layout grid, sidebar behaviour, forms, tables) --}}
        <link rel="stylesheet" href="{{ asset('template/plugins/bootstrap/dist/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('template/plugins/ionicons/dist/css/ionicons.min.css') }}">
        <link rel="stylesheet" href="{{ asset('template/plugins/icon-kit/dist/css/iconkit.min.css') }}">
        <link rel="stylesheet" href="{{ asset('template/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}">
        <link rel="stylesheet" href="{{ asset('template/dist/css/theme.min.css') }}">

        {{-- Aman look on top of the template --}}
        <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/regular/style.css">
        <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    </head>

    <body>
        <div class="wrapper">
            <header class="header-top" header-theme="light">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="top-menu d-flex align-items-center">
                            <button type="button" class="btn-icon mobile-nav-toggle d-lg-none" aria-label="Open menu"><span></span></button>
                            @if($dashUser)
                                <p class="adm-hello adm-hide-sm">Welcome back, <span>{{ ucfirst($dashUser->name) }}</span></p>
                            @endif
                        </div>
                        <div class="top-menu d-flex align-items-center adm-actions">
                            <a class="adm-site-link" href="{{ url('/home') }}" target="_blank" rel="noopener" aria-label="View website (opens in a new tab)">
                                <i class="ph ph-arrow-square-out" aria-hidden="true"></i> <span class="adm-hide-sm">View website</span>
                            </a>
                            @if($dashUser)
                                <span class="adm-user">
                                    <img src="{{ asset('template/img/user.jpg') }}" alt="">
                                    <span class="adm-hide-sm"><strong>{{ $dashUser->name }}</strong><small>{{ $dashRole }}</small></span>
                                </span>
                                <form action="{{ route('signout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-secondary" type="submit">Log out</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </header>
