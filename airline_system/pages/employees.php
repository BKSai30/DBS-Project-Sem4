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
                $emp_id = 'E' . sprintf('%03d', rand(100, 999));
                $first_name = sanitize($_POST['first_name']);
                $last_name = sanitize($_POST['last_name']);
                $salary = sanitize($_POST['salary']);
                $staff_category = sanitize($_POST['staff_category']);
                $hire_date = sanitize($_POST['hire_date']);
                
                $sql = "INSERT INTO Employee (Emp_Id, First_Name, Last_Name, Salary, Staff_Category, Hire_Date) 
                        VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssdss", $emp_id, $first_name, $last_name, $salary, $staff_category, $hire_date);
                
                if ($stmt->execute()) {
                    $message = "Employee added successfully! ID: $emp_id";
                } else {
                    $error = "Error: " . $conn->error;
                }
                break;
                
            case 'update':
                $emp_id = sanitize($_POST['emp_id']);
                $first_name = sanitize($_POST['first_name']);
                $last_name = sanitize($_POST['last_name']);
                $salary = sanitize($_POST['salary']);
                $staff_category = sanitize($_POST['staff_category']);
                $hire_date = sanitize($_POST['hire_date']);
                
                $sql = "UPDATE Employee SET First_Name=?, Last_Name=?, Salary=?, Staff_Category=?, Hire_Date=? WHERE Emp_Id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssdsss", $first_name, $last_name, $salary, $staff_category, $hire_date, $emp_id);
                
                if ($stmt->execute()) {
                    $message = "Employee updated successfully!";
                } else {
                    $error = "Error: " . $conn->error;
                }
                break;
                
            case 'delete':
                $emp_id = sanitize($_POST['emp_id']);
                $sql = "DELETE FROM Employee WHERE Emp_Id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $emp_id);
                
                if ($stmt->execute()) {
                    $message = "Employee deleted successfully!";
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
    $whereClause = "WHERE Emp_Id LIKE '%$searchTerm%' OR First_Name LIKE '%$searchTerm%' OR Last_Name LIKE '%$searchTerm%' OR Staff_Category LIKE '%$searchTerm%'";
}

$query = "SELECT * FROM Employee $whereClause ORDER BY Emp_Id";
$result = $conn->query($query);
$totalRecords = $result->num_rows;

$employees = [];
while($row = $result->fetch_assoc()) {
    $employees[] = $row;
}

$currentEmployee = isset($employees[$recordNumber]) ? $employees[$recordNumber] : ($totalRecords > 0 ? $employees[0] : null);
if ($currentEmployee) {
    $recordNumber = array_search($currentEmployee, $employees);
}

// Get employee statistics
$stats = [];
$stats['pilots'] = $conn->query("SELECT COUNT(*) as count FROM Employee WHERE Staff_Category = 'Pilot'")->fetch_assoc()['count'];
$stats['attendants'] = $conn->query("SELECT COUNT(*) as count FROM Employee WHERE Staff_Category = 'Flight Attendant'")->fetch_assoc()['count'];
$stats['ground'] = $conn->query("SELECT COUNT(*) as count FROM Employee WHERE Staff_Category = 'Ground Staff'")->fetch_assoc()['count'];
$stats['avg_salary'] = $conn->query("SELECT AVG(Salary) as avg FROM Employee")->fetch_assoc()['avg'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management - Airline Reservation System</title>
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
                <a href="tickets.php">Tickets</a>
                <a href="booking.php">New Booking</a>
                <a href="employees.php" class="active">Employees</a>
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

        <!-- Employee Statistics -->
        <div class="dashboard-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="stat-card" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">
                <h3>Pilots</h3>
                <div class="stat-value"><?php echo $stats['pilots']; ?></div>
                <div class="stat-label">Certified pilots</div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);">
                <h3>Flight Attendants</h3>
                <div class="stat-value"><?php echo $stats['attendants']; ?></div>
                <div class="stat-label">Cabin crew</div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%);">
                <h3>Ground Staff</h3>
                <div class="stat-value"><?php echo $stats['ground']; ?></div>
                <div class="stat-label">Support staff</div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                <h3>Avg Salary</h3>
                <div class="stat-value">₹<?php echo number_format($stats['avg_salary'], 0); ?></div>
                <div class="stat-label">Monthly average</div>
            </div>
        </div>

        <!-- Search Section -->
        <div class="card">
            <div class="card-header">
                <h2>Search Employees</h2>
            </div>
            <form method="GET" action="" class="search-container">
                <input type="text" name="search" class="form-control" placeholder="Search by ID, Name, or Category..." value="<?php echo $searchTerm; ?>">
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if ($searchTerm): ?>
                    <a href="employees.php" class="btn btn-warning">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Add New Employee -->
        <div class="card">
            <div class="card-header">
                <h2>Add New Employee</h2>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="action" value="insert">
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" class="form-control" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Salary (₹) *</label>
                        <input type="number" step="0.01" name="salary" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Staff Category *</label>
                        <select name="staff_category" class="form-control" required>
                            <option value="">Select Category</option>
                            <option value="Pilot">Pilot</option>
                            <option value="Flight Attendant">Flight Attendant</option>
                            <option value="Ground Staff">Ground Staff</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Hire Date *</label>
                        <input type="date" name="hire_date" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-success">Add Employee</button>
            </form>
        </div>

        <!-- Current Record View/Edit -->
        <?php if ($currentEmployee): ?>
        <div class="card">
            <div class="card-header">
                <h2>Employee Details</h2>
                <p>Viewing record <?php echo ($recordNumber + 1); ?> of <?php echo $totalRecords; ?></p>
            </div>
            
            <form method="POST" action="">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="emp_id" value="<?php echo $currentEmployee['Emp_Id']; ?>">
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Employee ID</label>
                        <input type="text" class="form-control" value="<?php echo $currentEmployee['Emp_Id']; ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Staff Category *</label>
                        <select name="staff_category" class="form-control" required>
                            <option value="Pilot" <?php echo $currentEmployee['Staff_Category'] == 'Pilot' ? 'selected' : ''; ?>>Pilot</option>
                            <option value="Flight Attendant" <?php echo $currentEmployee['Staff_Category'] == 'Flight Attendant' ? 'selected' : ''; ?>>Flight Attendant</option>
                            <option value="Ground Staff" <?php echo $currentEmployee['Staff_Category'] == 'Ground Staff' ? 'selected' : ''; ?>>Ground Staff</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" class="form-control" value="<?php echo $currentEmployee['First_Name']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" class="form-control" value="<?php echo $currentEmployee['Last_Name']; ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Salary (₹) *</label>
                        <input type="number" step="0.01" name="salary" class="form-control" value="<?php echo $currentEmployee['Salary']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Hire Date *</label>
                        <input type="date" name="hire_date" class="form-control" value="<?php echo $currentEmployee['Hire_Date']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Years of Service</label>
                        <input type="text" class="form-control" value="<?php echo date_diff(date_create($currentEmployee['Hire_Date']), date_create('today'))->y; ?> years" readonly>
                    </div>
                </div>
                
                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">Update Employee</button>
                    <button type="button" class="btn btn-danger" onclick="deleteEmployee('<?php echo $currentEmployee['Emp_Id']; ?>')">Delete Employee</button>
                </div>
            </form>
            
            <!-- Assigned Flights -->
            <?php
            $assignedFlights = $conn->query("SELECT af.Flight_Number, af.Assignment_Date, f.Departure_Time,
                                                    CONCAT(a1.Airport_Code, ' → ', a2.Airport_Code) as route
                                             FROM Assign_Flight af
                                             JOIN Flight f ON af.Flight_Number = f.Flight_Number
                                             JOIN Route r ON f.Route_Id = r.Route_Id
                                             JOIN Airport a1 ON r.Source_Airport_Code = a1.Airport_Code
                                             JOIN Airport a2 ON r.Destination_Airport_Code = a2.Airport_Code
                                             WHERE af.Emp_Id = '{$currentEmployee['Emp_Id']}'
                                             ORDER BY af.Assignment_Date DESC");
            if ($assignedFlights->num_rows > 0):
            ?>
            <div style="margin-top: 30px;">
                <h3 style="color: var(--dark-color); margin-bottom: 15px;">✈️ Assigned Flights</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Flight Number</th>
                                <th>Route</th>
                                <th>Departure Time</th>
                                <th>Assignment Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($flight = $assignedFlights->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?php echo $flight['Flight_Number']; ?></strong></td>
                                <td><?php echo $flight['route']; ?></td>
                                <td><?php echo formatDateTime($flight['Departure_Time']); ?></td>
                                <td><?php echo formatDate($flight['Assignment_Date']); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
            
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
                <h2>All Employees</h2>
                <p>Complete employee roster</p>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Salary</th>
                            <th>Hire Date</th>
                            <th>Years of Service</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($employees) > 0): ?>
                            <?php foreach ($employees as $index => $employee): ?>
                            <tr>
                                <td><strong><?php echo $employee['Emp_Id']; ?></strong></td>
                                <td><?php echo $employee['First_Name'] . ' ' . $employee['Last_Name']; ?></td>
                                <td>
                                    <?php
                                    $badgeClass = '';
                                    switch($employee['Staff_Category']) {
                                        case 'Pilot': $badgeClass = 'badge-info'; break;
                                        case 'Flight Attendant': $badgeClass = 'badge-success'; break;
                                        case 'Ground Staff': $badgeClass = 'badge-warning'; break;
                                    }
                                    ?>
                                    <span class="badge <?php echo $badgeClass; ?>"><?php echo $employee['Staff_Category']; ?></span>
                                </td>
                                <td>₹<?php echo number_format($employee['Salary'], 2); ?></td>
                                <td><?php echo formatDate($employee['Hire_Date']); ?></td>
                                <td><?php echo date_diff(date_create($employee['Hire_Date']), date_create('today'))->y; ?> years</td>
                                <td>
                                    <a href="?record=<?php echo $index; ?><?php echo $searchTerm ? '&search='.$searchTerm : ''; ?>" class="btn btn-sm btn-primary">View/Edit</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" style="text-align: center; color: #6b7280;">No employees found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2026 Airline Reservation System | Employee Management</p>
    </div>

    <form id="deleteForm" method="POST" style="display: none;">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="emp_id" id="deleteEmpId">
    </form>

    <script>
        function deleteEmployee(id) {
            if (confirm('Are you sure you want to delete this employee?')) {
                document.getElementById('deleteEmpId').value = id;
                document.getElementById('deleteForm').submit();
            }
        }
    </script>
</body>
</html>
