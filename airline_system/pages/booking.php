<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

$message = '';
$error = '';
$calculatedFare = 0;
$fareBreakdown = [];

// Handle fare calculation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'calculate') {
    $flight_number = sanitize($_POST['flight_number']);
    $seat_type = sanitize($_POST['seat_type']);
    $lounge = sanitize($_POST['lounge']);
    $meal = sanitize($_POST['meal']);
    
    // Get flight and route details
    $query = "SELECT f.Base_Fare, r.Distance 
              FROM Flight f
              JOIN Route r ON f.Route_Id = r.Route_Id
              WHERE f.Flight_Number = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $flight_number);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $flightData = $result->fetch_assoc();
        $baseFare = $flightData['Base_Fare'];
        $distance = $flightData['Distance'];
        
        // Build fare breakdown
        $fareBreakdown['Base Fare'] = $baseFare;
        
        // Distance charge
        $distanceCharge = ($distance / 1000) * 200;
        $fareBreakdown['Distance Charge'] = $distanceCharge;
        
        $subtotal = $baseFare + $distanceCharge;
        
        // Seat type multiplier
        $seatMultiplier = 1.0;
        switch($seat_type) {
            case 'Economy':
                $seatMultiplier = 1.0;
                $fareBreakdown['Seat Type'] = 'Economy (1.0x)';
                break;
            case 'Business':
                $seatMultiplier = 2.5;
                $fareBreakdown['Seat Type'] = 'Business (2.5x)';
                break;
            case 'First Class':
                $seatMultiplier = 4.0;
                $fareBreakdown['Seat Type'] = 'First Class (4.0x)';
                break;
        }
        
        $subtotal *= $seatMultiplier;
        $fareBreakdown['Subtotal after Seat Type'] = $subtotal;
        
        // Lounge access
        if ($lounge == 'Yes') {
            $fareBreakdown['Lounge Access'] = 500;
            $subtotal += 500;
        }
        
        // Meal charge
        if ($meal != 'None') {
            $fareBreakdown['Inflight Meal'] = 300;
            $subtotal += 300;
        }
        
        // Tax (5% GST)
        $tax = $subtotal * 0.05;
        $fareBreakdown['GST (5%)'] = $tax;
        
        $calculatedFare = round($subtotal + $tax, 2);
        $fareBreakdown['Total Fare'] = $calculatedFare;
    }
}

// Handle booking submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'book') {
    $ticket_number = generateTicketNumber($conn);
    $passenger_id = sanitize($_POST['passenger_id']);
    $flight_number = sanitize($_POST['flight_number']);
    $fare = sanitize($_POST['fare']);
    $seat_type = sanitize($_POST['seat_type']);
    $meal = sanitize($_POST['meal']);
    $lounge = sanitize($_POST['lounge']);
    $window = sanitize($_POST['window']);
    $seat_number = sanitize($_POST['seat_number']);
    
    $sql = "INSERT INTO Ticket (Ticket_Number, Passenger_Id, Flight_Number, Fare, Seat_Type, Inflight_Meal, Lounge_Access, Window_or_Not, Seat_Number, Status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Confirmed')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssdsssss", $ticket_number, $passenger_id, $flight_number, $fare, $seat_type, $meal, $lounge, $window, $seat_number);
    
    if ($stmt->execute()) {
        $message = "Booking successful! Ticket Number: $ticket_number";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// Get passengers and flights for dropdowns
$passengers = $conn->query("SELECT Passenger_Id, CONCAT(First_Name, ' ', Last_Name, ' (', Phone_Number, ')') as passenger_name FROM Passenger ORDER BY First_Name");
$flights = $conn->query("SELECT f.Flight_Number, CONCAT(f.Flight_Number, ' - ', a1.Airport_Code, ' → ', a2.Airport_Code, ' (', DATE_FORMAT(f.Departure_Time, '%d %b %Y %H:%i'), ')') as flight_desc
                        FROM Flight f
                        JOIN Route r ON f.Route_Id = r.Route_Id
                        JOIN Airport a1 ON r.Source_Airport_Code = a1.Airport_Code
                        JOIN Airport a2 ON r.Destination_Airport_Code = a2.Airport_Code
                        WHERE f.Departure_Time >= NOW()
                        ORDER BY f.Departure_Time");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Booking - Airline Reservation System</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .fare-calculator {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-top: 20px;
        }
        .fare-breakdown {
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }
        .fare-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        .fare-item:last-child {
            border-bottom: none;
            font-size: 20px;
            font-weight: 700;
            margin-top: 10px;
            padding-top: 15px;
            border-top: 2px solid rgba(255, 255, 255, 0.4);
        }
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }
        .step {
            flex: 1;
            text-align: center;
            padding: 15px;
            background: white;
            border-radius: 8px;
            margin: 0 5px;
            position: relative;
        }
        .step.active {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
        }
        .step-number {
            display: inline-block;
            width: 30px;
            height: 30px;
            line-height: 30px;
            border-radius: 50%;
            background: #e5e7eb;
            margin-bottom: 5px;
        }
        .step.active .step-number {
            background: white;
            color: #2563eb;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>Airline Reservation System</h1>
            <nav class="nav-links">
                <a href="../index.php">Dashboard</a>
                <a href="passengers.php">Passengers</a>
                <a href="flights.php">Flights</a>
                <a href="tickets.php">Tickets</a>
                <a href="booking.php" class="active">New Booking</a>
                <a href="employees.php">Employees</a>
            </nav>
        </div>
    </div>

    <div class="container">
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h2>Create New Booking</h2>
                <p>Book a flight ticket with automatic fare calculation</p>
            </div>

            <div class="step-indicator">
                <div class="step active">
                    <div class="step-number">1</div>
                    <div>Select Details</div>
                </div>
                <div class="step <?php echo $calculatedFare > 0 ? 'active' : ''; ?>">
                    <div class="step-number">2</div>
                    <div>Calculate Fare</div>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div>Confirm Booking</div>
                </div>
            </div>

            <!-- Fare Calculator -->
            <form method="POST" action="" id="calculateForm">
                <input type="hidden" name="action" value="calculate">
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Select Passenger *</label>
                        <select name="passenger_id" id="passenger_id" class="form-control" required>
                            <option value="">Choose Passenger</option>
                            <?php while($passenger = $passengers->fetch_assoc()): ?>
                                <option value="<?php echo $passenger['Passenger_Id']; ?>" 
                                    <?php echo isset($_POST['passenger_id']) && $_POST['passenger_id'] == $passenger['Passenger_Id'] ? 'selected' : ''; ?>>
                                    <?php echo $passenger['Passenger_Id'] . ' - ' . $passenger['passenger_name']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Select Flight *</label>
                        <select name="flight_number" id="flight_number" class="form-control" required>
                            <option value="">Choose Flight</option>
                            <?php while($flight = $flights->fetch_assoc()): ?>
                                <option value="<?php echo $flight['Flight_Number']; ?>"
                                    <?php echo isset($_POST['flight_number']) && $_POST['flight_number'] == $flight['Flight_Number'] ? 'selected' : ''; ?>>
                                    <?php echo $flight['flight_desc']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Seat Type *</label>
                        <select name="seat_type" id="seat_type" class="form-control" required>
                            <option value="Economy" <?php echo isset($_POST['seat_type']) && $_POST['seat_type'] == 'Economy' ? 'selected' : ''; ?>>Economy (1x Base Fare)</option>
                            <option value="Business" <?php echo isset($_POST['seat_type']) && $_POST['seat_type'] == 'Business' ? 'selected' : ''; ?>>Business (2.5x Base Fare)</option>
                            <option value="First Class" <?php echo isset($_POST['seat_type']) && $_POST['seat_type'] == 'First Class' ? 'selected' : ''; ?>>First Class (4x Base Fare)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Seat Position *</label>
                        <select name="window" id="window" class="form-control" required>
                            <option value="Window" <?php echo isset($_POST['window']) && $_POST['window'] == 'Window' ? 'selected' : ''; ?>>Window</option>
                            <option value="Aisle" <?php echo isset($_POST['window']) && $_POST['window'] == 'Aisle' ? 'selected' : ''; ?>>Aisle</option>
                            <option value="Middle" <?php echo isset($_POST['window']) && $_POST['window'] == 'Middle' ? 'selected' : ''; ?>>Middle</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Inflight Meal *</label>
                        <select name="meal" id="meal" class="form-control" required>
                            <option value="None" <?php echo isset($_POST['meal']) && $_POST['meal'] == 'None' ? 'selected' : ''; ?>>None (Free)</option>
                            <option value="Veg" <?php echo isset($_POST['meal']) && $_POST['meal'] == 'Veg' ? 'selected' : ''; ?>>Vegetarian (+₹300)</option>
                            <option value="Non-Veg" <?php echo isset($_POST['meal']) && $_POST['meal'] == 'Non-Veg' ? 'selected' : ''; ?>>Non-Vegetarian (+₹300)</option>
                            <option value="Vegan" <?php echo isset($_POST['meal']) && $_POST['meal'] == 'Vegan' ? 'selected' : ''; ?>>Vegan (+₹300)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Lounge Access *</label>
                        <select name="lounge" id="lounge" class="form-control" required>
                            <option value="No" <?php echo isset($_POST['lounge']) && $_POST['lounge'] == 'No' ? 'selected' : ''; ?>>No (Free)</option>
                            <option value="Yes" <?php echo isset($_POST['lounge']) && $_POST['lounge'] == 'Yes' ? 'selected' : ''; ?>>Yes (+₹500)</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; padding: 15px; font-size: 16px;">
                    💰 Calculate Fare
                </button>
            </form>

            <!-- Fare Breakdown Display -->
            <?php if ($calculatedFare > 0): ?>
            <div class="fare-calculator">
                <h3 style="margin: 0 0 10px 0;">💳 Fare Calculation Breakdown</h3>
                <p style="opacity: 0.9; margin-bottom: 15px;">Detailed fare calculation based on your selection</p>
                
                <div class="fare-breakdown">
                    <?php foreach ($fareBreakdown as $item => $value): ?>
                        <div class="fare-item">
                            <span><?php echo $item; ?></span>
                            <span>
                                <?php 
                                if (is_numeric($value)) {
                                    echo '₹' . number_format($value, 2);
                                } else {
                                    echo $value;
                                }
                                ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Booking Confirmation Form -->
            <form method="POST" action="" style="margin-top: 20px;">
                <input type="hidden" name="action" value="book">
                <input type="hidden" name="passenger_id" value="<?php echo $_POST['passenger_id']; ?>">
                <input type="hidden" name="flight_number" value="<?php echo $_POST['flight_number']; ?>">
                <input type="hidden" name="fare" value="<?php echo $calculatedFare; ?>">
                <input type="hidden" name="seat_type" value="<?php echo $_POST['seat_type']; ?>">
                <input type="hidden" name="meal" value="<?php echo $_POST['meal']; ?>">
                <input type="hidden" name="lounge" value="<?php echo $_POST['lounge']; ?>">
                <input type="hidden" name="window" value="<?php echo $_POST['window']; ?>">
                
                <div class="form-group">
                    <label>Seat Number *</label>
                    <input type="text" name="seat_number" class="form-control" placeholder="e.g., 12A" required>
                </div>

                <button type="submit" class="btn btn-success btn-lg" style="width: 100%; padding: 15px; font-size: 16px;">
                    ✅ Confirm Booking - Pay ₹<?php echo number_format($calculatedFare, 2); ?>
                </button>
            </form>
            <?php endif; ?>
        </div>

        <!-- Recent Bookings for Reference -->
        <div class="card">
            <div class="card-header">
                <h2>Recent Bookings</h2>
                <p>Latest confirmed tickets</p>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Ticket Number</th>
                            <th>Passenger</th>
                            <th>Flight</th>
                            <th>Seat</th>
                            <th>Fare</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $recent = $conn->query("SELECT t.Ticket_Number, t.Seat_Type, t.Seat_Number, t.Fare, t.Booking_Date,
                                                       CONCAT(p.First_Name, ' ', p.Last_Name) as passenger_name,
                                                       f.Flight_Number
                                                FROM Ticket t
                                                JOIN Passenger p ON t.Passenger_Id = p.Passenger_Id
                                                JOIN Flight f ON t.Flight_Number = f.Flight_Number
                                                WHERE t.Status = 'Confirmed'
                                                ORDER BY t.Booking_Date DESC
                                                LIMIT 5");
                        while($booking = $recent->fetch_assoc()):
                        ?>
                        <tr>
                            <td><strong><?php echo $booking['Ticket_Number']; ?></strong></td>
                            <td><?php echo $booking['passenger_name']; ?></td>
                            <td><?php echo $booking['Flight_Number']; ?></td>
                            <td><?php echo $booking['Seat_Number'] . ' (' . $booking['Seat_Type'] . ')'; ?></td>
                            <td><strong>₹<?php echo number_format($booking['Fare'], 2); ?></strong></td>
                            <td><?php echo formatDateTime($booking['Booking_Date']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2026 Airline Reservation System | New Booking</p>
    </div>
</body>
</html>
