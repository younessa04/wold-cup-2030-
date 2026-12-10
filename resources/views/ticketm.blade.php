<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>World Cup 2030</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 20px;
        }
        .ticket-container {
            max-width: 800px;
            margin: 0 auto;
            background: #002864;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            overflow: hidden;
        }
        .ticket-header {
            text-align: center;
            padding: 20px 0;
            border-bottom: 2px solid #000000;
        }
        .ticket-header img {
            width: 100px;
            height: auto;
            margin-bottom: 10px;
        }
        .ticket-header h1 {
            color: #ff9100;
            font-size: 28px;
            margin: 0;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }
        .ticket-details {
            padding: 20px;
        }
        .ticket-details p {
            margin: 10px 0;
            font-size: 16px;
            color: #ffffff;
            line-height: 1.5;
        }
        .ticket-details p strong {
            color: #ff9100;
            font-weight: bold;
        }
        .ticket-footer {
            text-align: center;
            padding: 20px 0;
            border-top: 2px solid #000000;
        }
        .ticket-footer img {
            width: 80px;
            height: auto;
            margin-top: 10px;
        }
        .download-button-container {
            text-align: center;
            margin-top: 20px;
        }
        .download-button {
            background-color: #ff9100;
            color: white;
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .download-button:hover {
            background-color: #e68100;
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
    <script>
        function downloadTicket() {
            const element = document.querySelector('.ticket-container');
            const opt = {
                margin:       0.5,
                filename:     'ticket.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2 },
                jsPDF:        { unit: 'in', format: 'letter', orientation: 'portrait' }
            };
            html2pdf().from(element).set(opt).save();
        }
    </script>
</head>
<body>
    <div class="ticket-container" id="ticket">
        <div class="ticket-header">
            <img src="{{ asset('images/logo.png') }}" alt="Yalla Logo">
            <h1>World Cup 2030</h1>
        </div>
        <div class="ticket-details">
            <p><strong>Booking ID:</strong> {{ $ticketBooking->id }}</p>
            <p><strong>User ID:</strong> {{ $ticketBooking->user_id }}</p>
            <p><strong>Name:</strong> {{ $ticketBooking->name }}</p>
            <p><strong>Prénom:</strong> {{ $ticketBooking->prenom }}</p>
            <p><strong>Email:</strong> {{ $ticketBooking->email }}</p>
            <p><strong>Category:</strong> {{ $ticketBooking->category }}</p>
            <p><strong>Number of Tickets:</strong> {{ $ticketBooking->number_of_tickets }}</p>
            <p><strong>Price:</strong> {{ $ticketBooking->prix }} MAD</p>
            <!-- Additional ticket details here -->
        </div>
        <div class="ticket-footer">
            
        </div>
    </div>
    <div class="download-button-container">
        <button class="download-button" onclick="downloadTicket()">Download Ticket</button>
    </div>
</body>
</html>
