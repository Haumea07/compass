<?php
session_start();
if (!isset($_SESSION['email'])) {
  echo "<script>alert('You must be logged in to view your submissions.'); window.location.href='index.php';</script>";
  exit();
}
$email = $_SESSION['email'];

// Connect to the database
$host = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "compass";

$conn = new mysqli($host, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "
SELECT 
    destination,
    city,
    GROUP_CONCAT(CASE WHEN detail_type = 'activity' THEN detail_value END SEPARATOR ', ') AS activity,
    GROUP_CONCAT(CASE WHEN detail_type = 'info_request' THEN detail_value END SEPARATOR ', ') AS information
FROM destination_details
WHERE email = ?
GROUP BY destination, city
ORDER BY id ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Submitted Destinations</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700&display=swap');

    :root {
      --yellow: #ffce00;
      --yellow-light: #f8f8ba;
      --blue: #00BFFF;
      --blue-light: #6dd7fd;
      --maroon: #AD1F35;
      --maroon-light: #BD2440;
    }

    * {
      font-family: 'Nunito', sans-serif;
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      text-transform: capitalize;
      outline: none;
      border: none;
      text-decoration: none;
      transition: all .2s linear;
    }

    *::selection {
      background: var(--yellow);
      color: #fff;
    }

    html {
      font-size: 62.5%;
      overflow-x: hidden;
      scroll-padding-top: 6rem;
      scroll-behavior: smooth;
    }

    section {
      padding: 2rem 9%;
    }

    .main-content {
      transition: margin-left 0.3s ease;
    }

    .main-content.shifted {
      margin-left: 240px;
    }

    header.shifted {
      margin-left: 250px;
      width: calc(100% - 250px);
      transition: margin-left 0.3s ease, width 0.3s ease;
    }

    .heading {
      text-align: center;
      padding: 2.5rem 0;
    }

    .heading span {
      font-size: 3.5rem;
      background: rgba(125, 125, 235, .2);
      color: var(--yellow);
      border-radius: .5rem;
      padding: .2rem 1rem;
    }

    .heading span.space {
      background: none;
    }

    .btn {
      display: inline-block;
      margin-top: 1rem;
      background: var(--yellow);
      color: #fff;
      padding: .8rem 3rem;
      cursor: pointer;
      font-size: 1.7rem;
    }

    .btn:hover {
      background: var(--yellow-light);
      color: var(--yellow);
    }

    header {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      background: #333;
      z-index: 1000;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 2rem 3.5%;
    }

    .logobg {
      height: 4rem;
      vertical-align: middle;
    }

    header .logo span {
      color: var(--yellow);
    }

    header .navbar a {
      color: var(--yellow);
      font-size: 2rem;
      margin: 1.5rem;
    }

    header .navbar i {
      color: var(--blue);
      font-size: 2rem;
      margin-right: 0.5rem;
    }

    header .navbar a:hover {
      color: var(--blue);
    }

    header .icons {
      display: flex;
      align-items: center;
      gap: 2rem;
      margin-left: auto;
    }

    header .icons i {
      font-size: 2.5rem;
      color: #fff;
      cursor: pointer;
    }


    header .icons i:hover {
      color: var(--yellow);
    }

    header .search-bar-container {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      right: 12rem;
      display: none;
      align-items: center;
      background: #333;
      padding: 0.5rem 1rem;
      border-radius: 0.5rem;
      z-index: 1001;
    }

    header .search-bar-container.active {
      display: flex;
    }

    header .search-bar-container #search-bar {
      width: 27rem;
      padding: 1rem;
      text-transform: none;
      color: #333;
      font-size: 1.7rem;
      border-radius: .5rem;
    }

    header .search-bar-container label {
      color: #fff;
      cursor: pointer;
      font-size: 3rem;
      margin-left: 1.5rem;
    }

    header .search-bar-container label:hover {
      color: var(--yellow);
    }

    .user-form-container {
      position: fixed;
      top: -120%;
      left: 0;
      z-index: 10000;
      min-height: 100vh;
      width: 100%;
      background: rgba(0, 0, 0, .7);
      display: flex;
      align-items: center;
      justify-content: center;

    }

    .user-form-container.active {
      top: 0;
    }

    .user-form-container form {
      margin: 2rem;
      padding: 1.5rem 2rem;
      border-radius: .5rem;
      background: #222;
      width: 50rem;
    }

    .user-form-container form h3 {
      font-size: 4rem;
      color: var(--blue);
      text-transform: uppercase;
      text-align: center;
      padding: 1rem 0;
    }

    .user-form-container form .box:focus {
      border-color: var(--yellow);
    }

    .user-form-container form label {
      font-size: 1.5rem;
    }

    .user-form-container form .btn {
      display: block;
      width: 100%;
      text-align: center;
      background-color: var(--blue);
    }

    .user-form-container form .btn:hover {
      background-color: var(--blue-light);
    }

    .user-form-container form p {
      padding: 1rem 0;
      font-size: 2rem;
      color: #fff;
      text-align: center;
      text-transform: uppercase;
    }

    .user-form-container form p a {
      color: var(--yellow);
    }

    .user-form-container form p a:hover {
      color: #333;
      text-decoration: underline;
    }

    .user-form-container #form-close {
      position: absolute;
      top: 2rem;
      right: 3rem;
      font-size: 5rem;
      color: var(--yellow);
      cursor: pointer;
    }

    #menu-bar {
      color: #fff;
      border: .1rem solid #fff;
      border-radius: .5rem;
      font-size: 3rem;
      padding: .5rem 1.2rem;
      cursor: pointer;
      display: inline;
      margin-right: 2rem;
    }

    .learn-more {
      background: #fff;
      padding: 3rem 3%;
    }

    .learn-more .box-container {
      display: flex;
      flex-wrap: wrap;
      gap: 2rem;
      justify-content: space-between;
    }

    .learn-more .box-container .box {
      flex: 1 1 100%;
      padding: 1rem;
    }

    .learn-more .box-container .box h4 {
      font-size: 3rem;
      color: var(--blue);
      margin-bottom: 2rem;
    }

    .learn-more .info-box {
      display: flex;
      align-items: center;
      gap: 5rem;
      margin-bottom: 4rem;
    }

    .learn-more .info-box img {
      height: 30rem;
      width: 50rem;
      object-fit: cover;
      border-radius: 1rem;
      box-shadow: rgba(0, 0, 0, 0.2) 0px 4px 10px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .learn-more .info-box img:hover {
      transform: scale(1.05);
      box-shadow: rgba(0, 0, 0, 0.4) 0px 8px 20px;
    }

    .learn-more .info-box .text h3 {
      font-size: 3rem;
      color: var(--maroon);
      margin-bottom: 0.7rem;
    }

    .learn-more .info-box .text h2 {
      font-size: 2rem;
      font-weight: bold;
      line-height: 1.6;
      color: #333;
      text-transform: none;
    }

    .learn-more .info-box .text p {
      font-size: 2rem;
      line-height: 1.6;
      color: #333;
      text-transform: none;
    }

    .learn-more a {
      text-align: center;
    }

    @media (max-width: 1200px) {
      html {
        font-size: 55%;
      }
    }

    @media (max-width: 991px) {
      header {
        padding: 2rem;
      }

      section {
        padding: 2rem;
      }
    }

    .destinations-table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      margin: 3rem 0;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .destinations-table th,
    .destinations-table td {
      border: 1px solid #ccc;
      padding: 1.5rem;
      font-size: 1.6rem;
      text-align: left;
    }

    .destinations-table th {
      background-color: var(--yellow);
      color: #fff;
    }

    .destinations-table tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    .heading span {
      background-color: var(--yellow);
      color: #fff;
      padding: 0.5rem 1.5rem;
      font-size: 3rem;
      border-radius: 0.5rem;
    }

    .no-records {
      font-size: 2rem;
      color: var(--blue);
      text-align: center;
      margin-top: 4rem;
    }
  </style>
</head>

<body>

  <section class="learn-more">
    <div class="box-container">
      <div class="box">
        <h4 class="heading"><span>Submitted Destinations</span></h4>

        <?php if ($result->num_rows > 0): ?>
          <table class="destinations-table">
            <tr>
              <th>Destination</th>
              <th>City</th>
              <th>Activities</th>
              <th>Information Requested</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['destination']) ?></td>
                <td><?= htmlspecialchars($row['city']) ?></td>
                <td><?= htmlspecialchars($row['activity']) ?></td>
                <td><?= htmlspecialchars($row['information']) ?></td>
              </tr>
            <?php endwhile; ?>
          </table>
        <?php else: ?>
          <p class="no-records">No records found.</p>
        <?php endif; ?>

        <div style="text-align: center;">
          <a class="btn" href="CompassHome.php">Go Back</a>
        </div>

      </div>
    </div>
  </section>

</body>

</html>

<?php
$conn->close();
?>