<?php
require_once 'logic.php';
requireLogin();

if (getUserRole() !== 'staff') {
    header('Location: customer_dashboard.php');
    exit;
}

$navActive = $_GET['nav'] ?? 'passengers';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyWing — Staff Dashboard</title>
    <link rel="stylesheet" href="theme.css">
</head>

<body>

    <!-- ═══ HEADER ═══════════════════════════════════════════════════ -->
    <div class="header">
        <svg viewBox="0 0 24 24">
            <path d="M21 16v-2l-8-5V3.5A1.5 1.5 0 0011.5 2 1.5 1.5 0 0010 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z" />
        </svg>
        <h1>SkyWing — Staff Dashboard</h1>
        <div class="header-right">
            <span>Welcome, <?= htmlspecialchars(getUserName()) ?></span>
            <form method="POST" action="" style="display:inline">
                <input type="hidden" name="action" value="logout">
                <button type="submit" class="logout-link">Logout</button>
            </form>
        </div>
    </div>

    <!-- ═══ NAVIGATION ══════════════════════════════════════════════ -->
    <div class="nav">
        <a href="?nav=passengers" class="<?= $navActive === 'passengers' ? 'active' : '' ?>">Passenger Management</a>
        <a href="?nav=tickets" class="<?= $navActive === 'tickets' ? 'active' : '' ?>">Ticket Management</a>
        <a href="?nav=payroll" class="<?= $navActive === 'payroll' ? 'active' : '' ?>">Payroll Calculator</a>
    </div>

    <div class="container">

        <!-- ═══ WELCOME BAR ════════════════════════════════════════ -->
        <div class="welcome-bar">
            <h2>Admin Dashboard — <?= htmlspecialchars(getUserName()) ?></h2>
            <span>Staff Portal &bull; Full administrative access</span>
        </div>

        <!-- ═══ MESSAGE ═════════════════════════════════════════════ -->
        <?php if ($message): ?>
            <div class="alert alert-<?= $messageType ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <!-- ═══════════════════════════════════════════════════════════
             PASSENGER MANAGEMENT TAB
             ═══════════════════════════════════════════════════════════ -->
        <?php if ($navActive === 'passengers'): ?>

            <!-- SEARCH BAR -->
            <div class="card">
                <div class="card-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="var(--primary)"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0016 9.5 6.5 6.5 0 109.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
                    Search Passenger by ID
                </div>
                <form method="GET" action="">
                    <input type="hidden" name="nav" value="passengers">
                    <div class="search-bar">
                        <input type="text" name="search" placeholder="Enter Passenger ID (e.g. P001)" value="<?= htmlspecialchars($searchQuery) ?>">
                        <button type="submit" class="btn btn-primary">Search</button>
                        <?php if ($searchQuery !== ''): ?>
                            <a href="?nav=passengers" class="btn btn-accent">Clear</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- VIEW ALL RECORDS TABLE -->
            <div class="card">
                <div class="card-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="var(--primary)"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                    All Passengers
                    <?php if ($searchQuery !== ''): ?>
                        <span style="font-size:0.8rem;color:var(--text-muted);margin-left:auto;">Filtered: <?= $totalRecords ?> result(s)</span>
                    <?php endif; ?>
                </div>

                <?php if ($totalRecords === 0): ?>
                    <div class="empty">No passengers found.</div>
                <?php else: ?>
                    <div class="record-info">
                        Showing <?= $offset + 1 ?>–<?= min($offset + $perPage, $totalRecords) ?> of <?= $totalRecords ?> records
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Passenger ID</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($paginatedPassengers as $p): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($p['passenger_id']) ?></strong></td>
                                        <td><?= htmlspecialchars($p['first_name']) ?></td>
                                        <td><?= htmlspecialchars($p['last_name']) ?></td>
                                        <td><?= htmlspecialchars($p['email']) ?></td>
                                        <td><?= htmlspecialchars($p['phone']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- PAGINATION: First / Prev / Page / Next / Last -->
                    <div class="pagination">
                        <?php
                            $firstUrl = "?nav=passengers&page=1" . ($searchQuery !== '' ? "&search=" . urlencode($searchQuery) : '');
                            $prevUrl  = "?nav=passengers&page=" . max(1, $currentPage - 1) . ($searchQuery !== '' ? "&search=" . urlencode($searchQuery) : '');
                            $nextUrl  = "?nav=passengers&page=" . min($totalPages, $currentPage + 1) . ($searchQuery !== '' ? "&search=" . urlencode($searchQuery) : '');
                            $lastUrl  = "?nav=passengers&page=$totalPages" . ($searchQuery !== '' ? "&search=" . urlencode($searchQuery) : '');
                        ?>
                        <a href="<?= $firstUrl ?>" class="<?= $currentPage <= 1 ? 'disabled' : '' ?>">First</a>
                        <a href="<?= $prevUrl ?>" class="<?= $currentPage <= 1 ? 'disabled' : '' ?>">&laquo; Prev</a>
                        <span class="current">Page <?= $currentPage ?> of <?= $totalPages ?></span>
                        <a href="<?= $nextUrl ?>" class="<?= $currentPage >= $totalPages ? 'disabled' : '' ?>">Next &raquo;</a>
                        <a href="<?= $lastUrl ?>" class="<?= $currentPage >= $totalPages ? 'disabled' : '' ?>">Last</a>
                    </div>
                <?php endif; ?>
            </div>

        <?php endif; ?>

        <!-- ═══════════════════════════════════════════════════════════
             TICKET MANAGEMENT TAB (DML FORMS)
             ═══════════════════════════════════════════════════════════ -->
        <?php if ($navActive === 'tickets'): ?>

            <!-- EXISTING TICKETS TABLE -->
            <div class="card">
                <div class="card-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="var(--primary)"><path d="M22 10V6a2 2 0 00-2-2H4c-1.1 0-1.99.9-1.99 2v4c1.1 0 1.99.9 1.99 2s-.89 2-2 2v4c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2v-4c-1.1 0-2-.9-2-2s.9-2 2-2zm-2-1.46c-1.19.69-2 1.99-2 3.46s.81 2.77 2 3.46V18H4v-2.54c1.19-.69 2-1.99 2-3.46 0-1.48-.81-2.77-2-3.46V6h16v2.54z"/></svg>
                    Current Bookings
                </div>
                <?php if (empty($tickets)): ?>
                    <div class="empty">No tickets booked yet.</div>
                <?php else: ?>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Ticket No</th>
                                    <th>Passenger ID</th>
                                    <th>Flight No</th>
                                    <th>Fare (&#8377;)</th>
                                    <th>Seat Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tickets as $t): ?>
                                    <?php
                                        $badgeClass = 'badge-economy';
                                        if (stripos($t['seat_type'], 'business') !== false) $badgeClass = 'badge-business';
                                        if (stripos($t['seat_type'], 'premium') !== false) $badgeClass = 'badge-premium';
                                        if (stripos($t['seat_type'], 'first') !== false) $badgeClass = 'badge-first';
                                    ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($t['ticket_number']) ?></strong></td>
                                        <td><?= htmlspecialchars($t['passenger_id']) ?></td>
                                        <td><?= htmlspecialchars($t['flight_no']) ?></td>
                                        <td>&#8377;<?= number_format($t['fare'], 2) ?></td>
                                        <td><span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($t['seat_type']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- DML FORMS: INSERT / UPDATE / DELETE -->
            <div class="two-col">

                <!-- ADD TICKET -->
                <div class="card">
                    <div class="card-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="var(--success)"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                        Add Ticket
                    </div>
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="add_ticket">
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Ticket Number</label>
                                <input type="text" name="ticket_number" placeholder="e.g. TK1006" required>
                            </div>
                            <div class="form-group">
                                <label>Passenger ID</label>
                                <input type="text" name="passenger_id" placeholder="e.g. P001" required>
                            </div>
                            <div class="form-group">
                                <label>Flight Number</label>
                                <input type="text" name="flight_no" placeholder="e.g. AI-302" required>
                            </div>
                            <div class="form-group">
                                <label>Fare (&#8377;)</label>
                                <input type="number" name="fare" step="0.01" min="1" placeholder="e.g. 5500" required>
                            </div>
                            <div class="form-group">
                                <label>Seat Type</label>
                                <select name="seat_type" required>
                                    <option value="">Select...</option>
                                    <option value="Economy">Economy</option>
                                    <option value="Premium Economy">Premium Economy</option>
                                    <option value="Business">Business</option>
                                    <option value="First Class">First Class</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">Add Ticket</button>
                    </form>
                </div>

                <!-- UPDATE TICKET -->
                <div class="card">
                    <div class="card-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="var(--primary-light)"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 000-1.41l-2.34-2.34a1 1 0 00-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                        Update Ticket
                    </div>
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="update_ticket">
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Ticket Number *</label>
                                <input type="text" name="ticket_number" placeholder="Ticket to update" required>
                            </div>
                            <div class="form-group">
                                <label>New Passenger ID</label>
                                <input type="text" name="passenger_id" placeholder="Leave blank to keep">
                            </div>
                            <div class="form-group">
                                <label>New Flight Number</label>
                                <input type="text" name="flight_no" placeholder="Leave blank to keep">
                            </div>
                            <div class="form-group">
                                <label>New Fare (&#8377;)</label>
                                <input type="number" name="fare" step="0.01" min="0" placeholder="Leave blank to keep">
                            </div>
                            <div class="form-group">
                                <label>New Seat Type</label>
                                <select name="seat_type">
                                    <option value="">Keep existing...</option>
                                    <option value="Economy">Economy</option>
                                    <option value="Premium Economy">Premium Economy</option>
                                    <option value="Business">Business</option>
                                    <option value="First Class">First Class</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-warning">Update Ticket</button>
                    </form>
                </div>
            </div>

            <div class="two-col">

                <!-- DELETE TICKET -->
                <div class="card">
                    <div class="card-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="var(--error)"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                        Delete Ticket
                    </div>
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="delete_ticket">
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Ticket Number</label>
                                <input type="text" name="ticket_number" placeholder="e.g. TK1001" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-danger">Delete Ticket</button>
                    </form>
                </div>

                <!-- BILL CALCULATOR -->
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
                        <p style="font-size:0.82rem;color:var(--text-muted);margin-bottom:12px;">
                            Formula: Fare (from DB) + 12% GST + &#8377;1,500 Convenience Fee
                        </p>
                        <button type="submit" class="btn btn-accent">Generate Bill</button>
                    </form>

                    <?php if (isset($billMessage)): ?>
                        <div class="alert alert-<?= $billMessageType ?>" style="margin-top:18px;">
                            <?= $billMessage ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        <?php endif; ?>

        <!-- ═══════════════════════════════════════════════════════════
             PAYROLL CALCULATOR TAB
             ═══════════════════════════════════════════════════════════ -->
        <?php if ($navActive === 'payroll'): ?>

            <div class="card">
                <div class="card-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="var(--primary)"><path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/></svg>
                    Payroll Calculator
                </div>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="calculate_payroll">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Employee ID</label>
                            <input type="text" name="employee_id" placeholder="e.g. S001" required>
                        </div>
                    </div>
                    <p style="font-size:0.82rem;color:var(--text-muted);margin-bottom:12px;">
                        Fetches monthly Salary from the Employee table. Tax: 5% (up to &#8377;50k), 10% (&#8377;50k–1L), 20% (above &#8377;1L)
                    </p>
                    <button type="submit" class="btn btn-primary">Calculate Payroll</button>
                </form>

                <?php if (isset($payrollMessage) && is_array($payrollMessage)): ?>
                    <div class="payroll-result">
                        <h4>Payroll Summary — <?= htmlspecialchars($payrollMessage['Name']) ?></h4>
                        <div class="payroll-row">
                            <span class="label">Employee ID</span>
                            <span><?= htmlspecialchars($payrollMessage['Employee_Id']) ?></span>
                        </div>
                        <div class="payroll-row">
                            <span class="label">Position</span>
                            <span><?= htmlspecialchars($payrollMessage['Position']) ?></span>
                        </div>
                        <div class="payroll-row">
                            <span class="label">Monthly Salary</span>
                            <span>&#8377;<?= number_format($payrollMessage['monthly_salary'], 2) ?></span>
                        </div>
                        <div class="payroll-row">
                            <span class="label">Tax Deduction (<?= $payrollMessage['tax_rate'] ?>%)</span>
                            <span>-&#8377;<?= number_format($payrollMessage['tax_deduction'], 2) ?></span>
                        </div>
                        <div class="payroll-row">
                            <span class="label">Net Pay</span>
                            <span>&#8377;<?= number_format($payrollMessage['net_pay'], 2) ?></span>
                        </div>
                    </div>
                <?php elseif (isset($payrollMessage) && is_string($payrollMessage)): ?>
                    <div class="alert alert-<?= $payrollMessageType ?>" style="margin-top:18px;">
                        <?= htmlspecialchars($payrollMessage) ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- STAFF REFERENCE TABLE -->
            <div class="card">
                <div class="card-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="var(--primary)"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                    Employee Directory
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Employee ID</th>
                                <th>Name</th>
                                <th>Position</th>
                                <th>Monthly Salary (&#8377;)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($staff as $s): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($s['employee_id']) ?></strong></td>
                                    <td><?= htmlspecialchars($s['name']) ?></td>
                                    <td><?= htmlspecialchars($s['position']) ?></td>
                                    <td>&#8377;<?= number_format($s['salary'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php endif; ?>

    </div>

    <div class="footer">
        SkyWing Airlines Reservation System &copy; 2026 &bull; Staff Dashboard &bull; Connected to Supabase Database
    </div>

</body>
</html>
