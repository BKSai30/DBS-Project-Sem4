<?php
require_once 'logic.php';
requireLogin();

if (getUserRole() !== 'passenger') {
    header('Location: staff_dashboard.php');
    exit;
}

$navActive = $_GET['nav'] ?? 'flights';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyWing — Passenger Portal</title>
    <link rel="stylesheet" href="theme.css">
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <svg viewBox="0 0 24 24">
            <path d="M21 16v-2l-8-5V3.5A1.5 1.5 0 0011.5 2 1.5 1.5 0 0010 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z" />
        </svg>
        <h1>SkyWing — Passenger Portal</h1>
        <div class="header-right">
            <span>Welcome, <?= htmlspecialchars(getUserName()) ?></span>
            <form method="POST" action="" style="display:inline">
                <input type="hidden" name="action" value="logout">
                <button type="submit" class="logout-link">Logout</button>
            </form>
        </div>
    </div>

    <!-- NAVIGATION -->
    <div class="nav">
        <a href="?nav=flights" class="<?= $navActive === 'flights' ? 'active' : '' ?>">Flight Search</a>
        <a href="?nav=bookings" class="<?= $navActive === 'bookings' ? 'active' : '' ?>">My Bookings</a>
        <a href="?nav=billing" class="<?= $navActive === 'billing' ? 'active' : '' ?>">Bill Calculator</a>
    </div>

    <div class="container">

        <!-- WELCOME BAR -->
        <div class="welcome-bar">
            <div>
                <h2>Welcome, <?= htmlspecialchars(getUserName()) ?></h2>
                <span>Passenger Portal &bull; Search flights and manage your bookings</span>
            </div>
            <span class="badge badge-confirmed">Passenger</span>
        </div>

        <!-- FLIGHT SEARCH TAB -->
        <?php if ($navActive === 'flights'): ?>
            <div class="card">
                <div class="card-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="var(--secondary)"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0016 9.5 6.5 6.5 0 109.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
                    Search Flights by Route
                </div>
                <form method="GET" action="">
                    <input type="hidden" name="nav" value="flights">
                    <div class="search-bar">
                        <input type="text" name="origin" placeholder="From (e.g. Delhi, Mumbai)" value="<?= htmlspecialchars($flightSearchOrigin) ?>">
                        <input type="text" name="destination" placeholder="To (e.g. Bangalore, Chennai)" value="<?= htmlspecialchars($flightSearchDest) ?>">
                        <button type="submit" class="btn btn-primary">Search</button>
                        <?php if ($flightSearchOrigin !== '' || $flightSearchDest !== ''): ?>
                            <a href="?nav=flights" class="btn btn-accent">Clear</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="var(--secondary)"><path d="M21 16v-2l-8-5V3.5A1.5 1.5 0 0011.5 2 1.5 1.5 0 0010 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                    Available Flights
                    <?php if (!empty($flights)): ?>
                        <span><?= count($flights) ?> flight(s) found</span>
                    <?php endif; ?>
                </div>
                <?php if (empty($flights)): ?>
                    <div class="empty">No flights found matching your search criteria.</div>
                <?php else: ?>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Flight No</th>
                                    <th>Route</th>
                                    <th>Departure</th>
                                    <th>Arrival</th>
                                    <th>Price (&#8377;)</th>
                                    <th>Seats</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($flights as $f): ?>
                                    <?php
                                        $statusClass = 'badge-ontime';
                                        if (stripos($f['Status'], 'delay') !== false) $statusClass = 'badge-delayed';
                                        if (stripos($f['Status'], 'board') !== false) $statusClass = 'badge-boarding';
                                        if (stripos($f['Status'], 'cancel') !== false) $statusClass = 'badge-cancelled';
                                        
                                        $booked = $f['Booked_Seats'] ?? 0;
                                        $capacity = $f['Capacity'] ?? 0;
                                        $available = $capacity - $booked;
                                        $isFull = $available <= 0;
                                    ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($f['Flight_No']) ?></strong></td>
                                        <td><?= htmlspecialchars($f['Origin']) ?> → <?= htmlspecialchars($f['Destination']) ?></td>
                                        <td><?= htmlspecialchars(date('H:i', strtotime($f['Departure_Time']))) ?></td>
                                        <td><?= htmlspecialchars(date('H:i', strtotime($f['Arrival_Time']))) ?></td>
                                        <td>&#8377;<?= number_format($f['Price'], 2) ?></td>
                                        <td>
                                            <span class="<?= $isFull ? 'full' : 'available' ?>">
                                                <?= $booked ?>/<?= $capacity ?>
                                            </span>
                                        </td>
                                        <td><span class="badge <?= $statusClass ?>"><?= htmlspecialchars($f['Status']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- MY BOOKINGS TAB -->
        <?php if ($navActive === 'bookings'): ?>
            <div class="card">
                <div class="card-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="var(--secondary)"><path d="M22 10V6a2 2 0 00-2-2H4c-1.1 0-1.99.9-1.99 2v4c1.1 0 1.99.9 1.99 2s-.89 2-2 2v4c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2v-4c-1.1 0-2-.9-2-2s.9-2 2-2zm-2-1.46c-1.19.69-2 1.99-2 3.46s.81 2.77 2 3.46V18H4v-2.54c1.19-.69 2-1.99 2-3.46 0-1.48-.81-2.77-2-3.46V6h16v2.54z"/></svg>
                    My Tickets
                    <?php if (!empty($tickets)): ?>
                        <span><?= count($tickets) ?> booking(s)</span>
                    <?php endif; ?>
                </div>
                <?php if (empty($tickets)): ?>
                    <div class="empty">You have no bookings yet. Search for flights to book your ticket.</div>
                <?php else: ?>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Ticket No</th>
                                    <th>Flight</th>
                                    <th>Route</th>
                                    <th>Departure</th>
                                    <th>Fare (&#8377;)</th>
                                    <th>Seat Type</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tickets as $t): ?>
                                    <?php
                                        $badgeClass = 'badge-confirmed';
                                        if (stripos($t['Status'], 'cancel') !== false) $badgeClass = 'badge-cancelled';
                                        if (stripos($t['Status'], 'used') !== false) $badgeClass = 'badge-ontime';
                                        if (stripos($t['Seat_Type'], 'business') !== false) $badgeClass = 'badge-business';
                                        if (stripos($t['Seat_Type'], 'premium') !== false) $badgeClass = 'badge-premium';
                                        if (stripos($t['Seat_Type'], 'first') !== false) $badgeClass = 'badge-first';
                                    ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($t['Ticket_Number']) ?></strong></td>
                                        <td><?= htmlspecialchars($t['Flight_No']) ?></td>
                                        <td><?= htmlspecialchars($t['Origin']) ?> → <?= htmlspecialchars($t['Destination']) ?></td>
                                        <td><?= htmlspecialchars(date('H:i', strtotime($t['Departure_Time']))) ?></td>
                                        <td>&#8377;<?= number_format($t['Fare'], 2) ?></td>
                                        <td><span class="badge badge-economy"><?= htmlspecialchars($t['Seat_Type']) ?></span></td>
                                        <td><span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($t['Status']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- BILL CALCULATOR TAB -->
        <?php if ($navActive === 'billing'): ?>
            <div class="card">
                <div class="card-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="var(--accent)"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                    Bill Calculator
                </div>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="calculate_bill">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Ticket Number</label>
                            <input type="text" name="ticket_number" placeholder="e.g. TK1001" required>
                        </div>
                    </div>
                    <p style="font-size:0.9rem;color:var(--text-muted);margin-bottom:12px;">
                        <strong>Formula:</strong> Base Fare + 12% GST + &#8377;1,500 Convenience Fee
                    </p>
                    <button type="submit" class="btn btn-accent">Generate Bill</button>
                </form>

                <?php if (isset($billMessage)): ?>
                    <div class="alert alert-<?= $billMessageType ?>" style="margin-top:18px;">
                        <?= $billMessage ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>

    <div class="footer">
        SkyWing Airlines Reservation System &copy; 2026 &bull; Passenger Portal &bull; <?= $db_connected ? 'Connected to MySQL Database' : 'Demo Mode' ?>
    </div>

</body>
</html>