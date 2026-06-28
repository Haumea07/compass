<?php
// ============================================================
// USER REGISTRATION & LOGIN HANDLER
// ============================================================

// --- DEBUG: Remove these lines once the site works ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// ----------------------------------------------------

date_default_timezone_set('Asia/Manila');

// Start session BEFORE any output
session_start();

include 'connect.php';

// Verify database connection
if (!$conn || $conn->connect_error) {
    die("Database not available. Please try again later.");
}

// ============================================================
// SIGNUP
// ============================================================
if (isset($_POST['signUp'])) {
    // Sanitize inputs
    $firstName  = trim($_POST['firstName']);
    $lastName   = trim($_POST['lastName']);
    $middleName = trim($_POST['middleName']);
    $birthday   = trim($_POST['bday']);
    $gender     = trim($_POST['gender']);
    $contact    = trim($_POST['contactNumber']);
    $email      = trim($_POST['email']);
    $rawPassword = $_POST['password_hash'];

    // Hash password
    $password = password_hash($rawPassword, PASSWORD_DEFAULT);

    // Check if email already exists
    $checkEmail = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($checkEmail);
    if (!$stmt) {
        die("Database error (check): " . $conn->error);
    }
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
        if (!$stmt) {
            die("Database error (insert): " . $conn->error);
        }
        $stmt->bind_param("ssssssss", $firstName, $lastName, $middleName, $birthday, $gender, $contact, $email, $password);

        if ($stmt->execute()) {
            echo "<script>
            alert('You are now registered!');
            window.location.href = 'index.php';
            </script>";
        } else {
            echo "<script>
            alert('Registration error: " . addslashes($stmt->error) . "');
            window.location.href = 'index.php';
            </script>";
        }
    }
    $stmt->close();
}

// ============================================================
// LOGIN
// ============================================================
if (isset($_POST['signIn'])) {
    $email        = trim($_POST['email']);
    $inputPassword = $_POST['password_hash'];
    $maxAttempts  = 3;

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Database error (login): " . $conn->error);
    }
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
            // Failed login, increment attempts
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
        $_SESSION['login_error'] = "Invalid email or password.";
        header("Location: index.php");
        exit();
    }
}

$conn->close();
?>