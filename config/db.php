<?php
// Loaded first by every page: session, database connection and shared helpers.

// Pages print the header before they decide to redirect, so hold the output until the page is finished.
ob_start();

// Errors go to the server log. To see them in the browser while developing, set APP_DEBUG=1.
error_reporting(E_ALL);
ini_set('display_errors', getenv('APP_DEBUG') ? '1' : '0');

// Start the session
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => ($_SERVER['HTTPS'] ?? '') === 'on',
    ]);
    session_start();
}

// Visits and dates are in Dhaka time, on any server
date_default_timezone_set('Asia/Dhaka');

// Database credentials: XAMPP defaults. On a real server set these environment variables instead of editing this file.
define('DB_SERVER', getenv('DB_HOST') ?: 'localhost');
define('DB_USERNAME', getenv('DB_USER') ?: 'root');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'homerent_db');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
    $conn->set_charset('utf8mb4');
    $conn->query("SET time_zone = '+06:00'");
} catch (mysqli_sql_exception $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    die('The website cannot reach its database right now. Please try again later.');
}

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/layout.php';

// Pages in admin/ need ../ in front of every address
define('ROOT', basename(dirname($_SERVER['SCRIPT_NAME'])) === 'admin' ? '../' : '');

// A suspended or deleted account is signed out on its next page
if (logged_in()) {
    $me = query('SELECT name, user_type FROM users WHERE id = ? AND is_active = 1', 'i', $_SESSION['id'])->fetch_assoc();
    if ($me) {
        $_SESSION['name'] = $me['name'];
        $_SESSION['user_type'] = $me['user_type'];
    } else {
        $_SESSION = [];
        flash('You have been signed out. Contact us if you think this is a mistake.', 'warning');
    }
}
