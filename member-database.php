<?php
// Database connection info
$host = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "compass";  // your DB name

// Create connection
$conn = new mysqli($host, $dbUser, $dbPass, $dbName);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Only process if POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get and sanitize inputs
    $username = $conn->real_escape_string(trim($_POST['destination']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $age = (int) $_POST['age'];
    $contact = $conn->real_escape_string(trim($_POST['contact']));

    // Basic validation (you can expand this)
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

    // Prepare and execute insert query
    $stmt = $conn->prepare("INSERT INTO members (username, email, age, contact) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $username, $email, $age, $contact);
    $stmt->execute();
    if ($conn->query($sql) === TRUE) {
        echo "<script>
            alert('You are now a member!');
            window.location.href = 'Travelog.php';
            </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>