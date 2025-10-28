<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
    echo "<script>alert('You must be logged in to sign up.'); window.location.href='index.php';</script>";
    exit();
}

$email = $_SESSION['email']; // Already authenticated
?>

<!DOCTYPE html>
<html>

<head>
    <title>Member Signup</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }

        .signup-container {
            background-color: white;
            max-width: 400px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }

        input[type="text"],
        input[type="submit"] {
            width: 95%;
            padding: 10px;
            margin: 12px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            background-color: #007bff;
            color: white;
            cursor: pointer;
            border: none;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .info {
            font-size: 14px;
            color: gray;
        }

        .btn {
            font-size: 1.1rem;
            padding: 8px 0;
            border-radius: 5px;
            outline: none;
            border: none;
            width: 100%;
            background: #ffce00;
            cursor: pointer;
            transition: 0.5s;
            margin-top: 1rem;
            text-decoration: none;
        }

        .btn:hover {
            background-color: #f8f8ba;
        }
    </style>
</head>

<body>
    <div class="signup-container">
        <h2>Member Signup</h2>
        <p class="info">Logged in as: <strong><?php echo htmlspecialchars($email); ?></strong></p>
        <form method="post" action="process-member-signup.php">
            <label for="username">Choose a Username:</label>
            <input type="text" name="username" id="username" required />
            <button type="submit" class="btn">Sign Up</button>
        </form>
    </div>
</body>

</html>