<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
  echo "<script>alert('You must be logged in.'); window.location.href='index.php';</script>";
  exit();
}

$email = $_SESSION['email'];

// DB connection
$host = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "compass";

$conn = new mysqli($host, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$user = null;
$message = "";

// Check if email exists AND username is not empty
$stmt = $conn->prepare("SELECT * FROM members WHERE email = ? AND username IS NOT NULL AND username != ''");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
if ($result && $result->num_rows == 1) {
  $user = $result->fetch_assoc();
} else {
  echo "<script>alert('You must complete your signup first.'); window.location.href='member-signup.php';</script>";
  exit();
}

// Handle email submission and get user info
if (isset($_POST['email'])) {
  $email = $conn->real_escape_string(trim($_POST['email']));

  if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $result = $conn->query("SELECT * FROM members WHERE email='$email'");
    if ($result && $result->num_rows == 1) {
      $user = $result->fetch_assoc();
    } else {
      $message = "Email not found.";
    }
  } else {
    $message = "Invalid email format.";
  }
}

// Handle travel post submission
if (isset($_POST['post']) && isset($_POST['user_id'])) {
  $post = $conn->real_escape_string(trim($_POST['post']));
  $user_id = (int) $_POST['user_id'];

  if ($post != "") {
    $insert = $conn->query("INSERT INTO travel_posts (user_id, post) VALUES ($user_id, '$post')");
    if ($insert) {
      $message = "Travel post added successfully!";
    } else {
      $message = "Error saving post: " . $conn->error;
    }
  } else {
    $message = "Post cannot be empty.";
  }
}

// Fetch all posts
$all_posts = [];
$posts_result = $conn->query("
    SELECT travel_posts.post, travel_posts.created_at, members.username 
    FROM travel_posts 
    JOIN members ON travel_posts.user_id = members.id 
    ORDER BY travel_posts.created_at DESC
");

if ($posts_result && $posts_result->num_rows > 0) {
  while ($row = $posts_result->fetch_assoc()) {
    $all_posts[] = $row;
  }
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Travel Posts</title>
  <style>
    :root {
      --yellow: #ffce00;
      --white: #fff;
      --dark: #333;
      --blue: #00BFFF;
      --maroon: #8C161E;
    }

    body {
      font-family: Arial, sans-serif;
      max-width: 600px;
      margin: 1.5rem auto;
    }

    label,
    input,
    textarea,
    button {
      display: block;
      width: 100%;
      margin-bottom: 1rem;
      height: 2rem;
    }

    textarea {
      margin: 1rem;
      height: 100px;
      width: 93%;
    }

    .message {
      color: red;
      margin-bottom: 1rem;
    }

    .user-info {
      padding: 1rem;
      margin: 1rem;
    }

    h1 {
      text-align: center;
      color: var(--yellow);
    }

    #share {
      margin-left: 1rem;
    }

    #travel {
      margin-left: 1rem;
    }

    .email-container {
      border-radius: 0.5rem;
      border: .1rem solid #333;
    }

    .input-group {
      margin: 2rem;
    }

    .input-group label {
      color: var(--blue);
      margin: 0;
    }

    .btn {
      font-size: 1.1rem;
      padding: 8px 0;
      border-radius: 5px;
      outline: none;
      border: none;
      width: 100%;
      background: var(--yellow);
      color: var(--white);
      cursor: pointer;
      transition: 0.5s;
      margin-top: 1rem;
      text-decoration: none;
    }

    .centered-link {
      text-align: center;
      margin-bottom: 1rem;
      margin-top: -0.8rem;
    }

    .centered-link .btn {
      width: 6rem;
      display: inline-block;
    }

    .btn-auto {
      width: auto;
      display: inline-block;
    }

    .center-button {
      text-align: center;
    }

    .center-button .btn {
      width: 8rem;
      display: inline-block;
    }
  </style>
</head>

<body>
  <div class="email-container">
    <div class="user-info">
      <h3>Welcome, <?= htmlspecialchars($user['username']) ?></h3>
      <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
    </div>

    <h3 id="share">Share your travel story</h3>
    <form method="post" action="">
      <input type="hidden" name="user_id" value="<?= $user['id'] ?>" />
      <label for="post" id="travel">Your Travel Post:</label>
      <textarea id="post" name="post" required></textarea>
      <div class="center-button">
        <button type="submit" class="btn">Submit Post</button>
      </div>

      <?php if (!empty($all_posts)): ?>
        <h3 style="margin-left:1rem;">All Travel Posts</h3>
        <div style="margin: 1rem; padding: 1rem; border: 1px solid #ccc; border-radius: 5px; background: #f9f9f9;">
          <?php foreach ($all_posts as $post): ?>
            <?php $isOwnPost = ($user && $post['username'] == $user['username']); ?>
            <div style="margin-bottom: 1rem;">
              <p><?= nl2br(htmlspecialchars($post['post'])) ?></p>
              <small style="color: #666;">
                Posted by <strong><?= htmlspecialchars($post['username']) ?></strong>
                on <?= htmlspecialchars($post['created_at']) ?>
                <?php if ($isOwnPost): ?>
                  — <em>(Your Post)</em>
                <?php endif; ?>
              </small>
              <hr />
            </div>
          <?php endforeach; ?>

        </div>

      </form>

      <div class="centered-link">
        <a href="Travelog.php" class="btn">Go Back</a>
      </div>
    </div>
  <?php endif; ?>

</body>

</html>