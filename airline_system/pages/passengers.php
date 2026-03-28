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
                $passenger_id = generatePassengerId($conn);
                $first_name = sanitize($_POST['first_name']);
                $m_initial = sanitize($_POST['m_initial']);
                $last_name = sanitize($_POST['last_name']);
                $street = sanitize($_POST['street']);
                $city = sanitize($_POST['city']);
                $zip_code = sanitize($_POST['zip_code']);
                $phone = sanitize($_POST['phone']);
                $dob = sanitize($_POST['dob']);
                $email = sanitize($_POST['email']);
                
                $sql = "INSERT INTO Passenger (Passenger_Id, First_Name, M_Initial, Last_Name, Street, City, Zip_Code, Phone_Number, Date_Of_Birth, Email) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssssssss", $passenger_id, $first_name, $m_initial, $last_name, $street, $city, $zip_code, $phone, $dob, $email);
                
                if ($stmt->execute()) {
                    $message = "Passenger added successfully! ID: $passenger_id";
                } else {
                    $error = "Error: " . $conn->error;
                }
                break;
                
            case 'update':
                $passenger_id = sanitize($_POST['passenger_id']);
                $first_name = sanitize($_POST['first_name']);
                $m_initial = sanitize($_POST['m_initial']);
                $last_name = sanitize($_POST['last_name']);
                $street = sanitize($_POST['street']);
                $city = sanitize($_POST['city']);
                $zip_code = sanitize($_POST['zip_code']);
                $phone = sanitize($_POST['phone']);
                $dob = sanitize($_POST['dob']);
                $email = sanitize($_POST['email']);
                
                $sql = "UPDATE Passenger SET First_Name=?, M_Initial=?, Last_Name=?, Street=?, City=?, Zip_Code=?, Phone_Number=?, Date_Of_Birth=?, Email=? WHERE Passenger_Id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssssssss", $first_name, $m_initial, $last_name, $street, $city, $zip_code, $phone, $dob, $email, $passenger_id);
                
                if ($stmt->execute()) {
                    $message = "Passenger updated successfully!";
                } else {
                    $error = "Error: " . $conn->error;
                }
                break;
                
            case 'delete':
                $passenger_id = sanitize($_POST['passenger_id']);
                $sql = "DELETE FROM Passenger WHERE Passenger_Id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $passenger_id);
                
                if ($stmt->execute()) {
                    $message = "Passenger deleted successfully!";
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
    $whereClause = "WHERE Passenger_Id LIKE '%$searchTerm%' OR First_Name LIKE '%$searchTerm%' OR Last_Name LIKE '%$searchTerm%' OR Phone_Number LIKE '%$searchTerm%' OR Email LIKE '%$searchTerm%'";
}

$query = "SELECT * FROM Passenger $whereClause ORDER BY Passenger_Id";
$result = $conn->query($query);
$totalRecords = $result->num_rows;

// Get specific record
$passengers = [];
while($row = $result->fetch_assoc()) {
    $passengers[] = $row;
}

$currentPassenger = isset($passengers[$recordNumber]) ? $passengers[$recordNumber] : ($totalRecords > 0 ? $passengers[0] : null);
if ($currentPassenger) {
    $recordNumber = array_search($currentPassenger, $passengers);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passenger Management - Airline Reservation System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>Airline Reservation System</h1>
            <nav class="nav-links">
                <a href="../index.php">Dashboard</a>
                <a href="passengers.php" class="active">Passengers</a>
                <a href="flights.php">Flights</a>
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
                <h2>Search Passengers</h2>
            </div>
            <form method="GET" action="" class="search-container">
                <input type="text" name="search" class="form-control" placeholder="Search by ID, Name, Phone, or Email..." value="<?php echo $searchTerm; ?>">
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if ($searchTerm): ?>
                    <a href="passengers.php" class="btn btn-warning">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Add New Passenger -->
        <div class="card">
            <div class="card-header">
                <h2>Add New Passenger</h2>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="action" value="insert">
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Middle Initial</label>
                        <input type="text" name="m_initial" class="form-control" maxlength="5">
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" class="form-control" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Street</label>
                        <input type="text" name="street" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Zip Code</label>
                        <input type="text" name="zip_code" class="form-control">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Date of Birth *</label>
                        <input type="date" name="dob" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                </div>
                <button type="submit" class="btn btn-success">Add Passenger</button>
            </form>
        </div>

        <!-- Current Record View/Edit -->
        <?php if ($currentPassenger): ?>
        <div class="card">
            <div class="card-header">
                <h2>Passenger Details</h2>
                <p>Viewing record <?php echo ($recordNumber + 1); ?> of <?php echo $totalRecords; ?></p>
            </div>
            
            <form method="POST" action="" id="updateForm">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="passenger_id" value="<?php echo $currentPassenger['Passenger_Id']; ?>">
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Passenger ID</label>
                        <input type="text" class="form-control" value="<?php echo $currentPassenger['Passenger_Id']; ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Age</label>
                        <input type="text" class="form-control" value="<?php echo calculateAge($currentPassenger['Date_Of_Birth']); ?> years" readonly>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" class="form-control" value="<?php echo $currentPassenger['First_Name']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Middle Initial</label>
                        <input type="text" name="m_initial" class="form-control" value="<?php echo $currentPassenger['M_Initial']; ?>" maxlength="5">
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" class="form-control" value="<?php echo $currentPassenger['Last_Name']; ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Street</label>
                        <input type="text" name="street" class="form-control" value="<?php echo $currentPassenger['Street']; ?>">
                    </div>
                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city" class="form-control" value="<?php echo $currentPassenger['City']; ?>">
                    </div>
                    <div class="form-group">
                        <label>Zip Code</label>
                        <input type="text" name="zip_code" class="form-control" value="<?php echo $currentPassenger['Zip_Code']; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo $currentPassenger['Phone_Number']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Date of Birth *</label>
                        <input type="date" name="dob" class="form-control" value="<?php echo $currentPassenger['Date_Of_Birth']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $currentPassenger['Email']; ?>">
                    </div>
                </div>
                
                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">Update Passenger</button>
                    <button type="button" class="btn btn-danger" onclick="deletePassenger('<?php echo $currentPassenger['Passenger_Id']; ?>')">Delete Passenger</button>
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
        <?php else: ?>
        <div class="card">
            <div class="alert alert-info">No passengers found. Please add a new passenger or modify your search.</div>
        </div>
        <?php endif; ?>

        <!-- All Records Table -->
        <div class="card">
            <div class="card-header">
                <h2>All Passengers</h2>
                <p>Complete list of registered passengers</p>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Address</th>
                            <th>DOB</th>
                            <th>Age</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($passengers) > 0): ?>
                            <?php foreach ($passengers as $index => $passenger): ?>
                            <tr>
                                <td><strong><?php echo $passenger['Passenger_Id']; ?></strong></td>
                                <td><?php echo $passenger['First_Name'] . ' ' . $passenger['M_Initial'] . ' ' . $passenger['Last_Name']; ?></td>
                                <td>
                                    <?php echo $passenger['Phone_Number']; ?><br>
                                    <small><?php echo $passenger['Email']; ?></small>
                                </td>
                                <td><?php echo $passenger['Street'] . ', ' . $passenger['City'] . ' ' . $passenger['Zip_Code']; ?></td>
                                <td><?php echo formatDate($passenger['Date_Of_Birth']); ?></td>
                                <td><?php echo calculateAge($passenger['Date_Of_Birth']); ?> years</td>
                                <td>
                                    <a href="?record=<?php echo $index; ?><?php echo $searchTerm ? '&search='.$searchTerm : ''; ?>" class="btn btn-sm btn-primary">View/Edit</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" style="text-align: center; color: #6b7280;">No passengers found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2026 Airline Reservation System | Passenger Management</p>
    </div>

    <form id="deleteForm" method="POST" style="display: none;">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="passenger_id" id="deletePassengerId">
    </form>

    <script>
        function deletePassenger(id) {
            if (confirm('Are you sure you want to delete this passenger? This will also delete all associated bookings.')) {
                document.getElementById('deletePassengerId').value = id;
                document.getElementById('deleteForm').submit();
            }
        }
    </script>
</body>
</html>
