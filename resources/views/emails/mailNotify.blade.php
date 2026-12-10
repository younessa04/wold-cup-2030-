<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Message</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        h2 {
            color: #0056b3;
        }
        p {
            margin: 10px 0;
        }
        .label {
            font-weight: bold;
        }
        .container{
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
    <h2>New Contact Message Received</h2>
    
    <p><span class="label">Email:</span> {{ $email }}</p>
    <p><span class="label">Name:</span> {{ $name }}</p>

    <p>Thank you for reaching out to us. We have received your message and will get back to you as soon as possible.</p>

    <p>Best regards,<br>{{ $name }}</p>
    </div>
</body>
</html>
