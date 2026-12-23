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

        .welcome-message {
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

    <h1>Welcome to Aman Therapy, {{ $user['name'] }}!</h1>

    <div class="welcome-message">
        <p>We're delighted to have you join our community dedicated to mental well-being and personal growth.</p>

        <p>At Aman Therapy, we strive to provide a supportive and nurturing environment where you can explore your thoughts and feelings, and embark on a journey towards a happier and healthier life.</p>

        <p>Should you have any questions or need assistance, feel free to reach out to our team. We're here to support you every step of the way.</p>

        <p>Once again, welcome aboard!</p>
    </div>
</body>
</html>
