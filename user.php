<?php
date_default_timezone_set('Asia/Manila'); // or your actual timezone
include 'connect.php';
session_start();

//Signup
if (isset($_POST['signUp'])) {
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $middleName = $_POST['middleName'];
    $birthday = $_POST['bday'];
    $gender = $_POST['gender'];
    $contact = $_POST['contactNumber'];
    $email = $_POST['email'];
    $rawPassword = $_POST['password_hash'];

    $password = password_hash($rawPassword, PASSWORD_DEFAULT);

    // Check if email already exists
    $checkEmail = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($checkEmail);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>
        alert('Email Address Already Exists!');
        window.location.href = 'index.php';
        </script>";
    } else {
        $insertQuery = "INSERT INTO users (firstName, lastName, middleName, bday, gender, contactNumber, email, password_hash)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insertQuery);
        $stmt->bind_param("ssssssss", $firstName, $lastName, $middleName, $birthday, $gender, $contact, $email, $password);

        if ($stmt->execute()) {
            echo "<script>
            alert('You are now registered!');
            window.location.href = 'index.php';
            </script>";
        } else {
            echo "<script>
            alert('Error: " . $stmt->error . "');
            window.location.href = 'index.php';
            </script>";
        }
    }
    $stmt->close();
}

//Login
if (isset($_POST['signIn'])) {
    $email = $_POST['email'];
    $inputPassword = $_POST['password_hash'];
    $maxAttempts = 3;

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        if ($row['login_attempts'] >= $maxAttempts) {
            $lastAttempt = strtotime($row['last_attempt']);
            $now = time();
            $diff = $now - $lastAttempt;

            if ($diff < 300) {
                $remainingSeconds = 300 - $diff;
                $minutes = floor($remainingSeconds / 60);
                $seconds = $remainingSeconds % 60;

                // Set error message to session and redirect back
                $_SESSION['login_error'] = "Account temporarily locked. Try again in {$minutes} minute(s) and {$seconds} second(s).";
                header("Location: index.php");
                exit();
            } else {
                // Reset attempts after timeout
                $resetQuery = "UPDATE users SET login_attempts = 0 WHERE email = ?";
                $resetStmt = $conn->prepare($resetQuery);
                $resetStmt->bind_param("s", $email);
                $resetStmt->execute();
                $resetStmt->close();
                $row['login_attempts'] = 0;
            }
        }

        if (password_verify($inputPassword, $row['password_hash'])) {
            $_SESSION['email'] = $row['email'];

            // Reset attempts on success
            $resetQuery = "UPDATE users SET login_attempts = 0, last_attempt = NULL WHERE email = ?";
            $resetStmt = $conn->prepare($resetQuery);
            $resetStmt->bind_param("s", $email);
            $resetStmt->execute();
            $resetStmt->close();

            echo "<script>
            alert('Welcome to Compass!');
            window.location.href = 'CompassHome.php';
            </script>";
            exit();
        } else {
            // Failed login, increment attempts and set error message
            $attempts = $row['login_attempts'] + 1;
            $updateQuery = "UPDATE users SET login_attempts = ?, last_attempt = NOW() WHERE email = ?";
            $updateStmt = $conn->prepare($updateQuery);
            $updateStmt->bind_param("is", $attempts, $email);
            $updateStmt->execute();
            $updateStmt->close();

            $_SESSION['login_error'] = "Invalid email or password. Attempts: $attempts / $maxAttempts.";
            header("Location: index.php");
            exit();
        }
    } else {
        // No user found
        $_SESSION['login_error'] = "Invalid email or password.";
        header("Location: index.php");
        exit();
    }
}

$conn->close();
?>