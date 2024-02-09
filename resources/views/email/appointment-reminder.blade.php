
<!DOCTYPE html>
<html>
<head>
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
    <title>Appointment Reminder</title>
</head>
<body>
    <h1>Hello {{ $booking->patient->name }},</h1>
    <div class="appointment-details">
    <p>This is a reminder for your upcoming appointment with {{  $booking->expert->name }}.</p>
    
    <p>Date: {{ $booking['date'] }}</p>
    <p>Time: {{ $booking['time'] }}</p>

    <p>Thank you for choosing our services. If you have any questions or need to reschedule, please contact us.</p>

    <p>Best regards,<br></p>
    </div>
</body>
</html>
