<?php

session_start();

require_once 'db_connect.php';

function hashPassword(string $password): string {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verifyPassword(string $password, string $hash): bool {
    return password_verify($password, $hash);
}

function dbAuthenticateUser(string $username, string $password, string $role): ?array {
    global $db;
    
    if (!$db->isConnected()) {
        return null;
    }
    
    $stmt = $db->prepare("SELECT * FROM Users WHERE Username = ? AND Role = ?");
    $stmt->bind_param("ss", $username, $role);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        if (verifyPassword($password, $row['Password']) || $row['Password'] === $password) {
            return $row;
        }
    }
    
    return null;
}

function dbGetPassengers(?string $search = null, int $page = 1, int $perPage = 5): array {
    global $db;
    
    if (!$db->isConnected()) {
        return [];
    }
    
    $offset = ($page - 1) * $perPage;
    
    if ($search) {
        $searchTerm = "%$search%";
        $stmt = $db->prepare("SELECT p.*, a.Street, a.City, a.Zip_Code 
                              FROM Passenger p 
                              LEFT JOIN Addresses a ON p.Address_ID = a.Address_ID 
                              WHERE p.Passenger_ID LIKE ? OR p.First_Name LIKE ? OR p.Last_Name LIKE ? OR p.Email LIKE ?
                              LIMIT ? OFFSET ?");
        $stmt->bind_param("ssssii", $searchTerm, $searchTerm, $searchTerm, $searchTerm, $perPage, $offset);
    } else {
        $stmt = $db->prepare("SELECT p.*, a.Street, a.City, a.Zip_Code 
                              FROM Passenger p 
                              LEFT JOIN Addresses a ON p.Address_ID = a.Address_ID
                              LIMIT ? OFFSET ?");
        $stmt->bind_param("ii", $perPage, $offset);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $passengers = [];
    while ($row = $result->fetch_assoc()) {
        $passengers[] = $row;
    }
    
    return $passengers;
}

function dbGetPassengersCount(?string $search = null): int {
    global $db;
    
    if (!$db->isConnected()) {
        return 0;
    }
    
    if ($search) {
        $searchTerm = "%$search%";
        $stmt = $db->prepare("SELECT COUNT(*) as cnt FROM Passenger 
                              WHERE Passenger_ID LIKE ? OR First_Name LIKE ? OR Last_Name LIKE ? OR Email LIKE ?");
        $stmt->bind_param("ssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm);
    } else {
        $stmt = $db->prepare("SELECT COUNT(*) as cnt FROM Passenger");
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    return $row['cnt'] ?? 0;
}

function dbGetFlights(?string $origin = null, ?string $destination = null): array {
    global $db;
    
    if (!$db->isConnected()) {
        return [];
    }
    
    $sql = "SELECT f.*, a.Aircraft_Type, a.Model_Name, a.Capacity,
            (SELECT COUNT(*) FROM Ticket t WHERE t.Flight_No = f.Flight_No AND t.Status = 'Confirmed') as Booked_Seats
            FROM Flight f 
            JOIN Aircraft a ON f.Aircraft_ID = a.Aircraft_ID
            WHERE 1=1";
    
    $params = [];
    $types = "";
    
    if ($origin) {
        $sql .= " AND f.Origin LIKE ?";
        $params[] = "%$origin%";
        $types .= "s";
    }
    
    if ($destination) {
        $sql .= " AND f.Destination LIKE ?";
        $params[] = "%$destination%";
        $types .= "s";
    }
    
    $sql .= " ORDER BY f.Departure_Time";
    
    $stmt = $db->prepare($sql);
    
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $flights = [];
    while ($row = $result->fetch_assoc()) {
        $flights[] = $row;
    }
    
    return $flights;
}

function dbGetTickets(?string $passengerId = null): array {
    global $db;
    
    if (!$db->isConnected()) {
        return [];
    }
    
    if ($passengerId) {
        $stmt = $db->prepare("SELECT t.*, p.First_Name, p.Last_Name, p.Email, 
                              f.Origin, f.Destination, f.Departure_Time, f.Arrival_Time
                              FROM Ticket t
                              JOIN Passenger p ON t.Passenger_ID = p.Passenger_ID
                              JOIN Flight f ON t.Flight_No = f.Flight_No
                              WHERE t.Passenger_ID = ?
                              ORDER BY t.Booking_Date DESC");
        $stmt->bind_param("s", $passengerId);
    } else {
        $stmt = $db->prepare("SELECT t.*, p.First_Name, p.Last_Name, p.Email, 
                              f.Origin, f.Destination, f.Departure_Time, f.Arrival_Time
                              FROM Ticket t
                              JOIN Passenger p ON t.Passenger_ID = p.Passenger_ID
                              JOIN Flight f ON t.Flight_No = f.Flight_No
                              ORDER BY t.Booking_Date DESC");
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $tickets = [];
    while ($row = $result->fetch_assoc()) {
        $tickets[] = $row;
    }
    
    return $tickets;
}

function dbGetStaff(): array {
    global $db;
    
    if (!$db->isConnected()) {
        return [];
    }
    
    $stmt = $db->prepare("SELECT e.*, a.Street, a.City, a.Zip_Code,
                          CASE 
                            WHEN p.License_Number IS NOT NULL THEN 'Pilot'
                            WHEN fa.Certification IS NOT NULL THEN 'Flight Attendant'
                            ELSE 'Ground Staff'
                          END as Employee_Type
                          FROM Employee e
                          LEFT JOIN Addresses a ON e.Address_ID = a.Address_ID
                          LEFT JOIN Pilot p ON e.Employee_ID = p.Employee_ID
                          LEFT JOIN Flight_Attendant fa ON e.Employee_ID = fa.Employee_ID
                          LEFT JOIN Ground_Staff gs ON e.Employee_ID = gs.Employee_ID
                          ORDER BY e.Last_Name");
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $staff = [];
    while ($row = $result->fetch_assoc()) {
        $staff[] = $row;
    }
    
    return $staff;
}

function dbGetEmployeeById(string $employeeId): ?array {
    global $db;
    
    if (!$db->isConnected()) {
        return null;
    }
    
    $stmt = $db->prepare("SELECT e.*, a.Street, a.City, a.Zip_Code
                          FROM Employee e
                          LEFT JOIN Addresses a ON e.Address_ID = a.Address_ID
                          WHERE e.Employee_ID = ?");
    $stmt->bind_param("s", $employeeId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    return $result->fetch_assoc() ?: null;
}

function dbGetFlightCrew(string $flightNo): array {
    global $db;
    
    if (!$db->isConnected()) {
        return [];
    }
    
    $stmt = $db->prepare("SELECT fc.*, e.First_Name, e.Last_Name, e.Email, e.Phone, e.Salary
                          FROM Flight_Crew fc
                          JOIN Employee e ON fc.Employee_ID = e.Employee_ID
                          WHERE fc.Flight_No = ?
                          ORDER BY fc.Role");
    $stmt->bind_param("s", $flightNo);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $crew = [];
    while ($row = $result->fetch_assoc()) {
        $crew[] = $row;
    }
    
    return $crew;
}

function dbGetAvailableCrew(string $flightNo, string $date): array {
    global $db;
    
    if (!$db->isConnected()) {
        return [];
    }
    
    $stmt = $db->prepare("SELECT e.Employee_ID, e.First_Name, e.Last_Name, e.Email, e.Salary, e.Employee_Type
                          FROM Employee e
                          WHERE e.Employee_ID NOT IN (
                              SELECT fc.Employee_ID FROM Flight_Crew fc 
                              WHERE fc.Flight_No = ? AND fc.Assigned_Date = ?
                          )
                          ORDER BY e.Last_Name");
    $stmt->bind_param("ss", $flightNo, $date);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $crew = [];
    while ($row = $result->fetch_assoc()) {
        $crew[] = $row;
    }
    
    return $crew;
}

function dbAssignCrew(string $flightNo, string $employeeId, string $role, string $date): array {
    global $db;
    
    if (!$db->isConnected()) {
        return ['success' => false, 'message' => 'Database not connected'];
    }
    
    $stmt = $db->prepare("INSERT INTO Flight_Crew (Flight_No, Employee_ID, Role, Assigned_Date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $flightNo, $employeeId, $role, $date);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => "Crew member assigned successfully"];
    }
    
    return ['success' => false, 'message' => "Failed to assign crew: " . $db->getLastError()];
}

function dbRemoveCrew(int $assignmentId): array {
    global $db;
    
    if (!$db->isConnected()) {
        return ['success' => false, 'message' => 'Database not connected'];
    }
    
    $stmt = $db->prepare("DELETE FROM Flight_Crew WHERE Assignment_ID = ?");
    $stmt->bind_param("i", $assignmentId);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => "Crew member removed successfully"];
    }
    
    return ['success' => false, 'message' => "Failed to remove crew"];
}

function dbGetTicketFare(string $ticketNumber): ?float {
    global $db;
    
    if (!$db->isConnected()) {
        return null;
    }
    
    $stmt = $db->prepare("SELECT Fare FROM Ticket WHERE Ticket_Number = ?");
    $stmt->bind_param("s", $ticketNumber);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $row = $result->fetch_assoc();
    return $row ? floatval($row['Fare']) : null;
}

function dbAddTicket(string $ticketNumber, string $passengerId, string $flightNo, float $fare, string $seatType): array {
    global $db;
    
    if (!$db->isConnected()) {
        return ['success' => false, 'message' => 'Database not connected'];
    }
    
    $db->beginTransaction();
    
    try {
        $stmtCheck = $db->prepare("SELECT Capacity, 
            (SELECT COUNT(*) FROM Ticket WHERE Flight_No = ? AND Status = 'Confirmed') as Booked
            FROM Flight f JOIN Aircraft a ON f.Aircraft_ID = a.Aircraft_ID
            WHERE f.Flight_No = ?");
        $stmtCheck->bind_param("ss", $flightNo, $flightNo);
        $stmtCheck->execute();
        $checkResult = $stmtCheck->get_result();
        $flightData = $checkResult->fetch_assoc();
        
        if (!$flightData) {
            throw new Exception("Flight not found");
        }
        
        if ($flightData['Booked'] >= $flightData['Capacity']) {
            throw new Exception("Flight is full. Maximum capacity reached.");
        }
        
        $stmt = $db->prepare("INSERT INTO Ticket (Ticket_Number, Passenger_ID, Flight_No, Fare, Seat_Type) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssds", $ticketNumber, $passengerId, $flightNo, $fare, $seatType);
        
        if (!$stmt->execute()) {
            throw new Exception("Failed to add ticket");
        }
        
        $db->commit();
        return ['success' => true, 'message' => "Ticket $ticketNumber added successfully. Flight has " . ($flightData['Capacity'] - $flightData['Booked'] - 1) . " seats remaining."];
        
    } catch (Exception $e) {
        $db->rollback();
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

function dbUpdateTicket(string $ticketNumber, ?string $passengerId, ?string $flightNo, ?float $fare, ?string $seatType): array {
    global $db;
    
    if (!$db->isConnected()) {
        return ['success' => false, 'message' => 'Database not connected'];
    }
    
    $updates = [];
    $params = [];
    $types = "";
    
    if ($passengerId !== null && $passengerId !== '') {
        $updates[] = "Passenger_ID = ?";
        $params[] = $passengerId;
        $types .= "s";
    }
    
    if ($flightNo !== null && $flightNo !== '') {
        $updates[] = "Flight_No = ?";
        $params[] = $flightNo;
        $types .= "s";
    }
    
    if ($fare !== null && $fare > 0) {
        $updates[] = "Fare = ?";
        $params[] = $fare;
        $types .= "d";
    }
    
    if ($seatType !== null && $seatType !== '') {
        $updates[] = "Seat_Type = ?";
        $params[] = $seatType;
        $types .= "s";
    }
    
    if (empty($updates)) {
        return ['success' => false, 'message' => 'No fields to update'];
    }
    
    $params[] = $ticketNumber;
    $types .= "s";
    
    $sql = "UPDATE Ticket SET " . implode(", ", $updates) . " WHERE Ticket_Number = ?";
    
    $stmt = $db->prepare($sql);
    $stmt->bind_param($types, ...$params);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => "Ticket $ticketNumber updated successfully"];
    }
    
    return ['success' => false, 'message' => "Failed to update ticket"];
}

function dbDeleteTicket(string $ticketNumber): array {
    global $db;
    
    if (!$db->isConnected()) {
        return ['success' => false, 'message' => 'Database not connected'];
    }
    
    $stmt = $db->prepare("DELETE FROM Ticket WHERE Ticket_Number = ?");
    $stmt->bind_param("s", $ticketNumber);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => "Ticket $ticketNumber deleted successfully"];
    }
    
    return ['success' => false, 'message' => "Failed to delete ticket"];
}

function calculateTotalBill(float $baseFare): array {
    $gst = $baseFare * 0.12;
    $convenienceFee = 1500;
    $total = $baseFare + $gst + $convenienceFee;
    
    return [
        'base_fare' => $baseFare,
        'gst' => $gst,
        'gst_rate' => 12,
        'convenience_fee' => $convenienceFee,
        'total' => $total
    ];
}

function calculatePayroll(float $monthlySalary): array {
    $taxRate = 0;
    $taxDeduction = 0;
    $netPay = $monthlySalary;
    
    if ($monthlySalary > 100000) {
        $taxRate = 20;
        $taxDeduction = $monthlySalary * 0.20;
    } elseif ($monthlySalary > 50000) {
        $taxRate = 10;
        $taxDeduction = $monthlySalary * 0.10;
    } elseif ($monthlySalary > 0) {
        $taxRate = 5;
        $taxDeduction = $monthlySalary * 0.05;
    }
    
    $netPay = $monthlySalary - $taxDeduction;
    
    return [
        'monthly_salary' => $monthlySalary,
        'tax_rate' => $taxRate,
        'tax_deduction' => $taxDeduction,
        'net_pay' => $netPay
    ];
}

function requireLogin(): void {
    if (!isset($_SESSION['user_role'])) {
        header('Location: login.php');
        exit;
    }
}

function getUserRole(): string {
    return $_SESSION['user_role'] ?? '';
}

function getUserName(): string {
    return $_SESSION['user_name'] ?? 'User';
}

function getPassengerId(): string {
    return $_SESSION['passenger_id'] ?? '';
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'login') {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $role = $_POST['role'] ?? '';
        
        if ($db_connected) {
            $user = dbAuthenticateUser($username, $password, $role);
            if ($user) {
                $_SESSION['user_role'] = $user['Role'];
                $_SESSION['user_name'] = $user['Display_Name'];
                $_SESSION['username'] = $user['Username'];
                
                if ($role === 'passenger') {
                    $stmt = $db->prepare("SELECT Passenger_ID FROM Passenger WHERE Username = ?");
                    $stmt->bind_param("s", $username);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    if ($row = $result->fetch_assoc()) {
                        $_SESSION['passenger_id'] = $row['Passenger_ID'];
                    }
                }
                
                if ($user['Role'] === 'passenger') {
                    header('Location: customer_dashboard.php');
                } else {
                    header('Location: staff_dashboard.php');
                }
                exit;
            } else {
                $loginError = 'Invalid credentials. Please try again.';
            }
        } else {
            $mockUsers = [
                'passenger' => ['username' => 'passenger', 'password' => 'pass123', 'role' => 'passenger', 'name' => 'Aarav Sharma'],
                'staff' => ['username' => 'staff', 'password' => 'staff123', 'role' => 'staff', 'name' => 'Admin Staff']
            ];
            
            if (isset($mockUsers[$role]) && $mockUsers[$role]['username'] === $username && $mockUsers[$role]['password'] === $password) {
                $_SESSION['user_role'] = $role;
                $_SESSION['user_name'] = $mockUsers[$role]['name'];
                $_SESSION['username'] = $username;
                
                if ($role === 'passenger') {
                    $_SESSION['passenger_id'] = 'P001';
                }
                
                if ($role === 'passenger') {
                    header('Location: customer_dashboard.php');
                } else {
                    header('Location: staff_dashboard.php');
                }
                exit;
            } else {
                $loginError = 'Invalid credentials. Please try again.';
            }
        }
    }
    
    if ($action === 'logout') {
        session_destroy();
        header('Location: login.php');
        exit;
    }
    
    if (!in_array($action, ['login', 'logout', 'calculate_bill', 'calculate_payroll']) && getUserRole() !== 'staff') {
        $message = 'Access denied. Staff only.';
        $messageType = 'error';
    } else {
        
        if ($action === 'add_ticket') {
            $ticketNumber = trim($_POST['ticket_number'] ?? '');
            $passengerId = trim($_POST['passenger_id'] ?? '');
            $flightNo = trim($_POST['flight_no'] ?? '');
            $fare = floatval($_POST['fare'] ?? 0);
            $seatType = trim($_POST['seat_type'] ?? '');
            
            if ($ticketNumber === '' || $passengerId === '' || $flightNo === '' || $fare <= 0 || $seatType === '') {
                $message = 'All fields are required and fare must be greater than 0.';
                $messageType = 'error';
            } elseif ($db_connected) {
                $result = dbAddTicket($ticketNumber, $passengerId, $flightNo, $fare, $seatType);
                $message = $result['message'];
                $messageType = $result['success'] ? 'success' : 'error';
            } else {
                $message = "Demo mode: Ticket would be added (database not connected)";
                $messageType = 'success';
            }
        }
        
        if ($action === 'update_ticket') {
            $ticketNumber = trim($_POST['ticket_number'] ?? '');
            $passengerId = trim($_POST['passenger_id'] ?? '');
            $flightNo = trim($_POST['flight_no'] ?? '');
            $fare = floatval($_POST['fare'] ?? 0);
            $seatType = trim($_POST['seat_type'] ?? '');
            
            if ($ticketNumber === '') {
                $message = 'Ticket Number is required for update.';
                $messageType = 'error';
            } elseif ($db_connected) {
                $result = dbUpdateTicket($ticketNumber, $passengerId ?: null, $flightNo ?: null, $fare > 0 ? $fare : null, $seatType ?: null);
                $message = $result['message'];
                $messageType = $result['success'] ? 'success' : 'error';
            } else {
                $message = "Demo mode: Ticket would be updated (database not connected)";
                $messageType = 'success';
            }
        }
        
        if ($action === 'delete_ticket') {
            $ticketNumber = trim($_POST['ticket_number'] ?? '');
            
            if ($ticketNumber === '') {
                $message = 'Ticket Number is required for deletion.';
                $messageType = 'error';
            } elseif ($db_connected) {
                $result = dbDeleteTicket($ticketNumber);
                $message = $result['message'];
                $messageType = $result['success'] ? 'success' : 'error';
            } else {
                $message = "Demo mode: Ticket would be deleted (database not connected)";
                $messageType = 'success';
            }
        }
        
        if ($action === 'calculate_bill') {
            $ticketNumber = trim($_POST['ticket_number'] ?? '');
            
            if ($ticketNumber === '') {
                $billMessage = 'Please enter a Ticket Number.';
                $billMessageType = 'error';
            } else {
                $fare = null;
                if ($db_connected) {
                    $fare = dbGetTicketFare($ticketNumber);
                }
                
                if ($fare !== null) {
                    $billData = calculateTotalBill($fare);
                    $billMessage = "Ticket $ticketNumber<br>
                        Base Fare: &#8377;" . number_format($billData['base_fare'], 2) . "<br>
                        GST (12%): &#8377;" . number_format($billData['gst'], 2) . "<br>
                        Convenience Fee: &#8377;" . number_format($billData['convenience_fee'], 2) . "<br>
                        <strong>Total: &#8377;" . number_format($billData['total'], 2) . "</strong>";
                    $billMessageType = 'success';
                } else {
                    $billMessage = "Ticket $ticketNumber not found.";
                    $billMessageType = 'error';
                }
            }
        }
        
        if ($action === 'calculate_payroll' && getUserRole() === 'staff') {
            $employeeId = trim($_POST['employee_id'] ?? '');
            
            if ($employeeId === '') {
                $payrollMessage = 'Please enter an Employee ID.';
                $payrollMessageType = 'error';
            } else {
                $employee = null;
                if ($db_connected) {
                    $employee = dbGetEmployeeById($employeeId);
                }
                
                if ($employee) {
                    $salary = floatval($employee['Salary'] ?? 0);
                    $payrollData = calculatePayroll($salary);
                    $payrollMessage = array_merge($employee, $payrollData);
                    $payrollMessageType = 'success';
                } else {
                    $payrollMessage = "Employee $employeeId not found.";
                    $payrollMessageType = 'error';
                }
            }
        }
        
        if ($action === 'assign_crew') {
            $flightNo = trim($_POST['flight_no'] ?? '');
            $employeeId = trim($_POST['employee_id'] ?? '');
            $role = trim($_POST['role'] ?? '');
            $date = trim($_POST['assigned_date'] ?? date('Y-m-d'));
            
            if ($flightNo === '' || $employeeId === '' || $role === '') {
                $message = 'All fields are required for crew assignment.';
                $messageType = 'error';
            } elseif ($db_connected) {
                $result = dbAssignCrew($flightNo, $employeeId, $role, $date);
                $message = $result['message'];
                $messageType = $result['success'] ? 'success' : 'error';
            } else {
                $message = "Demo mode: Crew would be assigned (database not connected)";
                $messageType = 'success';
            }
        }
        
        if ($action === 'remove_crew') {
            $assignmentId = intval($_POST['assignment_id'] ?? 0);
            
            if ($assignmentId === 0) {
                $message = 'Invalid assignment ID.';
                $messageType = 'error';
            } elseif ($db_connected) {
                $result = dbRemoveCrew($assignmentId);
                $message = $result['message'];
                $messageType = $result['success'] ? 'success' : 'error';
            } else {
                $message = "Demo mode: Crew would be removed (database not connected)";
                $messageType = 'success';
            }
        }
    }
}

$searchQuery = trim($_GET['search'] ?? '');
$currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 5;

if ($db_connected) {
    $passengers = dbGetPassengers($searchQuery, $currentPage, $perPage);
    $totalRecords = dbGetPassengersCount($searchQuery);
    $tickets = getUserRole() === 'passenger' ? dbGetTickets(getPassengerId()) : dbGetTickets();
    $staff = dbGetStaff();
} else {
    $passengers = [
        ['Passenger_ID' => 'P001', 'First_Name' => 'Aarav', 'Last_Name' => 'Sharma', 'Email' => 'aarav.sharma@email.com', 'Phone' => '9876543210'],
        ['Passenger_ID' => 'P002', 'First_Name' => 'Priya', 'Last_Name' => 'Patel', 'Email' => 'priya.patel@email.com', 'Phone' => '9876543211'],
        ['Passenger_ID' => 'P003', 'First_Name' => 'Rohan', 'Last_Name' => 'Gupta', 'Email' => 'rohan.gupta@email.com', 'Phone' => '9876543212'],
    ];
    $totalRecords = count($passengers);
    $tickets = [
        ['Ticket_Number' => 'TK1001', 'Passenger_ID' => 'P001', 'Flight_No' => 'AI-302', 'Fare' => 5500, 'Seat_Type' => 'Economy', 'Origin' => 'Delhi', 'Destination' => 'Mumbai'],
    ];
    $staff = [
        ['Employee_ID' => 'E001', 'First_Name' => 'Arjun', 'Last_Name' => 'Mehta', 'Salary' => 250000, 'Employee_Type' => 'Pilot'],
        ['Employee_ID' => 'E002', 'First_Name' => 'Kavitha', 'Last_Name' => 'Rao', 'Salary' => 250000, 'Employee_Type' => 'Pilot'],
        ['Employee_ID' => 'E003', 'First_Name' => 'Deepak', 'Last_Name' => 'Verma', 'Salary' => 35000, 'Employee_Type' => 'Ground_Staff'],
    ];
}

$totalPages = max(1, ceil($totalRecords / $perPage));
$currentPage = min($currentPage, $totalPages);
$offset = ($currentPage - 1) * $perPage;

$flightSearchOrigin = trim($_GET['origin'] ?? '');
$flightSearchDest = trim($_GET['destination'] ?? '');

if ($db_connected) {
    $flights = dbGetFlights($flightSearchOrigin, $flightSearchDest);
} else {
    $flights = [
        ['Flight_No' => 'AI-302', 'Origin' => 'Delhi', 'Destination' => 'Mumbai', 'Departure_Time' => '06:30:00', 'Arrival_Time' => '08:45:00', 'Price' => 5500, 'Status' => 'On Time', 'Capacity' => 180, 'Booked_Seats' => 45],
        ['Flight_No' => '6E-178', 'Origin' => 'Bangalore', 'Destination' => 'Chennai', 'Departure_Time' => '09:15:00', 'Arrival_Time' => '10:30:00', 'Price' => 3200, 'Status' => 'On Time', 'Capacity' => 150, 'Booked_Seats' => 30],
    ];
}