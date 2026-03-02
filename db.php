<?php
$host = "localhost"; // Adjust if your MySQL runs on a non-default host
$user = "root";      // Update if different
$pass = "";  // Update to your actual MySQL password
$db   = "nsp_gadgets"; // Matches database/nsp_gadgets.sql

// Suppress default error handling to prevent HTML output
mysqli_report(MYSQLI_REPORT_OFF);

$conn = @mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    // Check if the request expects JSON
    $is_api = false;
    if (strpos($_SERVER['REQUEST_URI'] ?? '', '/api/') !== false) {
        $is_api = true;
    }
    
    if ($is_api) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => "Database Connection Failed: " . mysqli_connect_error()]);
        exit;
    } else {
        die("Connection failed: " . mysqli_connect_error());
    }
}

mysqli_set_charset($conn, 'utf8mb4');
?>