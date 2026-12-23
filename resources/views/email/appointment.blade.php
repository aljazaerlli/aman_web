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

        .appointment-details {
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

    <h1>Dear {{ $mailData['name'] }},</h1>

    <p>Thank you for booking your appointment with Aman Therapy.</p>

    <div class="appointment-details">
        <p><strong>Details of Your Appointment:</strong></p>

        <p><strong>Time & Date:</strong> {{ $mailData['time'] }}, {{ $mailData['date'] }}</p>
        <p><strong>With:</strong> {{ $mailData['expertName'] }}</p>
        <p><strong>Where:</strong> 1 Post Office, Damascus</p>
        <p><strong>Contact:</strong> +963-978025459</p>
        <p>Join the meeting:</p>
        <div style="margin-top: 20px;">
        <a href="{{ $mailData['joinUrl'] }}" style="display: inline-block; background-color: #286155; color: white; text-decoration: none; padding: 10px 20px; border-radius: 5px; display: inline-block;">Join Session</a>
    </div>
    </div>
  
</body>
</html>
