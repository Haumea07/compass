<?php
// ============================================================
// DATABASE CONNECTION — Shared by most pages
// ============================================================

require_once __DIR__ . '/config.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    error_log("Compass DB connection failed: " . $conn->connect_error);
    die("Database connection failed. Please try again later.");
}
?>