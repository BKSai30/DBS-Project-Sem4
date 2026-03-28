<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

// Get summary statistics
$summary = getBookingSummary($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Airline Reservation System - Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>Airline Reservation System</h1>
            <nav class="nav-links">
                <a href="index.php" class="active">Dashboard</a>
                <a href="pages/passengers.php">Passengers</a>
                <a href="pages/flights.php">Flights</a>
                <a href="pages/tickets.php">Tickets</a>
                <a href="pages/booking.php">New Booking</a>
                <a href="pages/employees.php">Employees</a>
            </nav>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2>Welcome to Airline Reservation System</h2>
                <p>Manage flights, bookings, passengers, and employees efficiently</p>
            </div>

            <div class="dashboard-grid">
                <div class="stat-card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">
                    <h3>Total Passengers</h3>
                    <div class="stat-value"><?php echo $summary['total_passengers']; ?></div>
                    <div class="stat-label">Registered passengers</div>
                </div>

                <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <h3>Confirmed Tickets</h3>
                    <div class="stat-value"><?php echo $summary['total_tickets']; ?></div>
                    <div class="stat-label">Bookings confirmed</div>
                </div>

                <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                    <h3>Total Revenue</h3>
                    <div class="stat-value">₹<?php echo number_format($summary['total_revenue'], 0); ?></div>
                    <div class="stat-label">From confirmed bookings</div>
                </div>

                <div class="stat-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);">
                    <h3>Active Flights</h3>
                    <div class="stat-value"><?php echo $summary['total_flights']; ?></div>
                    <div class="stat-label">Scheduled flights</div>
                </div>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div class="card">
            <div class="card-header">
                <h2>Recent Bookings</h2>
                <p>Latest ticket bookings in the system</p>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Ticket Number</th>
                            <th>Passenger Name</th>
                            <th>Flight</th>
                            <th>Fare</th>
                            <th>Seat Type</th>
                            <th>Booking Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT t.Ticket_Number, t.Fare, t.Seat_Type, t.Booking_Date, t.Status,
                                         CONCAT(p.First_Name, ' ', p.Last_Name) as passenger_name,
                                         f.Flight_Number
                                  FROM Ticket t
                                  JOIN Passenger p ON t.Passenger_Id = p.Passenger_Id
                                  JOIN Flight f ON t.Flight_Number = f.Flight_Number
                                  ORDER BY t.Booking_Date DESC
                                  LIMIT 10";
                        $result = $conn->query($query);
                        
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                $statusClass = '';
                                switch($row['Status']) {
                                    case 'Confirmed': $statusClass = 'badge-success'; break;
                                    case 'Pending': $statusClass = 'badge-warning'; break;
                                    case 'Cancelled': $statusClass = 'badge-danger'; break;
                                }
                                echo "<tr>";
                                echo "<td><strong>{$row['Ticket_Number']}</strong></td>";
                                echo "<td>{$row['passenger_name']}</td>";
                                echo "<td>{$row['Flight_Number']}</td>";
                                echo "<td>₹" . number_format($row['Fare'], 2) . "</td>";
                                echo "<td>{$row['Seat_Type']}</td>";
                                echo "<td>" . formatDateTime($row['Booking_Date']) . "</td>";
                                echo "<td><span class='badge {$statusClass}'>{$row['Status']}</span></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' style='text-align: center; color: #6b7280;'>No bookings found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Upcoming Flights -->
        <div class="card">
            <div class="card-header">
                <h2>Upcoming Flights</h2>
                <p>Flights scheduled for departure</p>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Flight Number</th>
                            <th>Route</th>
                            <th>Aircraft</th>
                            <th>Departure</th>
                            <th>Arrival</th>
                            <th>Base Fare</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT f.Flight_Number, f.Departure_Time, f.Arrival_Time, f.Base_Fare,
                                         a.Model,
                                         CONCAT(ap1.Airport_Code, ' → ', ap2.Airport_Code) as route
                                  FROM Flight f
                                  JOIN Aircraft a ON f.Aircraft_Number = a.Aircraft_Number
                                  JOIN Route r ON f.Route_Id = r.Route_Id
                                  JOIN Airport ap1 ON r.Source_Airport_Code = ap1.Airport_Code
                                  JOIN Airport ap2 ON r.Destination_Airport_Code = ap2.Airport_Code
                                  WHERE f.Departure_Time >= NOW()
                                  ORDER BY f.Departure_Time
                                  LIMIT 10";
                        $result = $conn->query($query);
                        
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td><strong>{$row['Flight_Number']}</strong></td>";
                                echo "<td>{$row['route']}</td>";
                                echo "<td>{$row['Model']}</td>";
                                echo "<td>" . formatDateTime($row['Departure_Time']) . "</td>";
                                echo "<td>" . formatDateTime($row['Arrival_Time']) . "</td>";
                                echo "<td>₹" . number_format($row['Base_Fare'], 2) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align: center; color: #6b7280;'>No upcoming flights</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2026 Airline Reservation System | Developed for Database Systems Project</p>
    </div>
</body>
</html>
