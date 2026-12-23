@extends('admin.layouts.master')

@php
    $today = now()->toDateString();
    $isAdmin = auth('admin')->check();
    $expertUser = auth('expert')->user();

    if ($isAdmin) {
        $stats = [
            ['label' => 'Patients', 'value' => \App\Models\Patient::count(),  'icon' => 'ph-users',          'href' => route('patients')],
            ['label' => 'Experts',  'value' => \App\Models\Expert::count(),   'icon' => 'ph-users-three',    'href' => route('Expert.index')],
            ['label' => 'Bookings', 'value' => \App\Models\Booking::count(),  'icon' => 'ph-calendar-check', 'href' => route('all.bookings')],
            ['label' => 'Admins',   'value' => \App\Models\Admin::count(),    'icon' => 'ph-shield-check',   'href' => route('admin.index')],
        ];
        $upcoming = \App\Models\Booking::with(['patient', 'expert'])
            ->where('date', '>=', $today)->orderBy('date')->orderBy('time')->take(6)->get();
    } elseif ($expertUser) {
        $myAppointments = \App\Models\Appointment::where('expert_id', $expertUser->id)->where('date', '>=', $today)->pluck('id');
        $stats = [
            ['label' => 'Upcoming sessions', 'value' => \App\Models\Booking::where('expert_id', $expertUser->id)->where('date', '>=', $today)->count(), 'icon' => 'ph-calendar-check', 'href' => route('patient_booking')],
            ['label' => 'Open times',        'value' => \App\Models\Time::whereIn('appointment_id', $myAppointments)->where('status', 0)->count(),  'icon' => 'ph-clock',          'href' => route('Appointment.index')],
            ['label' => 'All sessions',      'value' => \App\Models\Booking::where('expert_id', $expertUser->id)->count(),                            'icon' => 'ph-users',          'href' => route('patient_booking')],
        ];
        $upcoming = \App\Models\Booking::with(['patient', 'expert'])
            ->where('expert_id', $expertUser->id)->where('date', '>=', $today)->orderBy('date')->orderBy('time')->take(6)->get();
    } else {
        $stats = [];
        $upcoming = collect();
    }
@endphp

@section('content')
<div class="container-fluid">
    <h1 class="adm-title">Overview</h1>
    <p class="adm-sub">{{ now()->format('l, j F Y') }}</p>

    <ul class="adm-stats">
        @foreach($stats as $stat)
            <li>
                <a class="adm-stat" href="{{ $stat['href'] }}">
                    <span>
                        <p class="adm-stat__label">{{ $stat['label'] }}</p>
                        <p class="adm-stat__value">{{ $stat['value'] }}</p>
                    </span>
                    <span class="adm-stat__icon"><i class="ph {{ $stat['icon'] }}" aria-hidden="true"></i></span>
                </a>
            </li>
        @endforeach
    </ul>

    <section class="card adm-panel" aria-labelledby="upcoming-title">
        <div class="card-header">
            <h2 id="upcoming-title">Upcoming sessions</h2>
            @if($isAdmin)
                <a href="{{ route('all.bookings') }}">See all bookings</a>
            @elseif($expertUser)
                <a href="{{ route('patient_booking') }}">See all my bookings</a>
            @endif
        </div>
        <div class="card-body p-0">
            @if($upcoming->isEmpty())
                <p class="adm-empty"><i class="ph ph-calendar-blank" aria-hidden="true"></i>No upcoming sessions yet.</p>
            @else
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Date</th>
                                <th scope="col">Time</th>
                                <th scope="col">Patient</th>
                                @if($isAdmin)<th scope="col">Expert</th>@endif
                                <th scope="col">Meeting</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($upcoming as $booking)
                                <tr>
                                    <td>{{ \Illuminate\Support\Carbon::parse($booking->date)->format('D, j M Y') }}</td>
                                    <td>{{ \App\Models\Time::label($booking->time) }}</td>
                                    <td class="adm-name">{{ optional($booking->patient)->name ?? 'Unknown' }}</td>
                                    @if($isAdmin)<td class="adm-name">{{ optional($booking->expert)->name ?? 'Unknown' }}</td>@endif
                                    <td>
                                        @if($booking->zoom_meeting_link)
                                            <a href="{{ $booking->zoom_meeting_link }}" target="_blank" rel="noopener">Open link</a>
                                        @else
                                            <span class="text-muted">Not set</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
