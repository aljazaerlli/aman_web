<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('public/js/app.js') }}"defer></script>

   <!--for datepicker-->
      <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
       <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"defer></script>
      
    <!--for datepicker-->

        
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<!-- Include Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css1/experts.css') }}" rel="stylesheet">
    <link href="{{ asset('css1/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    
   
    

 <link rel="stylesheet" href="{{asset('public/template/dist/css/theme.min.css')}}">
  
</head>
<body>
<div id="app">
    <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
        <div class="container">
            <a style="color: #000; font-weight: bold;" class="navbar-brand" href="{{ url('/') }}">
                Aman
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <!-- Left Side Of Navbar -->
                <ul class="navbar-nav mr-auto">

                </ul>

                <!-- Right Side Of Navbar -->
                <ul class="navbar-nav ml-auto">
                    <!-- Authentication Links -->
                    
                            <li class="nav-item">
                                <a href="{{ url('user-profile') }}" class="nav-link" >Profile</a>
                            </li>
                       
                            <li class="nav-item">
                                <a href="{{ url('dashboard') }}" class="nav-link">My Sessions</a>
                            
                            

                            <li class="nav-item dropdown">
    <a style="color: #000; font-size:16px; font-weight: bold;" id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
        <span class="caret"></span>
    </a>

    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
        <!-- Other dropdown items go here -->

        <a class="dropdown-item" href="{{ route('signin') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Logout
        </a>

        <form id="logout-form" action="{{ route('signout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
</li>
                   
                            <li class="nav-item">
                                <a style="color: #fff; font-size:16px; font-weight: bold;" class="nav-link" href="{{ url('/Auth/SignIn') }}">Register</a>
                            </li>
                     
                </ul>
            </div>
        </div>
    </nav>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4 class="text-center">Therapist Information</h4>
                    <br>
                    <img src="{{ asset($expert->image) }}" width="100px" style="border-radius: 50%;">
                    
                    <p class="lead"> Name: {{ ucfirst($expert->name) }}</p>
                    <p class="lead"> Degree: {{ $expert->education }}</p>
                    <p class="lead"> Specialization:  {{ implode(', ', $expert->specialization) }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            @foreach($errors->all() as $error)
                <div class="alert alert-danger">{{ $error }}</div>
            @endforeach

            @if(Session::has('message'))
                <div class="alert alert-success">
                    {{ Session::get('message') }}
                </div>
            @endif

            @if(Session::has('errmessage'))
                <div class="alert alert-danger">
                    {{ Session::get('errmessage') }}
                </div>
            @endif
                <br>
            <form action="{{ route('booking.appointment') }}" method="post" id="bookingForm">
    @csrf
    @auth('patient')
        @foreach($availableDates as $date)
            <div class="card">
                <div class="card-header">{{ $date }}</div>
                <div class="card-body">
                    <div class="row">
                    @foreach ($times[$date] as $appointmentId => $appointmentTimes)
                    @foreach ($appointmentTimes as $time)
                        <div class="col-md-4">
                            <label class="btn btn-outline-secondary custom-label">
                                <input type="radio" name="time" value="{{ $time->time }}" class="custom-radio">
                                <span>{{ $time->time }}</span>
                            </label>
                            <input type="hidden" name="expertId" value="{{ $expertId }}">
                            <input type="hidden" name="date" value="{{ $date }}">
                            <input type="hidden" name="appointmentId" value="{{ $appointmentId }}">
                        </div>
                            @endforeach
                        @endforeach
                        @if ($fullyBooked[$date][$appointmentId])
                    <div class="col-md-12 text-center">
                        <p class="text-danger font-weight-bold">Fully Booked</p>
                    </div>
                @endif
                    </div>
                </div>
            </div>
        @endforeach

        <div class="card-footer">
        <button type="button" class="btn btn-success" style="width: 100%;" data-toggle="modal" data-target="#paymentModal">Book Appointment</button>
        <div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentModalLabel">Choose Payment Method</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <label for="payment_method">Payment Method:</label>
                <select id="payment_method" name="payment_method" required>
                    <option value="paypal">PayPal</option>
                    <!-- Add other payment options as needed -->
                </select>
            </div>
            <!-- Move the hidden input outside of modal-body -->
            <input type="hidden" name="payment_method" id="payment_method_input" value="paypal">
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="processPayment()" style="background-color: #286155;">Proceed to Payment</button>
            </div>
        </div>
    </div>
</div>
    </div>
</div>
</div>
        </div>
    @else
        <p>Please login to make an appointment</p>
        <a href="/Auth/SignUp">Register</a>
        <a href="/Auth/SignIn">Login</a>
    @endauth

</form>

    </div>
</div>

<script>
    function initiatePayment() {
        // Get the selected payment method
        var paymentMethod = document.getElementById('payment_method').value;

        // Perform actions based on the selected payment method
        switch (paymentMethod) {
            case 'paypal':
                // Add any specific logic for PayPal, such as opening the PayPal modal
                $('#paymentModal').modal('show');
                break;
            // Add other cases for different payment methods as needed
            default:
                alert('Invalid payment method');
                break;
        }
    }

    function processPayment() {
        // Get the selected payment method
        var paymentMethod = document.getElementById('payment_method').value;

        // Add logic to handle the payment processing, e.g., submit the form with the payment method
        // You can include the payment method in your form data if needed
        document.getElementById('bookingForm').submit();
    }
</script>
</body>
</html>
