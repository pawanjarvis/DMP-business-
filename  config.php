<?php
if (session_status() === PHP_SESSION_NONE) session_start();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'dmp_business');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) die("DB failed: " . $conn->connect_error);
$conn->set_charset('utf8mb4');

function is_logged_in() { return isset($_SESSION['user_id']); }
function is_admin()     { return isset($_SESSION['admin_id']); }
function json_response($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
?>