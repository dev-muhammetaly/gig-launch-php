<?php
// config/db.sample.php — Template for database connection

define('DB_HOST', 'localhost');
define('DB_USER', 'root');         // Replace with your DB username
define('DB_PASS', '');             // Replace with your DB password
define('DB_NAME', 'giglaunch');    // Replace with your DB name

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$conn->set_charset('utf8mb4');
