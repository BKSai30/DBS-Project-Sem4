<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update':
                $ticket_number = sanitize($_POST['ticket_number']);
                $status = sanitize($_POST['status']);
                $seat_number = sanitize($_POST['seat_number']);
                
                $sql = "UPDATE Ticket SET Status=?, Seat_Number=? WHERE Ticket_Number=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sss", $status, $seat_number, $ticket_number);
                
                if ($stmt->execute()) {
                    $message = "Ticket updated successfully!";
                } else {
                    $error = "Error: " . $conn->error;
                }
                break;
                
            case 'delete':
                $ticket_number = sanitize($_POST['ticket_number']);
                $sql = "DELETE FROM Ticket WHERE Ticket_Number = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $ticket_number);
                
                if ($stmt->execute()) {
                    $message = "Ticket cancelled successfully!";
                } else {
                    $error = "Error: " . $conn->error;
                }
                break;
        }
    }
}

// Handle navigation
$recordNumber = isset($_GET['record']) ? intval($_GET['record']) : 0;
$searchTerm = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Build query
$whereClause = "";
if (!empty($searchTerm)) {
    $whereClause = "WHERE t.Ticket_Number LIKE '%$searchTerm%' OR p.First_Name LIKE '%$searchTerm%' OR p.Last_Name LIKE '%$searchTerm%' OR f.Flight_Number LIKE '%$searchTerm%'";
}

$query = "SELECT t.*, 
                 CONCAT(p.First_Name, ' ', p.Last_Name) as passenger_name,
                 p.Phone_Number,
                 f.Flight_Number,
                 CONCAT(a1.Airport_Code, ' → ', a2.Airport_Code) as route
          FROM Ticket t
          JOIN Passenger p ON t.Passenger_Id = p.Passenger_Id
          JOIN Flight f ON t.Flight_Number = f.Flight_Number
          JOIN Route r ON f.Route_Id = r.Route_Id
          JOIN Airport a1 ON r.Source_Airport_Code = a1.Airport_Code
          JOIN Airport a2 ON r.Destination_Airport_Code = a2.Airport_Code
          $whereClause
          ORDER BY t.Booking_Date DESC";
$result = $conn->query($query);
$totalRecords = $result->num_rows;

$tickets = [];
while($row = $result->fetch_assoc()) {
    $tickets[] = $row;
}

$currentTicket = isset($tickets[$recordNumber]) ? $tickets[$recordNumber] : ($totalRecords > 0 ? $tickets[0] : null);
if ($currentTicket) {
    $recordNumber = array_search($currentTicket, $tickets);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Management - Airline Reservation System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>Airline Reservation System</h1>
            <nav class="nav-links">
                <a href="../index.php">Dashboard</a>
                <a href="passengers.php">Passengers</a>
                <a href="flights.php">Flights</a>
                <a href="tickets.php" class="active">Tickets</a>
                <a href="booking.php">New Booking</a>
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

        <!-- Search Section -->
        <div class="card">
            <div class="card-header">
                <h2>Search Tickets</h2>
            </div>
            <form method="GET" action="" class="search-container">
                <input type="text" name="search" class="form-control" placeholder="Search by Ticket Number, Passenger Name, or Flight Number..." value="<?php echo $searchTerm; ?>">
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if ($searchTerm): ?>
                    <a href="tickets.php" class="btn btn-warning">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Current Record View/Edit -->
        <?php if ($currentTicket): ?>
        <div class="card">
            <div class="card-header">
                <h2>Ticket Details</h2>
                <p>Viewing record <?php echo ($recordNumber + 1); ?> of <?php echo $totalRecords; ?></p>
            </div>
            
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <h3 style="margin: 0 0 15px 0; font-size: 20px;">🎫 Ticket Information</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                    <div>
                        <div style="opacity: 0.8; font-size: 12px;">Ticket Number</div>
                        <div style="font-size: 18px; font-weight: 600;"><?php echo $currentTicket['Ticket_Number']; ?></div>
                    </div>
                    <div>
                        <div style="opacity: 0.8; font-size: 12px;">Passenger</div>
                        <div style="font-size: 18px; font-weight: 600;"><?php echo $currentTicket['passenger_name']; ?></div>
                    </div>
                    <div>
                        <div style="opacity: 0.8; font-size: 12px;">Flight</div>
                        <div style="font-size: 18px; font-weight: 600;"><?php echo $currentTicket['Flight_Number']; ?></div>
                    </div>
                    <div>
                        <div style="opacity: 0.8; font-size: 12px;">Route</div>
                        <div style="font-size: 18px; font-weight: 600;"><?php echo $currentTicket['route']; ?></div>
                    </div>
                    <div>
                        <div style="opacity: 0.8; font-size: 12px;">Fare</div>
                        <div style="font-size: 24px; font-weight: 700;">₹<?php echo number_format($currentTicket['Fare'], 2); ?></div>
                    </div>
                </div>
            </div>
            
            <form method="POST" action="">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="ticket_number" value="<?php echo $currentTicket['Ticket_Number']; ?>">
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Booking Date</label>
                        <input type="text" class="form-control" value="<?php echo formatDateTime($currentTicket['Booking_Date']); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Contact</label>
                        <input type="text" class="form-control" value="<?php echo $currentTicket['Phone_Number']; ?>" readonly>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Seat Type</label>
                        <input type="text" class="form-control" value="<?php echo $currentTicket['Seat_Type']; ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Seat Number *</label>
                        <input type="text" name="seat_number" class="form-control" value="<?php echo $currentTicket['Seat_Number']; ?>">
                    </div>
                    <div class="form-group">
                        <label>Seat Position</label>
                        <input type="text" class="form-control" value="<?php echo $currentTicket['Window_or_Not']; ?>" readonly>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Inflight Meal</label>
                        <input type="text" class="form-control" value="<?php echo $currentTicket['Inflight_Meal']; ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Lounge Access</label>
                        <input type="text" class="form-control" value="<?php echo $currentTicket['Lounge_Access']; ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Status *</label>
                        <select name="status" class="form-control" required>
                            <option value="Confirmed" <?php echo $currentTicket['Status'] == 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="Pending" <?php echo $currentTicket['Status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="Cancelled" <?php echo $currentTicket['Status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                </div>
                
                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">Update Ticket</button>
                    <button type="button" class="btn btn-danger" onclick="deleteTicket('<?php echo $currentTicket['Ticket_Number']; ?>')">Cancel Ticket</button>
                    <button type="button" class="btn btn-success" onclick="window.print()">Print Ticket</button>
                </div>
            </form>
            
            <!-- Navigation Controls -->
            <div class="navigation-controls">
                <div class="btn-group">
                    <a href="?record=0<?php echo $searchTerm ? '&search='.$searchTerm : ''; ?>" class="btn btn-sm btn-primary">First</a>
                    <a href="?record=<?php echo max(0, $recordNumber - 1); ?><?php echo $searchTerm ? '&search='.$searchTerm : ''; ?>" class="btn btn-sm btn-primary">Previous</a>
                    <a href="?record=<?php echo min($totalRecords - 1, $recordNumber + 1); ?><?php echo $searchTerm ? '&search='.$searchTerm : ''; ?>" class="btn btn-sm btn-primary">Next</a>
                    <a href="?record=<?php echo $totalRecords - 1; ?><?php echo $searchTerm ? '&search='.$searchTerm : ''; ?>" class="btn btn-sm btn-primary">Last</a>
                </div>
                <div class="record-info">
                    Record <?php echo ($recordNumber + 1); ?> of <?php echo $totalRecords; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- All Records Table -->
        <div class="card">
            <div class="card-header">
                <h2>All Tickets</h2>
                <p>Complete list of ticket bookings</p>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Ticket Number</th>
                            <th>Passenger</th>
                            <th>Flight</th>
                            <th>Route</th>
                            <th>Seat</th>
                            <th>Fare</th>
                            <th>Booking Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($tickets) > 0): ?>
                            <?php foreach ($tickets as $index => $ticket): ?>
                            <?php
                                $statusClass = '';
                                switch($ticket['Status']) {
                                    case 'Confirmed': $statusClass = 'badge-success'; break;
                                    case 'Pending': $statusClass = 'badge-warning'; break;
                                    case 'Cancelled': $statusClass = 'badge-danger'; break;
                                }
                            ?>
                            <tr>
                                <td><strong><?php echo $ticket['Ticket_Number']; ?></strong></td>
                                <td><?php echo $ticket['passenger_name']; ?></td>
                                <td><?php echo $ticket['Flight_Number']; ?></td>
                                <td><?php echo $ticket['route']; ?></td>
                                <td>
                                    <?php echo $ticket['Seat_Number'] ? $ticket['Seat_Number'] : 'Not Assigned'; ?><br>
                                    <small><?php echo $ticket['Seat_Type']; ?> - <?php echo $ticket['Window_or_Not']; ?></small>
                                </td>
                                <td><strong>₹<?php echo number_format($ticket['Fare'], 2); ?></strong></td>
                                <td><?php echo formatDateTime($ticket['Booking_Date']); ?></td>
                                <td><span class="badge <?php echo $statusClass; ?>"><?php echo $ticket['Status']; ?></span></td>
                                <td>
                                    <a href="?record=<?php echo $index; ?><?php echo $searchTerm ? '&search='.$searchTerm : ''; ?>" class="btn btn-sm btn-primary">View/Edit</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="9" style="text-align: center; color: #6b7280;">No tickets found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2026 Airline Reservation System | Ticket Management</p>
    </div>

    <form id="deleteForm" method="POST" style="display: none;">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="ticket_number" id="deleteTicketNumber">
    </form>

    <script>
        function deleteTicket(number) {
            if (confirm('Are you sure you want to cancel this ticket? This action cannot be undone.')) {
                document.getElementById('deleteTicketNumber').value = number;
                document.getElementById('deleteForm').submit();
            }
        }
    </script>
</body>
</html>
