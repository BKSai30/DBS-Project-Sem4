<?php

session_start();

// ─── MOCK DATA ───────────────────────────────────────────────────────
function getMockPassengers(): array
{
    return [
        ['id' => 'P001', 'first_name' => 'Aarav',    'last_name' => 'Sharma',   'email' => 'aarav.sharma@email.com',   'phone' => '9876543210'],
        ['id' => 'P002', 'first_name' => 'Priya',    'last_name' => 'Patel',    'email' => 'priya.patel@email.com',    'phone' => '9876543211'],
        ['id' => 'P003', 'first_name' => 'Rohan',    'last_name' => 'Gupta',    'email' => 'rohan.gupta@email.com',    'phone' => '9876543212'],
        ['id' => 'P004', 'first_name' => 'Sneha',    'last_name' => 'Reddy',    'email' => 'sneha.reddy@email.com',    'phone' => '9876543213'],
        ['id' => 'P005', 'first_name' => 'Vikram',   'last_name' => 'Singh',    'email' => 'vikram.singh@email.com',   'phone' => '9876543214'],
        ['id' => 'P006', 'first_name' => 'Ananya',   'last_name' => 'Iyer',     'email' => 'ananya.iyer@email.com',    'phone' => '9876543215'],
        ['id' => 'P007', 'first_name' => 'Karthik',  'last_name' => 'Nair',     'email' => 'karthik.nair@email.com',   'phone' => '9876543216'],
        ['id' => 'P008', 'first_name' => 'Meera',    'last_name' => 'Joshi',    'email' => 'meera.joshi@email.com',    'phone' => '9876543217'],
        ['id' => 'P009', 'first_name' => 'Aditya',   'last_name' => 'Kumar',    'email' => 'aditya.kumar@email.com',   'phone' => '9876543218'],
        ['id' => 'P010', 'first_name' => 'Divya',    'last_name' => 'Menon',    'email' => 'divya.menon@email.com',    'phone' => '9876543219'],
    ];
}

function getMockTickets(): array
{
    if (isset($_SESSION['tickets'])) {
        return $_SESSION['tickets'];
    }

    $tickets = [
        ['ticket_no' => 'TK1001', 'passenger_id' => 'P001', 'flight_no' => 'AI-302', 'fare' => 5500,  'seat_type' => 'Economy'],
        ['ticket_no' => 'TK1002', 'passenger_id' => 'P002', 'flight_no' => '6E-178', 'fare' => 4200,  'seat_type' => 'Economy'],
        ['ticket_no' => 'TK1003', 'passenger_id' => 'P003', 'flight_no' => 'UK-810', 'fare' => 12000, 'seat_type' => 'Business'],
        ['ticket_no' => 'TK1004', 'passenger_id' => 'P004', 'flight_no' => 'AI-505', 'fare' => 8900,  'seat_type' => 'Premium Economy'],
        ['ticket_no' => 'TK1005', 'passenger_id' => 'P005', 'flight_no' => 'SG-442', 'fare' => 3800,  'seat_type' => 'Economy'],
    ];

    $_SESSION['tickets'] = $tickets;
    return $tickets;
}

function saveTickets(array $tickets): void
{
    $_SESSION['tickets'] = $tickets;
}

// ─── CALCULATE TOTAL BILL ────────────────────────────────────────────
function calculateTotalBill(float $baseFare, string $hasLounge): float
{
    $gst = $baseFare * 0.12;
    $total = $baseFare + $gst;

    if (strtolower($hasLounge) === 'yes') {
        $total += 1500;
    }

    return $total;
}

// ─── ACTION HANDLERS ─────────────────────────────────────────────────
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $tickets = getMockTickets();

    // ── ADD TICKET ──
    if ($action === 'add_ticket') {
        $ticketNo    = trim($_POST['ticket_no'] ?? '');
        $passengerId = trim($_POST['passenger_id'] ?? '');
        $flightNo    = trim($_POST['flight_no'] ?? '');
        $fare        = floatval($_POST['fare'] ?? 0);
        $seatType    = trim($_POST['seat_type'] ?? '');

        if ($ticketNo === '' || $passengerId === '' || $flightNo === '' || $fare <= 0 || $seatType === '') {
            $message = 'All fields are required and fare must be greater than 0.';
            $messageType = 'error';
        } else {
            $duplicate = false;
            foreach ($tickets as $t) {
                if ($t['ticket_no'] === $ticketNo) {
                    $duplicate = true;
                    break;
                }
            }

            if ($duplicate) {
                $message = "Ticket $ticketNo already exists.";
                $messageType = 'error';
            } else {
                $tickets[] = [
                    'ticket_no'    => $ticketNo,
                    'passenger_id' => $passengerId,
                    'flight_no'    => $flightNo,
                    'fare'         => $fare,
                    'seat_type'    => $seatType,
                ];
                saveTickets($tickets);
                $message = "Ticket $ticketNo added successfully.";
                $messageType = 'success';
            }
        }
    }

    // ── UPDATE TICKET ──
    if ($action === 'update_ticket') {
        $ticketNo    = trim($_POST['ticket_no'] ?? '');
        $passengerId = trim($_POST['passenger_id'] ?? '');
        $flightNo    = trim($_POST['flight_no'] ?? '');
        $fare        = floatval($_POST['fare'] ?? 0);
        $seatType    = trim($_POST['seat_type'] ?? '');

        if ($ticketNo === '') {
            $message = 'Ticket Number is required for update.';
            $messageType = 'error';
        } else {
            $found = false;
            foreach ($tickets as &$t) {
                if ($t['ticket_no'] === $ticketNo) {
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
                saveTickets($tickets);
                $message = "Ticket $ticketNo updated successfully.";
                $messageType = 'success';
            } else {
                $message = "Ticket $ticketNo not found.";
                $messageType = 'error';
            }
        }
    }

    // ── DELETE TICKET ──
    if ($action === 'delete_ticket') {
        $ticketNo = trim($_POST['ticket_no'] ?? '');

        if ($ticketNo === '') {
            $message = 'Ticket Number is required for deletion.';
            $messageType = 'error';
        } else {
            $found = false;
            $updated = [];
            foreach ($tickets as $t) {
                if ($t['ticket_no'] === $ticketNo) {
                    $found = true;
                    continue;
                }
                $updated[] = $t;
            }

            if ($found) {
                saveTickets($updated);
                $message = "Ticket $ticketNo deleted successfully.";
                $messageType = 'success';
            } else {
                $message = "Ticket $ticketNo not found.";
                $messageType = 'error';
            }
        }
    }

    // ── CALCULATE BILL ──
    if ($action === 'calculate_bill') {
        $baseFare  = floatval($_POST['calc_fare'] ?? 0);
        $hasLounge = $_POST['has_lounge'] ?? 'No';

        if ($baseFare > 0) {
            $total = calculateTotalBill($baseFare, $hasLounge);
            $message = "Total Bill: ₹" . number_format($total, 2) . " (Base: ₹" . number_format($baseFare, 2) . " + GST 12%" . ($hasLounge === 'Yes' ? " + Lounge ₹1,500" : "") . ")";
            $messageType = 'success';
        } else {
            $message = 'Enter a valid base fare.';
            $messageType = 'error';
        }
    }
}

// ─── SEARCH PASSENGER ────────────────────────────────────────────────
$searchQuery = trim($_GET['search'] ?? '');
$passengers = getMockPassengers();
$tickets = getMockTickets();

if ($searchQuery !== '') {
    $filtered = [];
    foreach ($passengers as $p) {
        if (stripos($p['id'], $searchQuery) !== false) {
            $filtered[] = $p;
        }
    }
    $passengers = $filtered;
}

// ─── PAGINATION ──────────────────────────────────────────────────────
$totalRecords = count($passengers);
$currentPage  = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage      = 5;
$totalPages   = max(1, ceil($totalRecords / $perPage));
$currentPage  = min($currentPage, $totalPages);
$offset       = ($currentPage - 1) * $perPage;
$paginatedPassengers = array_slice($passengers, $offset, $perPage);
