@php
    // Marks the menu link for the page you are on.
    $is = fn (...$patterns) => request()->routeIs(...$patterns) ? 'active' : '';
@endphp
<div class="page-wrap">
    <div class="app-sidebar colored">
        <div class="sidebar-header">
            <a class="header-brand adm-brand" href="{{ url('/dashboard') }}">
                <img src="{{ asset('images/ligo-96.png') }}" alt="" width="30" height="35">
                <span>Aman</span>
            </a>
            <button type="button" class="nav-toggle" aria-label="Collapse menu"><i data-toggle="expanded" class="ik ik-toggle-right toggle-icon"></i></button>
            <button id="sidebarClose" class="nav-close" aria-label="Close menu"><i class="ik ik-x"></i></button>
        </div>

        <div class="sidebar-content">
            <div class="nav-container">
                <nav id="main-menu-navigation" class="navigation-main" aria-label="Dashboard">
                    <div class="nav-item {{ $is('dashboard') }}">
                        <a href="{{ url('/dashboard') }}"><i class="ph ph-squares-four" aria-hidden="true"></i><span>Overview</span></a>
                    </div>

                    @auth('admin')
                    <div class="nav-lavel">Experts</div>
                    <div class="nav-item {{ $is('Expert.index', 'Expert.edit', 'Expert.show') }}">
                        <a href="{{ route('Expert.index') }}"><i class="ph ph-users-three" aria-hidden="true"></i><span>All experts</span></a>
                    </div>
                    <div class="nav-item {{ $is('Expert.create') }}">
                        <a href="{{ route('Expert.create') }}"><i class="ph ph-user-plus" aria-hidden="true"></i><span>Add expert</span></a>
                    </div>

                    <div class="nav-lavel">Patients</div>
                    <div class="nav-item {{ $is('patients') }}">
                        <a href="{{ route('patients') }}"><i class="ph ph-users" aria-hidden="true"></i><span>All patients</span></a>
                    </div>
                    <div class="nav-item {{ $is('patient') }}">
                        <a href="{{ route('patient') }}"><i class="ph ph-calendar-check" aria-hidden="true"></i><span>Bookings</span></a>
                    </div>
                    <div class="nav-item {{ $is('all.bookings') }}">
                        <a href="{{ route('all.bookings') }}"><i class="ph ph-clock-counter-clockwise" aria-hidden="true"></i><span>All-time bookings</span></a>
                    </div>

                    <div class="nav-lavel">Money</div>
                    <div class="nav-item {{ $is('Payment.*') }}">
                        <a href="{{ route('Payment.index') }}"><i class="ph ph-credit-card" aria-hidden="true"></i><span>Payments</span></a>
                    </div>

                    <div class="nav-lavel">Team</div>
                    <div class="nav-item {{ $is('admin.index') }}">
                        <a href="{{ route('admin.index') }}"><i class="ph ph-shield-check" aria-hidden="true"></i><span>All admins</span></a>
                    </div>
                    <div class="nav-item {{ $is('admin.create') }}">
                        <a href="{{ route('admin.create') }}"><i class="ph ph-user-circle-plus" aria-hidden="true"></i><span>Add admin</span></a>
                    </div>
                    @endauth

                    @auth('expert')
                    <div class="nav-lavel">My work</div>
                    <div class="nav-item {{ $is('Appointment.index') }}">
                        <a href="{{ route('Appointment.index') }}"><i class="ph ph-calendar-dots" aria-hidden="true"></i><span>My appointments</span></a>
                    </div>
                    <div class="nav-item {{ $is('Appointment.create') }}">
                        <a href="{{ route('Appointment.create') }}"><i class="ph ph-calendar-plus" aria-hidden="true"></i><span>Add open times</span></a>
                    </div>
                    <div class="nav-item {{ $is('patient_booking') }}">
                        <a href="{{ route('patient_booking') }}"><i class="ph ph-users" aria-hidden="true"></i><span>Patient bookings</span></a>
                    </div>
                    @endauth
                </nav>
            </div>
        </div>
    </div>
