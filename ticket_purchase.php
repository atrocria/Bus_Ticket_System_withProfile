<?php
require_once 'includes/auth.php';
require_once 'config/database.php';
require_once 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Ticket Purchase</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        } */

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            color: white;
            margin-bottom: 30px;
        }

        .booking-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .search-panel {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }

        

        input, select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }

        button:hover {
            transform: translateY(-2px);
        }

        .tickets-panel {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .ticket-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: box-shadow 0.3s;
        }

        .ticket-card:hover {
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .ticket-info {
            flex: 1;
        }

        .route {
            font-size: 18px;
            font-weight: 700;
            color: #333;
            margin-bottom: 8px;
        }

        .details {
            display: flex;
            gap: 20px;
            color: #666;
            font-size: 14px;
        }

        .price {
            font-size: 24px;
            font-weight: 700;
            color: #667eea;
            margin-right: 20px;
        }

        .select-btn {
            padding: 10px 25px;
            background: #667eea;
            width: auto;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        @media (max-width: 768px) {
            .booking-section {
                grid-template-columns: 1fr;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .ticket-card {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="color: black;">🚌 Bus Ticket Booking</h1>
            <p style="color: black;">Find and book your next journey</p>
        </div>

        <div class="booking-section">
            <!-- Search Panel -->
            <div class="search-panel">
                <h2 style="margin-bottom: 20px;">Search Tickets</h2>
                <form id="searchForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="from">From</label>
                            <input type="text" id="from" name="from" placeholder="Departure city" required>
                        </div>
                        <div class="form-group">
                            <label for="to">To</label>
                            <input type="text" id="to" name="to" placeholder="Arrival city" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="departure">Departure Date</label>
                            <input type="date" id="departure" name="departure" required>
                        </div>
                        <div class="form-group">
                            <label for="passengers">Passengers</label>
                            <select id="passengers" name="passengers" required>
                                <option value="1">1 Passenger</option>
                                <option value="2">2 Passengers</option>
                                <option value="3">3 Passengers</option>
                                <option value="4">4 Passengers</option>
                                <option value="5">5+ Passengers</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit">Search Tickets</button>
                </form>
            </div>

            <!-- Available Tickets -->
            <div class="tickets-panel">
                <h2 style="margin-bottom: 20px;">Available Buses</h2>
                <div id="ticketsList">
                    <div class="empty-state">Enter search details to view available buses</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mock data - replace with actual API calls
        const buses = [
            { id: 1, from: 'New York', to: 'Boston', departure: '08:00 AM', arrival: '11:30 AM', price: 45, seats: 8 },
            { id: 2, from: 'New York', to: 'Boston', departure: '12:00 PM', arrival: '03:30 PM', price: 52, seats: 5 },
            { id: 3, from: 'New York', to: 'Boston', departure: '06:00 PM', arrival: '09:30 PM', price: 38, seats: 15 }
        ];

        document.getElementById('searchForm').addEventListener('submit', function(e) {
            e.preventDefault();
            displayTickets();
        });

        function displayTickets() {
            const ticketsList = document.getElementById('ticketsList');
            ticketsList.innerHTML = buses.map(bus => `
                <div class="ticket-card">
                    <div class="ticket-info">
                        <div class="route">${bus.from} → ${bus.to}</div>
                        <div class="details">
                            <span>Departure: <strong>${bus.departure}</strong></span>
                            <span>Arrival: <strong>${bus.arrival}</strong></span>
                            <span>Available: <strong>${bus.seats} seats</strong></span>
                        </div>
                    </div>
                    <div class="price">$${bus.price}</div>
                    <button class="select-btn" onclick="selectBus(${bus.id})">Select</button>
                </div>
            `).join('');
        }

        function selectBus(busId) {
            alert('Bus ' + busId + ' selected! Redirecting to payment...');
            // window.location.href = 'payment.php?bus_id=' + busId;
        }
    </script>
</body>
</html>