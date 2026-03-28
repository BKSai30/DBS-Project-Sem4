<?php
require_once 'logic.php';

$navActive = $_GET['nav'] ?? 'passengers';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyWing — Airline Reservation System</title>
    <style>
        /* ── RESET & BASE ─────────────────────────────────────────── */
        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #0b3d91;
            --primary-light: #1565c0;
            --primary-dark: #082b6b;
            --accent: #00b0ff;
            --accent-light: #e1f5fe;
            --bg: #f0f4f8;
            --card: #ffffff;
            --text: #1a1a2e;
            --text-muted: #6b7280;
            --success: #16a34a;
            --error: #dc2626;
            --border: #d1d5db;
            --shadow: 0 2px 12px rgba(11, 61, 145, 0.08);
            --radius: 10px;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }

        /* ── HEADER ────────────────────────────────────────────────── */
        .header {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary), var(--primary-light));
            color: #fff;
            padding: 18px 32px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        .header svg {
            width: 36px;
            height: 36px;
            fill: #fff;
        }

        .header h1 {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .header span {
            font-size: 0.85rem;
            opacity: 0.8;
            margin-left: auto;
        }

        /* ── NAV ────────────────────────────────────────────────────── */
        .nav {
            background: var(--primary-dark);
            display: flex;
            gap: 0;
            padding: 0 32px;
            border-bottom: 3px solid var(--accent);
        }

        .nav a {
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            padding: 14px 24px;
            font-size: 0.92rem;
            font-weight: 600;
            transition: all 0.2s;
            border-bottom: 3px solid transparent;
            margin-bottom: -3px;
        }

        .nav a:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.07);
        }

        .nav a.active {
            color: #fff;
            border-bottom-color: var(--accent);
            background: rgba(0, 176, 255, 0.1);
        }

        /* ── CONTAINER ─────────────────────────────────────────────── */
        .container {
            max-width: 1200px;
            margin: 28px auto;
            padding: 0 24px;
        }

        /* ── CARD ──────────────────────────────────────────────────── */
        .card {
            background: var(--card);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 28px 32px;
            margin-bottom: 24px;
            border: 1px solid var(--border);
        }

        .card-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 18px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--accent-light);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* ── TABLE ─────────────────────────────────────────────────── */
        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        thead {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #fff;
        }

        th {
            padding: 12px 16px;
            text-align: left;
            font-weight: 600;
            white-space: nowrap;
        }

        td {
            padding: 11px 16px;
            border-bottom: 1px solid #edf2f7;
        }

        tbody tr:hover {
            background: var(--accent-light);
        }

        tbody tr:nth-child(even) {
            background: #f9fafb;
        }

        tbody tr:nth-child(even):hover {
            background: var(--accent-light);
        }

        /* ── PAGINATION ────────────────────────────────────────────── */
        .pagination {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 18px;
        }

        .pagination a,
        .pagination span {
            padding: 8px 18px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }

        .pagination a {
            background: var(--primary);
            color: #fff;
        }

        .pagination a:hover {
            background: var(--primary-light);
        }

        .pagination .disabled {
            background: var(--border);
            color: var(--text-muted);
            pointer-events: none;
        }

        .pagination .current {
            background: var(--accent);
            color: #fff;
        }

        /* ── SEARCH ────────────────────────────────────────────────── */
        .search-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search-bar input {
            flex: 1;
            padding: 10px 16px;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.2s;
        }

        .search-bar input:focus {
            border-color: var(--accent);
        }

        /* ── FORMS ─────────────────────────────────────────────────── */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input,
        .form-group select {
            padding: 10px 14px;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.2s;
            background: #fff;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: var(--accent);
        }

        /* ── BUTTONS ───────────────────────────────────────────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 22px;
            border: none;
            border-radius: 8px;
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #fff;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-light), var(--accent));
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(11, 61, 145, 0.3);
        }

        .btn-success {
            background: linear-gradient(135deg, #16a34a, #22c55e);
            color: #fff;
        }

        .btn-success:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc2626, #ef4444);
            color: #fff;
        }

        .btn-danger:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        .btn-warning {
            background: linear-gradient(135deg, #d97706, #f59e0b);
            color: #fff;
        }

        .btn-warning:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.3);
        }

        .btn-accent {
            background: linear-gradient(135deg, var(--accent), #38bdf8);
            color: #fff;
        }

        .btn-accent:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 176, 255, 0.3);
        }

        .btn-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* ── ALERT ─────────────────────────────────────────────────── */
        .alert {
            padding: 14px 20px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        /* ── BADGE ─────────────────────────────────────────────────── */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-economy {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-business {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-premium {
            background: #ede9fe;
            color: #5b21b6;
        }

        /* ── SECTIONS LAYOUT ───────────────────────────────────────── */
        .two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        @media (max-width: 900px) {
            .two-col {
                grid-template-columns: 1fr;
            }
        }

        /* ── CALCULATOR BOX ────────────────────────────────────────── */
        .calc-box {
            background: linear-gradient(135deg, var(--accent-light), #e0f2fe);
            border: 2px solid var(--accent);
            border-radius: var(--radius);
            padding: 20px 24px;
            margin-top: 16px;
        }

        .calc-box h4 {
            color: var(--primary);
            margin-bottom: 12px;
        }

        /* ── FOOTER ────────────────────────────────────────────────── */
        .footer {
            text-align: center;
            padding: 20px;
            color: var(--text-muted);
            font-size: 0.8rem;
            border-top: 1px solid var(--border);
            margin-top: 20px;
        }

        /* ── EMPTY STATE ───────────────────────────────────────────── */
        .empty {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .record-info {
            font-size: 0.85rem;
            color: var(--text-muted);
            text-align: center;
            margin-bottom: 8px;
        }
    </style>
</head>

<body>

    <!-- ═══ HEADER ═══════════════════════════════════════════════════ -->
    <div class="header">
        <svg viewBox="0 0 24 24">
            <path d="M21 16v-2l-8-5V3.5A1.5 1.5 0 0011.5 2 1.5 1.5 0 0010 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z" />
        </svg>
        <h1>SkyWing Airlines — Reservation System</h1>
        <span>DBMS Project &bull; Semester 4</span>
    </div>

    <!-- ═══ NAVIGATION ══════════════════════════════════════════════ -->
    <div class="nav">
        <a href="?nav=passengers" class="<?= $navActive === 'passengers' ? 'active' : '' ?>">Passenger Management</a>
        <a href="?nav=tickets" class="<?= $navActive === 'tickets' ? 'active' : '' ?>">Ticket Bookings</a>
    </div>

    <div class="container">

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
                                        <td><strong><?= htmlspecialchars($p['id']) ?></strong></td>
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
             TICKET BOOKINGS TAB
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
                                    <th>Fare (₹)</th>
                                    <th>Seat Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tickets as $t): ?>
                                    <?php
                                        $badgeClass = 'badge-economy';
                                        if (stripos($t['seat_type'], 'business') !== false) $badgeClass = 'badge-business';
                                        if (stripos($t['seat_type'], 'premium') !== false) $badgeClass = 'badge-premium';
                                    ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($t['ticket_no']) ?></strong></td>
                                        <td><?= htmlspecialchars($t['passenger_id']) ?></td>
                                        <td><?= htmlspecialchars($t['flight_no']) ?></td>
                                        <td>₹<?= number_format($t['fare'], 2) ?></td>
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
                                <input type="text" name="ticket_no" placeholder="e.g. TK1006" required>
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
                                <label>Fare (₹)</label>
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
                                <input type="text" name="ticket_no" placeholder="Ticket to update" required>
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
                                <label>New Fare (₹)</label>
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
                                <input type="text" name="ticket_no" placeholder="e.g. TK1001" required>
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
                                <label>Base Fare (₹)</label>
                                <input type="number" name="calc_fare" step="0.01" min="1" placeholder="e.g. 5500" required>
                            </div>
                            <div class="form-group">
                                <label>Lounge Access</label>
                                <select name="has_lounge">
                                    <option value="No">No</option>
                                    <option value="Yes">Yes (+₹1,500)</option>
                                </select>
                            </div>
                        </div>
                        <p style="font-size:0.82rem;color:var(--text-muted);margin-bottom:12px;">
                            Formula: Base Fare + 12% GST <?= "(+ ₹1,500 if lounge access)" ?>
                        </p>
                        <button type="submit" class="btn btn-accent">Calculate Total</button>
                    </form>
                </div>
            </div>

        <?php endif; ?>

    </div>

    <div class="footer">
        SkyWing Airlines Reservation System &copy; 2026 &bull; DBMS Project &bull; Data simulated (no database connected)
    </div>

</body>
</html>
