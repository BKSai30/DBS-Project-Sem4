<?php

// ─── DATABASE CONNECTION ─────────────────────────────────────────────
// Remote MySQL Configuration — replace placeholders with your cloud credentials

$host = '127.0.0.1';      // e.g. 'db.example.com' or '123.45.67.89'
$dbname = 'AirlineReservationSystem';    // e.g. 'airline_reservation'
$username = 'root';      // e.g. 'admin_user'
$password = 'Live#07Life24';      // e.g. 's3cur3P@ssw0rd'

$conn = new mysqli($host, $username, $password, $dbname);
$db_connected = false;

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
$db_connected = true;
