<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Therapy Sessions</title>
    <!-- Include Tajawal font from Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Tajawal', sans-serif; /* Use Tajawal font */
            background-color: #F1F0ED;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #286155;
            color: #F1F0ED;
            text-align: center;
            padding: 3px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        main {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .session-card {
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            background-color: #fff;
            transition: transform 0.3s;
        }

        .session-card:hover {
            transform: scale(1.02);
        }

        h2 {
            color: #286155;
            margin-bottom: 10px;
        }

        p {
            color: #666;
            margin-bottom: 5px;
        }

        .join-link {
            display: inline-block;
            padding: 10px 20px;
            background-color: #6D326D; /* Complementary color */
            color: #F1F0ED;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .join-link:hover {
            background-color: #4F244F; /* Darkened version of the complementary color */
        }

        .logout-btn {
            background-color: #F1F0ED;
            color: #286155;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s, color 0.3s;
        }

        .logout-btn:hover {
            background-color: #286155;
            color: #F1F0ED;
        }
    </style>
</head>
<body>

    <header>
        <h1>Therapy Sessions</h1>
        <form id="logoutForm" action="{{ route('signout') }}" method="POST">
    @csrf
</form>

<button class="logout-btn" onclick="document.getElementById('logoutForm').submit()">Logout</button>
    </header>

    <main>
    @foreach($bookings as $booking)
        <div class="session-card">
            <h2>Session {{ $loop->iteration }}</h2>
            <p>Therapist:  {{ $booking->expert->name }}</p>
            <p>Date: {{ $booking->date }}</p>
            <p>Time: {{ $booking->time }}</p>
            <a href="{{ $booking->join_url }}"  class="join-link">Join Session</a>
           
        </div>
        <br>

        @endforeach

        <!-- Add more session cards as needed -->

    </main>

  

@include('partials.lenis')
</body>
</html>
