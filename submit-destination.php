<?php
// 1. Connect to the database
$host = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "compass"; // Replace with your actual DB name

$conn = new mysqli($host, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();
if (!isset($_SESSION['email'])) {
    echo "<script>alert('You must be logged in to submit destinations.'); window.location.href='index.php';</script>";
    exit();
}
$email = $_SESSION['email'];


// 2. Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 3. Get and sanitize form data
    $destination = htmlspecialchars($_POST['destination']);
    $city = htmlspecialchars($_POST['city']);
    $activities = isset($_POST['activity']) ? $_POST['activity'] : [];
    $information = isset($_POST['information']) ? $_POST['information'] : [];

    // 4. Insert main destination row without detail
    $insertDest = $conn->prepare("INSERT INTO destination_details (destination, city, email) VALUES (?, ?, ?)");
    $insertDest->bind_param("sss", $destination, $city, $email);
    $insertDest->execute();
    $insertDest->close();

    // 5. Insert activity details
    if (!empty($activities)) {
        $insertActivity = $conn->prepare("INSERT INTO destination_details (destination, city, email, detail_type, detail_value) VALUES (?, ?, ?, 'activity', ?)");
        foreach ($activities as $activity) {
            $activity = htmlspecialchars($activity);
            $insertActivity->bind_param("ssss", $destination, $city, $email, $activity);
            $insertActivity->execute();
        }
        $insertActivity->close();
    }

    // 6. Insert info request details
    if (!empty($information)) {
        $insertInfo = $conn->prepare("INSERT INTO destination_details (destination, city, email, detail_type, detail_value) VALUES (?, ?, ?, 'info_request', ?)");
        foreach ($information as $info) {
            $info = htmlspecialchars($info);
            $insertInfo->bind_param("ssss", $destination, $city, $email, $info);
            $insertInfo->execute();
        }
        $insertInfo->close();
    }

    // 7. Cleanup
    $conn->close();

    // 8. Feedback
    echo "<script>
    alert('Form submitted successfully.');
    window.location.href = 'TripPlanner.php';
    </script>";
    exit();
} else {
    echo "Invalid request.";
}
?>