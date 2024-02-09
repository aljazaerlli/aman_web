<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Call</title>
    <!-- Include Tajawal font from Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Tajawal', sans-serif; /* Use Tajawal font */
            background-color: #ecf0f1; /* Muted beige background */
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .video-container {
            background-color: #fff; /* White content background */
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 80%;
            max-width: 800px;
            position: relative;
        }

        #zoom-iframe {
            width: 100%;
            height: 100%;
            border: 0;
        }

        .end-call-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #e74c3c; /* Red button */
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s, color 0.3s;
        }

        .end-call-btn:hover {
            background-color: #c0392b; /* Darkened version of the red button */
        }
    </style>
</head>
<body>

    <div class="video-container">
        <iframe id="zoom-iframe" src="https://your-zoom-embed-url" allow="microphone; camera" allowfullscreen></iframe>
        <button class="end-call-btn" onclick="endCall()">End Call</button>
    </div>

    <script>
        function endCall() {
            // Add logic to end the Zoom call
            alert('End call functionality will be added here.');
        }
    </script>

</body>
</html>
