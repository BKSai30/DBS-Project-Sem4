<?php
// Utility Functions

// Calculate fare based on seat type, distance, and extras
function calculateFare($baseFare, $seatType, $distance, $lounge, $meal) {
    $fare = $baseFare;
    
    // Distance multiplier (per 1000 km)
    $fare += ($distance / 1000) * 200;
    
    // Seat type multiplier
    switch($seatType) {
        case 'Economy':
            $fare *= 1.0;
            break;
        case 'Business':
            $fare *= 2.5;
            break;
        case 'First Class':
            $fare *= 4.0;
            break;
    }
    
    // Lounge access
    if ($lounge == 'Yes') {
        $fare += 500;
    }
    
    // Meal charges
    if ($meal != 'None') {
        $fare += 300;
    }
    
    return round($fare, 2);
}

// Calculate age from date of birth
function calculateAge($dob) {
    $birthDate = new DateTime($dob);
    $today = new DateTime('today');
    $age = $birthDate->diff($today)->y;
    return $age;
}

// Format date for display
function formatDate($date) {
    return date('d M Y', strtotime($date));
}

// Format datetime for display
function formatDateTime($datetime) {
    return date('d M Y H:i', strtotime($datetime));
}

// Sanitize input
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Generate unique ticket number
function generateTicketNumber($conn) {
    do {
        $ticketNum = 'TKT-' . sprintf('%06d', rand(1, 999999));
        $check = $conn->query("SELECT Ticket_Number FROM Ticket WHERE Ticket_Number = '$ticketNum'");
    } while($check->num_rows > 0);
    return $ticketNum;
}

// Generate unique passenger ID
function generatePassengerId($conn) {
    do {
        $passengerId = 'P-' . sprintf('%03d', rand(1, 999));
        $check = $conn->query("SELECT Passenger_Id FROM Passenger WHERE Passenger_Id = '$passengerId'");
    } while($check->num_rows > 0);
    return $passengerId;
}

// Get booking summary statistics
function getBookingSummary($conn) {
    $summary = array();
    
    // Total tickets
    $result = $conn->query("SELECT COUNT(*) as total FROM Ticket WHERE Status = 'Confirmed'");
    $summary['total_tickets'] = $result->fetch_assoc()['total'];
    
    // Total revenue
    $result = $conn->query("SELECT SUM(Fare) as revenue FROM Ticket WHERE Status = 'Confirmed'");
    $summary['total_revenue'] = $result->fetch_assoc()['revenue'];
    
    // Total passengers
    $result = $conn->query("SELECT COUNT(*) as total FROM Passenger");
    $summary['total_passengers'] = $result->fetch_assoc()['total'];
    
    // Total flights
    $result = $conn->query("SELECT COUNT(*) as total FROM Flight");
    $summary['total_flights'] = $result->fetch_assoc()['total'];
    
    return $summary;
}
?>
