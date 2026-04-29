<?php
// config/db.php — Database connection using MySQLi

// --- BASE_URL (auto-detected, works in any subfolder) ---
if (!defined('BASE_URL')) {
    $protocol  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host      = $_SERVER['HTTP_HOST'];
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    $parts     = explode('/', trim($scriptDir, '/'));
    $root      = '';
    foreach ($parts as $p) {
        $root .= '/' . $p;
        if (strtolower($p) === 'giglaunch') break;
    }
    define('BASE_URL', $protocol . '://' . $host . $root . '/');
}

define('DB_HOST', 'localhost');
define('DB_USER', 'root');         // Change for production
define('DB_PASS', '');             // Change for production
define('DB_NAME', 'giglaunch');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('<div style="font-family:sans-serif;padding:2rem;color:#c0392b;">
        <h2>Database Connection Failed</h2>
        <p>' . htmlspecialchars($conn->connect_error) . '</p>
        <p>Please check your <code>config/db.php</code> settings.</p>
    </div>');
}

$conn->set_charset('utf8mb4');
