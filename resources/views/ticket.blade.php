<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        @page {
            size: A4;
            margin: 0;
        }
        .ticket {
            --font-color: #323232;
            --font-color-sub: #666;
            --bg-color: #f5eee0;
            --main-color: #323232;
            --main-focus: #2d8cf0;
            width: 980px;
            height: auto;
            background: var(--bg-color);
            border: 2px solid var(--main-color);
            box-shadow: 4px 4px var(--main-color);
            border-radius: 5px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            padding: 20px;
            gap: 10px;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            align-items: center;
            margin-left: 5px;
            margin-right: 15px;
            margin-top: 100px;
        }

        .card-img {
            display: flex;
            justify-content: center;
        }

        .card-img .img {
            width: 400px;
            height: 400px;
            border-top-left-radius: 80px 50px;
            border-top-right-radius: 80px 50px;
            border: 2px solid black;
        }

        .ticket-info {
            width: 900px;
            height: auto;
        }

        .ticket-info h1 {
            font-size: 24px;
            color: #333;
            margin: 0;
        }

        .ticket-info p {
            font-size: 16px;
            color: #333;
            margin: 5px 0;
        }

        .card-divider {
            width: 100%;
            border: 1px solid var(--main-color);
            border-radius: 50px;
        }

        .sponsors {
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-align: center;
            padding: 10px 0;
            width: 100%;
            flex-wrap: wrap;
        }

        .sponsors img {
            max-width: 90px; 
            max-height: 90px;/* Adjust as needed */
            margin: 10px; /* Adjust as needed */
            flex: 1 1 calc(33.333% - 30px); /* Ensures the images fit within the container */
        }

        
        .ticket-info table {
            width: 100%;
            border-collapse: collapse;
        }

        .ticket-info th,
        .ticket-info td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .ticket-info th {
            background-color: #f2f2f2;
        }


        .button {
  -moz-appearance: none;
  -webkit-appearance: none;
  appearance: none;
  border: none;
  background: none;
  color: #0f1923;
  cursor: pointer;
  position: relative;
  padding: 8px;
  margin-bottom: 20px;
  text-transform: uppercase;
  font-weight: bold;
  font-size: 14px;
  transition: all .15s ease;
}

.button::before,
.button::after {
  content: '';
  display: block;
  position: absolute;
  right: 0;
  left: 0;
  height: calc(50% - 5px);
  border: 1px solid #7D8082;
  transition: all .15s ease;
}

.button::before {
  top: 0;
  border-bottom-width: 0;
}

.button::after {
  bottom: 0;
  border-top-width: 0;
}

.button:active,
.button:focus {
  outline: none;
}

.button:active::before,
.button:active::after {
  right: 3px;
  left: 3px;
}

.button:active::before {
  top: 3px;
}

.button:active::after {
  bottom: 3px;
}

.button_lg {
  position: relative;
  display: block;
  padding: 10px 20px;
  color: #fff;
  background-color: #0f1923;
  overflow: hidden;
  box-shadow: inset 0px 0px 0px 1px transparent;
}

.button_lg::before {
  content: '';
  display: block;
  position: absolute;
  top: 0;
  left: 0;
  width: 2px;
  height: 2px;
  background-color: #0f1923;
}

.button_lg::after {
  content: '';
  display: block;
  position: absolute;
  right: 0;
  bottom: 0;
  width: 4px;
  height: 4px;
  background-color: #0f1923;
  transition: all .2s ease;
}

.button_sl {
  display: block;
  position: absolute;
  top: 0;
  bottom: -1px;
  left: -8px;
  width: 0;
  background-color: #ff4655;
  transform: skew(-15deg);
  transition: all .2s ease;
}

.button_text {
  position: relative;
}

.button:hover {
  color: #0f1923;
}

.button:hover .button_sl {
  width: calc(100% + 15px);
}

.button:hover .button_lg::after {
  background-color: #fff;
}

    </style>
    <title>Ticket</title>
</head>
<body>
    <div class="ticket">
        <div class="card-img">
            <img class="img" src="{{ asset($booking->hotel->image) }}" alt="Hotel Image">
        </div>
        <div class="title">
            <h1>Hotel Name: {{ $booking->hotel->name }}</h1>
        </div>
        <div class="ticket-info">
            <table>
                <tr>
                    <th>Booking ID</th>
                    <td>{{ $booking->id }}</td>
                </tr>
                
                <tr>
                    <th>Name</th>
                    <td>{{ $booking->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $booking->email }}</td>
                </tr>
                <tr>
                    <th>Check-in Date</th>
                    <td>{{ $booking->check_in_date }}</td>
                </tr>
                <tr>
                    <th>Check-out Date</th>
                    <td>{{ $booking->check_out_date }}</td>
                </tr>
                <tr>
                    <th>Number of Adults</th>
                    <td>{{ $booking->adults }}</td>
                </tr>
                <tr>
                    <th>Number of Children</th>
                    <td>{{ $booking->children }}</td>
                </tr>
            </table>
        </div>
        <hr class="card-divider">
        <!-- Add this below the booking information -->
        {{ $qrCodeDataUri }}
        <!-- Payment Method -->
        <p style="margin-top: 10px;">Payment Method: {{ $booking->payment_method }}</p>
        <hr class="card-divider" style="margin-bottom: 2px;">
        <p style="text-align: center; font-style: italic; margin-top: 0;">Our sponsors</p>
        <div class="sponsors">
            <img src="{{asset('./images/sponsors/1xbet.png')}}" alt="Sponsor 1">
            <img src="{{asset('./images/sponsors/caf.png')}}" alt="Sponsor 2">
            <img src="{{asset('./images/sponsors/fifa.png')}}" alt="Sponsor 3">
            <img src="{{asset('./images/sponsors/oncf.png')}}" alt="Sponsor 4">
            <img src="{{asset('./images/sponsors/frmf.png')}}" alt="Sponsor 5">
        </div>
    </div>
    <button id="download-btn" class="button">
    <span class="button_lg">
        <span class="button_sl"></span>
        <span class="button_text">Télécharger en PDF</span>
    </span>
</button>    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
    <script>
        document.getElementById('download-btn').addEventListener('click', () => {
            const { jsPDF } = window.jspdf;

            // HTML2Canvas to capture the HTML content
            html2canvas(document.querySelector('.ticket')).then(canvas => {
                const imgData = canvas.toDataURL('image/png');
                const pdf = new jsPDF('p', 'pt', 'a4');
                
                // Calculate the width and height for the PDF
                const imgProps = pdf.getImageProperties(imgData);
                const pdfWidth = pdf.internal.pageSize.getWidth();
                const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

                // Add the image to the PDF
                pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
                
                // Save the PDF
                pdf.save('ticket.pdf');
            });
        });
    </script>
</body>
</html>
