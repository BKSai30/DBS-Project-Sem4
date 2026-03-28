<?php
require_once 'logic.php';

if (isset($_SESSION['user_role'])) {
    if ($_SESSION['user_role'] === 'passenger') {
        header('Location: customer_dashboard.php');
    } else {
        header('Location: staff_dashboard.php');
    }
    exit;
}

$loginError = $loginError ?? '';

$dbType = getenv('DATABASE_TYPE') ?: 'mysql';
$authType = $db_connected ? ($dbType === 'mysql' ? 'MySQL Authentication' : 'Supabase Authentication') : 'Demo Credentials (Database not connected)';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyWing — Login</title>
    <link rel="stylesheet" href="theme.css">
</head>

<body>
    <div class="login-page">
        <div class="login-hero">
            <div class="login-card">
                <div class="logo-area">
                    <svg viewBox="0 0 24 24">
                        <path d="M21 16v-2l-8-5V3.5A1.5 1.5 0 0011.5 2 1.5 1.5 0 0010 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z" />
                    </svg>
                    <h2>SkyWing Airlines</h2>
                    <p>Airline Reservation System</p>
                </div>

                <?php if ($loginError): ?>
                    <div class="login-error"><?= htmlspecialchars($loginError) ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <input type="hidden" name="action" value="login">
                    <input type="hidden" name="role" id="roleInput" value="passenger">

                    <label style="font-size:0.82rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:8px;">Select Role</label>
                    <div class="role-selector">
                        <div class="role-btn selected" onclick="selectRole('passenger', this)" id="rolePassenger">
                            <svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                            Passenger
                        </div>
                        <div class="role-btn" onclick="selectRole('staff', this)" id="roleStaff">
                            <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
                            Staff
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" placeholder="Enter username" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Enter password" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Sign In</button>
                </form>

                <div class="login-hint">
                    <strong><?= $authType ?></strong><br>
                    <?php if ($db_connected): ?>
                        Credentials verified against the <code>Users</code> table.
                    <?php else: ?>
                        Passenger: <code>passenger</code> / <code>pass123</code><br>
                        Staff: <code>staff</code> / <code>staff123</code>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        function selectRole(role, el) {
            document.getElementById('roleInput').value = role;
            document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('selected'));
            el.classList.add('selected');
        }
    </script>
</body>

</html>
