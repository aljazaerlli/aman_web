{{--
    Time slot checkboxes for the expert forms (add open times / edit times).
    Built from App\Models\Time::slots(), so every value is "HH:MM" and passes validation.
    Pass $selected (array of "HH:MM") to pre-tick slots, and $booked to lock booked ones.
--}}
@php
    $selected = $selected ?? [];
    $booked = $booked ?? [];
    $groups = [
        'Morning'               => array_filter(\App\Models\Time::slots(), fn ($v) => $v < '12:00', ARRAY_FILTER_USE_KEY),
        'Afternoon and evening' => array_filter(\App\Models\Time::slots(), fn ($v) => $v >= '12:00', ARRAY_FILTER_USE_KEY),
    ];
@endphp

@foreach($groups as $title => $slots)
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>{{ $title }}</span>
            <label class="mb-0 adm-checkall">
                <input type="checkbox" data-check-all> Select all
            </label>
        </div>
        <div class="card-body">
            <div class="adm-slots">
                @foreach($slots as $value => $label)
                    @php $isBooked = in_array($value, $booked, true); @endphp
                    <label class="adm-slot {{ $isBooked ? 'is-booked' : '' }}">
                        <input type="checkbox" name="time[]" value="{{ $value }}"
                               @checked(in_array($value, $selected, true) || $isBooked)
                               @if($isBooked) onclick="return false" aria-describedby="booked-note" @endif>
                        <span>{{ $label }}</span>
                        @if($isBooked)<small>booked</small>@endif
                    </label>
                @endforeach
            </div>
        </div>
    </div>
@endforeach

@once
    <script>
        // "Select all" ticks only the slots in its own card (booked slots stay as they are).
        document.addEventListener('change', function (e) {
            if (!e.target.matches('[data-check-all]')) return;
            e.target.closest('.card').querySelectorAll('.adm-slot:not(.is-booked) input[name="time[]"]')
                .forEach(function (box) { box.checked = e.target.checked; });
        });
    </script>
@endonce
