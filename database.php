<?php
// ============================================================
// DATABASE CONNECTION — Used by password-reset files
// (Returns $mysqli object, used with require)
// ============================================================

require_once __DIR__ . '/config.php';

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($mysqli->connect_error) {
    error_log("Compass DB connection failed (database.php): " . $mysqli->connect_error);
    die("Database connection failed. Please try again later.");
}

return $mysqli;
?>