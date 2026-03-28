<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'insert':
                $flight_number = sanitize($_POST['flight_number']);
                $flight_category = sanitize($_POST['flight_category']);
                $route_id = sanitize($_POST['route_id']);
                $aircraft_number = sanitize($_POST['aircraft_number']);
                $departure_time = sanitize($_POST['departure_time']);
                $arrival_time = sanitize($_POST['arrival_time']);
                $base_fare = sanitize($_POST['base_fare']);
                
                $sql = "INSERT INTO Flight (Flight_Number, Flight_Category, Route_Id, Aircraft_Number, Departure_Time, Arrival_Time, Base_Fare) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssssd", $flight_number, $flight_category, $route_id, $aircraft_number, $departure_time, $arrival_time, $base_fare);
                
                if ($stmt->execute()) {
                    $message = "Flight added successfully!";
                } else {
                    $error = "Error: " . $conn->error;
                }
                break;
                
            case 'update':
                $flight_number = sanitize($_POST['flight_number']);
                $flight_category = sanitize($_POST['flight_category']);
                $route_id = sanitize($_POST['route_id']);
                $aircraft_number = sanitize($_POST['aircraft_number']);
                $departure_time = sanitize($_POST['departure_time']);
                $arrival_time = sanitize($_POST['arrival_time']);
                $base_fare = sanitize($_POST['base_fare']);
                
                $sql = "UPDATE Flight SET Flight_Category=?, Route_Id=?, Aircraft_Number=?, Departure_Time=?, Arrival_Time=?, Base_Fare=? WHERE Flight_Number=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssssds", $flight_category, $route_id, $aircraft_number, $departure_time, $arrival_time, $base_fare, $flight_number);
                
                if ($stmt->execute()) {
                    $message = "Flight updated successfully!";
                } else {
                    $error = "Error: " . $conn->error;
                }
                break;
                
            case 'delete':
                $flight_number = sanitize($_POST['flight_number']);
                $sql = "DELETE FROM Flight WHERE Flight_Number = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $flight_number);
                
                if ($stmt->execute()) {
                    $message = "Flight deleted successfully!";
                } else {
                    $error = "Error: " . $conn->error;
                }
                break;
        }
    }
}

// Get routes and aircraft for dropdowns
$routes = $conn->query("SELECT Route_Id, CONCAT(Source_Airport_Code, ' → ', Destination_Airport_Code, ' (', Distance, ' km)') as route_desc FROM Route JOIN Airport a1 ON Source_Airport_Code = a1.Airport_Code JOIN Airport a2 ON Destination_Airport_Code = a2.Airport_Code");
$aircraft = $conn->query("SELECT Aircraft_Number, CONCAT(Model, ' (', Manufacturer, ')') as aircraft_desc FROM Aircraft");

// Handle navigation
$recordNumber = isset($_GET['record']) ? intval($_GET['record']) : 0;
$searchTerm = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Build query
$whereClause = "";
if (!empty($searchTerm)) {
    $whereClause = "WHERE f.Flight_Number LIKE '%$searchTerm%' OR f.Flight_Category LIKE '%$searchTerm%'";
}

$query = "SELECT f.*, 
                 CONCAT(a1.Airport_Code, ' → ', a2.Airport_Code) as route_desc,
                 r.Distance,
                 ac.Model as aircraft_model
          FROM Flight f
          JOIN Route r ON f.Route_Id = r.Route_Id
          JOIN Airport a1 ON r.Source_Airport_Code = a1.Airport_Code
          JOIN Airport a2 ON r.Destination_Airport_Code = a2.Airport_Code
          JOIN Aircraft ac ON f.Aircraft_Number = ac.Aircraft_Number
          $whereClause
          ORDER BY f.Flight_Number";
$result = $conn->query($query);
$totalRecords = $result->num_rows;

$flights = [];
while($row = $result->fetch_assoc()) {
    $flights[] = $row;
}

$currentFlight = isset($flights[$recordNumber]) ? $flights[$recordNumber] : ($totalRecords > 0 ? $flights[0] : null);
if ($currentFlight) {
    $recordNumber = array_search($currentFlight, $flights);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Management - Airline Reservation System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>Airline Reservation System</h1>
            <nav class="nav-links">
                <a href="../index.php">Dashboard</a>
                <a href="passengers.php">Passengers</a>
                <a href="flights.php" class="active">Flights</a>
                <a href="tickets.php">Tickets</a>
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
                <h2>Search Flights</h2>
            </div>
            <form method="GET" action="" class="search-container">
                <input type="text" name="search" class="form-control" placeholder="Search by Flight Number or Category..." value="<?php echo $searchTerm; ?>">
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if ($searchTerm): ?>
                    <a href="flights.php" class="btn btn-warning">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Add New Flight -->
        <div class="card">
            <div class="card-header">
                <h2>Add New Flight</h2>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="action" value="insert">
                <div class="form-row">
                    <div class="form-group">
                        <label>Flight Number *</label>
                        <input type="text" name="flight_number" class="form-control" required placeholder="e.g., AI-601">
                    </div>
                    <div class="form-group">
                        <label>Flight Category *</label>
                        <input type="text" name="flight_category" class="form-control" required placeholder="e.g., Commercial">
                    </div>
                    <div class="form-group">
                        <label>Base Fare (₹) *</label>
                        <input type="number" step="0.01" name="base_fare" class="form-control" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Route *</label>
                        <select name="route_id" class="form-control" required>
                            <option value="">Select Route</option>
                            <?php
                            $routes->data_seek(0);
                            while($route = $routes->fetch_assoc()):
                            ?>
                                <option value="<?php echo $route['Route_Id']; ?>">
                                    <?php echo $route['Route_Id'] . ': ' . $route['route_desc']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Aircraft *</label>
                        <select name="aircraft_number" class="form-control" required>
                            <option value="">Select Aircraft</option>
                            <?php
                            $aircraft->data_seek(0);
                            while($ac = $aircraft->fetch_assoc()):
                            ?>
                                <option value="<?php echo $ac['Aircraft_Number']; ?>">
                                    <?php echo $ac['Aircraft_Number'] . ': ' . $ac['aircraft_desc']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Departure Time *</label>
                        <input type="datetime-local" name="departure_time" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Arrival Time *</label>
                        <input type="datetime-local" name="arrival_time" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-success">Add Flight</button>
            </form>
        </div>

        <!-- Current Record View/Edit -->
        <?php if ($currentFlight): ?>
        <div class="card">
            <div class="card-header">
                <h2>Flight Details</h2>
                <p>Viewing record <?php echo ($recordNumber + 1); ?> of <?php echo $totalRecords; ?></p>
            </div>
            
            <form method="POST" action="">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="flight_number" value="<?php echo $currentFlight['Flight_Number']; ?>">
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Flight Number</label>
                        <input type="text" class="form-control" value="<?php echo $currentFlight['Flight_Number']; ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Route</label>
                        <input type="text" class="form-control" value="<?php echo $currentFlight['route_desc']; ?> (<?php echo $currentFlight['Distance']; ?> km)" readonly>
                    </div>
                    <div class="form-group">
                        <label>Aircraft</label>
                        <input type="text" class="form-control" value="<?php echo $currentFlight['aircraft_model']; ?>" readonly>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Flight Category *</label>
                        <input type="text" name="flight_category" class="form-control" value="<?php echo $currentFlight['Flight_Category']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Base Fare (₹) *</label>
                        <input type="number" step="0.01" name="base_fare" class="form-control" value="<?php echo $currentFlight['Base_Fare']; ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Route *</label>
                        <select name="route_id" class="form-control" required>
                            <?php
                            $routes->data_seek(0);
                            while($route = $routes->fetch_assoc()):
                            ?>
                                <option value="<?php echo $route['Route_Id']; ?>" <?php echo $route['Route_Id'] == $currentFlight['Route_Id'] ? 'selected' : ''; ?>>
                                    <?php echo $route['Route_Id'] . ': ' . $route['route_desc']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Aircraft *</label>
                        <select name="aircraft_number" class="form-control" required>
                            <?php
                            $aircraft->data_seek(0);
                            while($ac = $aircraft->fetch_assoc()):
                            ?>
                                <option value="<?php echo $ac['Aircraft_Number']; ?>" <?php echo $ac['Aircraft_Number'] == $currentFlight['Aircraft_Number'] ? 'selected' : ''; ?>>
                                    <?php echo $ac['Aircraft_Number'] . ': ' . $ac['aircraft_desc']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Departure Time *</label>
                        <input type="datetime-local" name="departure_time" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($currentFlight['Departure_Time'])); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Arrival Time *</label>
                        <input type="datetime-local" name="arrival_time" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($currentFlight['Arrival_Time'])); ?>" required>
                    </div>
                </div>
                
                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">Update Flight</button>
                    <button type="button" class="btn btn-danger" onclick="deleteFlight('<?php echo $currentFlight['Flight_Number']; ?>')">Delete Flight</button>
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
                <h2>All Flights</h2>
                <p>Complete list of scheduled flights</p>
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
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($flights) > 0): ?>
                            <?php foreach ($flights as $index => $flight): ?>
                            <tr>
                                <td><strong><?php echo $flight['Flight_Number']; ?></strong></td>
                                <td>
                                    <?php echo $flight['route_desc']; ?><br>
                                    <small><?php echo $flight['Distance']; ?> km</small>
                                </td>
                                <td><?php echo $flight['aircraft_model']; ?></td>
                                <td><?php echo formatDateTime($flight['Departure_Time']); ?></td>
                                <td><?php echo formatDateTime($flight['Arrival_Time']); ?></td>
                                <td>₹<?php echo number_format($flight['Base_Fare'], 2); ?></td>
                                <td>
                                    <a href="?record=<?php echo $index; ?><?php echo $searchTerm ? '&search='.$searchTerm : ''; ?>" class="btn btn-sm btn-primary">View/Edit</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" style="text-align: center; color: #6b7280;">No flights found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2026 Airline Reservation System | Flight Management</p>
    </div>

    <form id="deleteForm" method="POST" style="display: none;">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="flight_number" id="deleteFlightNumber">
    </form>

    <script>
        function deleteFlight(number) {
            if (confirm('Are you sure you want to delete this flight? This will also delete all associated bookings.')) {
                document.getElementById('deleteFlightNumber').value = number;
                document.getElementById('deleteForm').submit();
            }
        }
    </script>
</body>
</html>
