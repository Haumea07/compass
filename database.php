<?php
$mysqli = new mysqli("localhost", "root", "", "compass");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

return $mysqli;