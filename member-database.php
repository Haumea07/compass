<?php
// ============================================================
// MEMBER SIGNUP HANDLER (travel-log members)
// ============================================================

require_once __DIR__ . '/config.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Only process if POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get and sanitize inputs
    $username = trim($_POST['destination']);
    $email    = trim($_POST['email']);
    $age      = (int) $_POST['age'];
    $contact  = trim($_POST['contact']);

    // Basic validation
    if (empty($username) || empty($email) || empty($age) || empty($contact)) {
        echo "Please fill all the fields.";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit;
    }

    if ($age <= 0) {
        echo "Age must be a positive number.";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO members (username, email, age, contact) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $username, $email, $age, $contact);

    if ($stmt->execute()) {
        echo "<script>
            alert('You are now a member!');
            window.location.href = 'Travelog.php';
            </script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>