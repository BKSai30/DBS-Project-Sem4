<?php

session_start();

require_once 'supabase_connect.php';

function supabaseSelect(array $client, string $table, ?string $filter = null): array
{
    $url = rtrim($client['url'], '/') . "/rest/v1/$table";
    if ($filter) {
        $url .= "?$filter";
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $client['headers'],
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode >= 200 && $httpCode < 300) {
        return json_decode($response, true) ?: [];
    }
    return [];
}

function supabaseInsert(array $client, string $table, array $data): array
{
    return supabaseRequest($client, $table, 'POST', $data);
}

function supabaseUpdate(array $client, string $table, array $data, string $eqColumn, string $eqValue): array
{
    $url = rtrim($client['url'], '/') . "/rest/v1/$table?$eqColumn=eq.$eqValue";

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $client['headers'],
        CURLOPT_CUSTOMREQUEST => 'PATCH',
        CURLOPT_POSTFIELDS => json_encode($data),
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ['success' => $httpCode >= 200 && $httpCode < 300, 'http_code' => $httpCode];
}

function supabaseDelete(array $client, string $table, string $eqColumn, string $eqValue): array
{
    $url = rtrim($client['url'], '/') . "/rest/v1/$table?$eqColumn=eq.$eqValue";

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $client['headers'],
        CURLOPT_CUSTOMREQUEST => 'DELETE',
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ['success' => $httpCode >= 200 && $httpCode < 300, 'http_code' => $httpCode];
}

function getMockPassengers(): array
{
    return [
        ['passenger_id' => 'P001', 'first_name' => 'Aarav',   'last_name' => 'Sharma', 'email' => 'aarav.sharma@email.com', 'phone' => '9876543210'],
        ['passenger_id' => 'P002', 'first_name' => 'Priya',   'last_name' => 'Patel',  'email' => 'priya.patel@email.com',  'phone' => '9876543211'],
        ['passenger_id' => 'P003', 'first_name' => 'Rohan',   'last_name' => 'Gupta',  'email' => 'rohan.gupta@email.com',  'phone' => '9876543212'],
        ['passenger_id' => 'P004', 'first_name' => 'Sneha',   'last_name' => 'Reddy',  'email' => 'sneha.reddy@email.com',  'phone' => '9876543213'],
        ['passenger_id' => 'P005', 'first_name' => 'Vikram',  'last_name' => 'Singh',  'email' => 'vikram.singh@email.com', 'phone' => '9876543214'],
        ['passenger_id' => 'P006', 'first_name' => 'Ananya',  'last_name' => 'Iyer',   'email' => 'ananya.iyer@email.com',  'phone' => '9876543215'],
        ['passenger_id' => 'P007', 'first_name' => 'Karthik', 'last_name' => 'Nair',   'email' => 'karthik.nair@email.com', 'phone' => '9876543216'],
        ['passenger_id' => 'P008', 'first_name' => 'Meera',   'last_name' => 'Joshi',  'email' => 'meera.joshi@email.com',  'phone' => '9876543217'],
        ['passenger_id' => 'P009', 'first_name' => 'Aditya',  'last_name' => 'Kumar',  'email' => 'aditya.kumar@email.com', 'phone' => '9876543218'],
        ['passenger_id' => 'P010', 'first_name' => 'Divya',   'last_name' => 'Menon',  'email' => 'divya.menon@email.com',  'phone' => '9876543219'],
    ];
}

function getMockFlights(): array
{
    return [
        ['flight_no' => 'AI-302', 'origin' => 'Delhi',     'destination' => 'Mumbai',    'departure' => '06:30', 'arrival' => '08:45', 'price' => 5500,  'status' => 'On Time'],
        ['flight_no' => '6E-178', 'origin' => 'Bangalore',  'destination' => 'Chennai',   'departure' => '09:15', 'arrival' => '10:30', 'price' => 3200,  'status' => 'On Time'],
        ['flight_no' => 'UK-810', 'origin' => 'Mumbai',     'destination' => 'Kolkata',   'departure' => '11:00', 'arrival' => '13:30', 'price' => 7800,  'status' => 'Delayed'],
        ['flight_no' => 'AI-505', 'origin' => 'Delhi',      'destination' => 'Hyderabad', 'departure' => '14:20', 'arrival' => '16:50', 'price' => 6200,  'status' => 'On Time'],
        ['flight_no' => 'SG-442', 'origin' => 'Chennai',    'destination' => 'Delhi',     'departure' => '16:00', 'arrival' => '18:45', 'price' => 5100,  'status' => 'Boarding'],
        ['flight_no' => 'AI-712', 'origin' => 'Kolkata',    'destination' => 'Mumbai',    'departure' => '19:30', 'arrival' => '22:15', 'price' => 8500,  'status' => 'On Time'],
        ['flight_no' => '6E-531', 'origin' => 'Hyderabad',  'destination' => 'Bangalore', 'departure' => '07:00', 'arrival' => '08:10', 'price' => 2800,  'status' => 'On Time'],
        ['flight_no' => 'UK-204', 'origin' => 'Mumbai',     'destination' => 'Goa',       'departure' => '10:45', 'arrival' => '12:00', 'price' => 4500,  'status' => 'On Time'],
    ];
}

function getMockStaff(): array
{
    return [
        ['employee_id' => 'S001', 'name' => 'Captain Arjun Mehta',  'position' => 'Pilot',        'salary' => 250000],
        ['employee_id' => 'S002', 'name' => 'Captain Kavitha Rao',  'position' => 'Pilot',        'salary' => 250000],
        ['employee_id' => 'S003', 'name' => 'Deepak Verma',         'position' => 'Ground-Staff', 'salary' => 35000],
        ['employee_id' => 'S004', 'name' => 'Ritu Sharma',          'position' => 'Ground-Staff', 'salary' => 35000],
        ['employee_id' => 'S005', 'name' => 'Officer Nikhil Joshi', 'position' => 'Ground-Staff', 'salary' => 40000],
    ];
}

function getMockTickets(): array
{
    if (isset($_SESSION['tickets'])) {
        return $_SESSION['tickets'];
    }

    $tickets = [
        ['ticket_number' => 'TK1001', 'passenger_id' => 'P001', 'flight_no' => 'AI-302', 'fare' => 5500,  'seat_type' => 'Economy'],
        ['ticket_number' => 'TK1002', 'passenger_id' => 'P002', 'flight_no' => '6E-178', 'fare' => 4200,  'seat_type' => 'Economy'],
        ['ticket_number' => 'TK1003', 'passenger_id' => 'P003', 'flight_no' => 'UK-810', 'fare' => 12000, 'seat_type' => 'Business'],
        ['ticket_number' => 'TK1004', 'passenger_id' => 'P004', 'flight_no' => 'AI-505', 'fare' => 8900,  'seat_type' => 'Premium Economy'],
        ['ticket_number' => 'TK1005', 'passenger_id' => 'P005', 'flight_no' => 'SG-442', 'fare' => 3800,  'seat_type' => 'Economy'],
    ];

    $_SESSION['tickets'] = $tickets;
    return $tickets;
}

function saveMockTickets(array $tickets): void
{
    $_SESSION['tickets'] = $tickets;
}

function getMockUsers(): array
{
    return [
        'passenger' => ['username' => 'passenger', 'password' => 'pass123', 'role' => 'passenger', 'name' => 'Aarav Sharma'],
        'staff'     => ['username' => 'staff',     'password' => 'staff123', 'role' => 'staff',    'name' => 'Admin Staff'],
    ];
}

function db_getPassengers(array $supabase, ?string $search = null): array
{
    $filter = $search ? "or(passenger_id.like.*$search*,first_name.like.*$search*,last_name.like.*$search*)" : "";
    return supabaseSelect($supabase, 'passenger', $filter);
}

function db_getFlights(array $supabase, ?string $search = null): array
{
    $filter = $search ? "or(flight_no.like.*$search*,origin.like.*$search*,destination.like.*$search*)" : "";
    return supabaseSelect($supabase, 'flight', $filter);
}

function db_getTickets(array $supabase): array
{
    return supabaseSelect($supabase, 'ticket');
}

function db_getStaff(array $supabase): array
{
    return supabaseSelect($supabase, 'employee');
}

function db_authenticateUser(array $supabase, string $username, string $password, string $role): ?array
{
    $filter = "and(username.eq.$username,password.eq.$password,role.eq.$role)";
    $users = supabaseSelect($supabase, 'users', $filter);
    return $users[0] ?? null;
}

function db_getTicketFare(array $supabase, string $ticketNumber): ?float
{
    $filter = "ticket_number=eq.$ticketNumber";
    $tickets = supabaseSelect($supabase, 'ticket', $filter);
    return isset($tickets[0]['fare']) ? floatval($tickets[0]['fare']) : null;
}

function db_getEmployeeSalary(array $supabase, string $employeeId): ?array
{
    $filter = "employee_id=eq.$employeeId";
    $employees = supabaseSelect($supabase, 'employee', $filter);
    return $employees[0] ?? null;
}

function addTicketDB(array $supabase, string $ticketNumber, string $passengerId, string $flightNo, float $fare, string $seatType): array
{
    $existing = supabaseSelect($supabase, 'ticket', "ticket_number=eq.$ticketNumber");
    if (!empty($existing)) {
        return ['success' => false, 'message' => "Ticket $ticketNumber already exists."];
    }

    $result = supabaseInsert($supabase, 'ticket', [
        'ticket_number' => $ticketNumber,
        'passenger_id' => $passengerId,
        'flight_no' => $flightNo,
        'fare' => $fare,
        'seat_type' => $seatType
    ]);

    return $result['http_code'] >= 200 && $result['http_code'] < 300
        ? ['success' => true, 'message' => "Ticket $ticketNumber added successfully."]
        : ['success' => false, 'message' => "Failed to add ticket."];
}

function updateTicketDB(array $supabase, string $ticketNumber, string $passengerId, string $flightNo, float $fare, string $seatType): array
{
    $data = [];
    if ($passengerId !== '') $data['passenger_id'] = $passengerId;
    if ($flightNo !== '') $data['flight_no'] = $flightNo;
    if ($fare > 0) $data['fare'] = $fare;
    if ($seatType !== '') $data['seat_type'] = $seatType;

    if (empty($data)) {
        return ['success' => false, 'message' => 'No fields to update.'];
    }

    $result = supabaseUpdate($supabase, 'ticket', $data, 'ticket_number', $ticketNumber);
    return $result['success']
        ? ['success' => true, 'message' => "Ticket $ticketNumber updated successfully."]
        : ['success' => false, 'message' => "Ticket $ticketNumber not found."];
}

function deleteTicketDB(array $supabase, string $ticketNumber): array
{
    $result = supabaseDelete($supabase, 'ticket', 'ticket_number', $ticketNumber);
    return $result['success']
        ? ['success' => true, 'message' => "Ticket $ticketNumber deleted successfully."]
        : ['success' => false, 'message' => "Ticket $ticketNumber not found."];
}

function calculateTotalBill(float $baseFare): float
{
    return $baseFare + ($baseFare * 0.12) + 1500;
}

function calculatePayrollFromSalary(float $monthlySalary): array
{
    $taxRate = 0;
    if ($monthlySalary > 100000) {
        $taxRate = 0.20;
    } elseif ($monthlySalary > 50000) {
        $taxRate = 0.10;
    } else {
        $taxRate = 0.05;
    }

    $taxDeduction = $monthlySalary * $taxRate;
    $netPay = $monthlySalary - $taxDeduction;

    return [
        'monthly_salary' => $monthlySalary,
        'tax_rate'       => $taxRate * 100,
        'tax_deduction'  => $taxDeduction,
        'net_pay'        => $netPay,
    ];
}

function requireLogin(): void
{
    if (!isset($_SESSION['user_role'])) {
        header('Location: login.php');
        exit;
    }
}

function getUserRole(): string
{
    return $_SESSION['user_role'] ?? '';
}

function getUserName(): string
{
    return $_SESSION['user_name'] ?? 'User';
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'login') {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $role     = $_POST['role'] ?? '';

        $authenticated = false;

        if ($db_connected) {
            $user = db_authenticateUser($supabase_client, $username, $password, $role);
            if ($user) {
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_name'] = $user['display_name'];
                $_SESSION['portal'] = $user['role'];
                $authenticated = true;
            }
        } else {
            $users = getMockUsers();
            if (isset($users[$role]) && $users[$role]['username'] === $username && $users[$role]['password'] === $password) {
                $_SESSION['user_role'] = $role;
                $_SESSION['user_name'] = $users[$role]['name'];
                $_SESSION['portal'] = $role;
                $authenticated = true;
            }
        }

        if ($authenticated) {
            if ($_SESSION['user_role'] === 'passenger') {
                header('Location: customer_dashboard.php');
            } else {
                header('Location: staff_dashboard.php');
            }
            exit;
        } else {
            $loginError = 'Invalid credentials. Please try again.';
        }
    }

    if ($action === 'logout') {
        session_destroy();
        header('Location: login.php');
        exit;
    }

    if (in_array($action, ['add_ticket', 'update_ticket', 'delete_ticket']) && getUserRole() !== 'staff') {
        $message = 'Access denied. Staff only.';
        $messageType = 'error';
    } else {

        if ($action === 'add_ticket') {
            $ticketNumber  = trim($_POST['ticket_number'] ?? '');
            $passengerId = trim($_POST['passenger_id'] ?? '');
            $flightNo    = trim($_POST['flight_no'] ?? '');
            $fare        = floatval($_POST['fare'] ?? 0);
            $seatType    = trim($_POST['seat_type'] ?? '');

            if ($ticketNumber === '' || $passengerId === '' || $flightNo === '' || $fare <= 0 || $seatType === '') {
                $message = 'All fields are required and fare must be greater than 0.';
                $messageType = 'error';
            } elseif ($db_connected) {
                $result = addTicketDB($supabase_client, $ticketNumber, $passengerId, $flightNo, $fare, $seatType);
                $message = $result['message'];
                $messageType = $result['success'] ? 'success' : 'error';
            } else {
                $tickets = getMockTickets();
                $duplicate = false;
                foreach ($tickets as $t) {
                    if ($t['ticket_number'] === $ticketNumber) { $duplicate = true; break; }
                }
                if ($duplicate) {
                    $message = "Ticket $ticketNumber already exists.";
                    $messageType = 'error';
                } else {
                    $tickets[] = ['ticket_number' => $ticketNumber, 'passenger_id' => $passengerId, 'flight_no' => $flightNo, 'fare' => $fare, 'seat_type' => $seatType];
                    saveMockTickets($tickets);
                    $message = "Ticket $ticketNumber added successfully.";
                    $messageType = 'success';
                }
            }
        }

        if ($action === 'update_ticket') {
            $ticketNumber  = trim($_POST['ticket_number'] ?? '');
            $passengerId = trim($_POST['passenger_id'] ?? '');
            $flightNo    = trim($_POST['flight_no'] ?? '');
            $fare        = floatval($_POST['fare'] ?? 0);
            $seatType    = trim($_POST['seat_type'] ?? '');

            if ($ticketNumber === '') {
                $message = 'Ticket Number is required for update.';
                $messageType = 'error';
            } elseif ($db_connected) {
                $result = updateTicketDB($supabase_client, $ticketNumber, $passengerId, $flightNo, $fare, $seatType);
                $message = $result['message'];
                $messageType = $result['success'] ? 'success' : 'error';
            } else {
                $tickets = getMockTickets();
                $found = false;
                foreach ($tickets as &$t) {
                    if ($t['ticket_number'] === $ticketNumber) {
                        if ($passengerId !== '') $t['passenger_id'] = $passengerId;
                        if ($flightNo !== '')    $t['flight_no']    = $flightNo;
                        if ($fare > 0)           $t['fare']         = $fare;
                        if ($seatType !== '')     $t['seat_type']    = $seatType;
                        $found = true;
                        break;
                    }
                }
                unset($t);
                if ($found) {
                    saveMockTickets($tickets);
                    $message = "Ticket $ticketNumber updated successfully.";
                    $messageType = 'success';
                } else {
                    $message = "Ticket $ticketNumber not found.";
                    $messageType = 'error';
                }
            }
        }

        if ($action === 'delete_ticket') {
            $ticketNumber = trim($_POST['ticket_number'] ?? '');

            if ($ticketNumber === '') {
                $message = 'Ticket Number is required for deletion.';
                $messageType = 'error';
            } elseif ($db_connected) {
                $result = deleteTicketDB($supabase_client, $ticketNumber);
                $message = $result['message'];
                $messageType = $result['success'] ? 'success' : 'error';
            } else {
                $tickets = getMockTickets();
                $found = false;
                $updated = [];
                foreach ($tickets as $t) {
                    if ($t['ticket_number'] === $ticketNumber) { $found = true; continue; }
                    $updated[] = $t;
                }
                if ($found) {
                    saveMockTickets($updated);
                    $message = "Ticket $ticketNumber deleted successfully.";
                    $messageType = 'success';
                } else {
                    $message = "Ticket $ticketNumber not found.";
                    $messageType = 'error';
                }
            }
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
                $fare = db_getTicketFare($supabase_client, $ticketNumber);
            } else {
                foreach (getMockTickets() as $t) {
                    if ($t['ticket_number'] === $ticketNumber) { $fare = $t['fare']; break; }
                }
            }

            if ($fare !== null) {
                $total = calculateTotalBill($fare);
                $gst = $fare * 0.12;
                $billMessage = "Ticket $ticketNumber — Fare: &#8377;" . number_format($fare, 2)
                    . " + GST 12%: &#8377;" . number_format($gst, 2)
                    . " + Convenience Fee: &#8377;1,500.00"
                    . " = <strong>Total: &#8377;" . number_format($total, 2) . "</strong>";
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
                $employee = db_getEmployeeSalary($supabase_client, $employeeId);
            } else {
                foreach (getMockStaff() as $s) {
                    if ($s['id'] === $employeeId) { $employee = $s; break; }
                }
            }

            if ($employee) {
                $salary = floatval($employee['salary'] ?? $employee['Salary'] ?? 0);
                $payroll = calculatePayrollFromSalary($salary);
                $payrollMessage = array_merge($employee, $payroll);
                $payrollMessageType = 'success';
            } else {
                $payrollMessage = "Employee $employeeId not found.";
                $payrollMessageType = 'error';
            }
        }
    }
}

$searchQuery = trim($_GET['search'] ?? '');

if ($db_connected) {
    $passengers = db_getPassengers($supabase_client, $searchQuery);
    $tickets = db_getTickets($supabase_client);
    $staff = db_getStaff($supabase_client);
} else {
    $allPassengers = getMockPassengers();
    if ($searchQuery !== '') {
        $passengers = array_filter($allPassengers, fn($p) => stripos($p['passenger_id'], $searchQuery) !== false);
        $passengers = array_values($passengers);
    } else {
        $passengers = $allPassengers;
    }
    $tickets = getMockTickets();
    $staff = getMockStaff();
}

$flightSearch = trim($_GET['flight_search'] ?? '');
if ($db_connected) {
    $flights = db_getFlights($supabase_client, $flightSearch);
} else {
    $allFlights = getMockFlights();
    if ($flightSearch !== '') {
        $flights = array_filter($allFlights, fn($f) =>
            stripos($f['flight_no'], $flightSearch) !== false ||
            stripos($f['origin'], $flightSearch) !== false ||
            stripos($f['destination'], $flightSearch) !== false
        );
        $flights = array_values($flights);
    } else {
        $flights = $allFlights;
    }
}

$totalRecords = count($passengers);
$currentPage  = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage      = 5;
$totalPages   = max(1, ceil($totalRecords / $perPage));
$currentPage  = min($currentPage, $totalPages);
$offset       = ($currentPage - 1) * $perPage;
$paginatedPassengers = array_slice($passengers, $offset, $perPage);
