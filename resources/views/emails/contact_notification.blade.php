<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us Request</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #333;
        }
        p {
            margin-bottom: 10px;
        }
        strong {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <p>Dear <b>Admin,</b><br></p>
        <p>You have a new message from ShuleSoft Contact us page:</p>
        <p><strong>Message from:</strong> {{ $name }}</p>
        <p><strong>Email:</strong> {{ $email }}</p>
        <p><strong>Phone:</strong> {{ $phone }}</p>
        <p><strong>Message:</strong></p>
        <p>{{ $note }}</p>
        <p>Regards,</p><br>
        <p>ShuleSoft Support Team<br>
            Block 11, Bima Road Mikocheni B<br>
            https://www.shulesoft.co.tz/
        <h3><a href="https://www.shulesoft.africa"><img class="logo_retina" src="{{base_path('public/images/ShuleSoft-TM.png')}}" alt="ShuleSoft School Manamgement System" width="130" height="44"></a></h3>
        </p>
    </div>
</body>
</html>
