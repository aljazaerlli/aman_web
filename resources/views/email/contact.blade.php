<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #F1F0ED;
            color: #286155;
            padding: 20px;
        }

        h1 {
            color: #286155;
        }

        p {
            margin-bottom: 10px;
        }

        .container {
            background-color: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }

        img {
            max-width: 7%;
            height: auto;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <img src="{{ asset('images/ligo.png') }}" alt="Aman Therapy Logo">

    <h1>New message</h1>

    <p>Always remember to be kind to our patients.</p>

    <div class="container">
        <p><strong>Details of the Submitted Form:</strong></p>

        <p><strong>Name:</strong> {{ $data['name'] }}</p>
        <p><strong>Email:</strong> {{ $data['email'] }}</p>
        <p><strong>Message:</strong> {{ $data['message'] }}</p>
    </div>
</body>
</html>
 <!-- <div class="contact-form">
    <div class="container">
        <h2>Contact Us</h2>

        @if(session('message'))
            <p>{{ session('message') }}</p>
        @endif

       
        <form action="{{ url('/contact') }}" method="post">
            @csrf

            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>

            <label for="message">Message:</label>
            <textarea id="message" name="message" required>{{ old('message') }}</textarea>

            <button type="submit">Submit</button>
        </form>
    </div>
</div>

</body>
</html> -->