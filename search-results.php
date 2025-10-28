<?php
session_start();
include("connect.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Search Results | Compass</title>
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

    header .icons i.search {
      margin-left: .5rem;
    }

    header .icons i:hover {
      color: var(--violet);
    }

    header .search-bar-container {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      right: 12rem;
      /* Adjust this to match the space beside the icon */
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

    .user-form-container form {
      margin: 2rem;
      padding: 1.5rem 2rem;
      border-radius: .5rem;
      background: #222;
      width: 50rem;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .user-form-container.active {
      top: 0;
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
      display: inline-block;
      margin: 1rem 0;
      background: var(--yellow);
      color: #fff;
      padding: .8rem 3rem;
      cursor: pointer;
      font-size: 1.7rem;
      border-radius: 0.5rem;
      text-align: center;
      text-decoration: none;
      width: auto;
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

    body.sidebar-open {
      margin-left: 250px;
      transition: margin-left 0.3s ease;
    }

    .sidebar {
      position: fixed;
      top: 0;
      left: -250px;
      height: 100%;
      width: 250px;
      background-color: #222;
      color: white;
      padding: 2rem;
      z-index: 2000;
      transition: 0.3s ease;
    }

    .sidebar.active {
      left: 0;
    }

    .sidebar .logo-side {
      height: 3rem;
      width: 19rem;
      margin-left: -1rem;
      margin-top: -0.5rem;
      border: none;
    }

    .sidebar i#close-sidebar {
      font-size: 2.5rem;
      color: var(--yellow);
      cursor: pointer;
      position: absolute;
      top: 1.5rem;
      right: 2rem;
    }

    .sidebar ul {
      list-style: none;
      margin-top: 1rem;
      padding: 0;
    }

    .sidebar ul li {
      margin: 2rem 0;
    }

    .sidebar ul li a {
      color: var(--yellow);
      font-size: 2rem;
      display: flex;
      align-items: center;
    }

    .sidebar ul li a i {
      margin-right: 1rem;
      color: var(--blue);
      font-size: 2rem;
    }

    .sidebar ul li a:hover {
      color: var(--blue);
    }

    .sidebar ul li a:hover i {
      color: var(--yellow);
    }

    .sidebar h3 {
      padding-top: 1.5rem;
      font-size: 2rem;
      color: var(--maroon-light);
    }

    .sidebar img {
      margin-top: 1.5rem;
      border: 0.2rem solid var(--maroon);
      height: 20rem;
      width: 20rem;
    }

    .sidebar p {
      margin-top: 1rem;
      margin-right: 1rem;
      font-size: 1.5rem;
      text-align: justify;
      color: var(--blue);
    }

    .sidebar .highlight {
      color: var(--blue);
    }

    .sidebar #highlight {
      color: var(--blue);
    }

    .filter-form {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 2rem;
      padding: 2rem 5%;
      background-color: #333;
      margin-top: 8rem;
      /* space below header */
      color: #fff;
      border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }


    .filter-form label {
      display: block;
      font-weight: bold;
    }

    .filter-form select {
      padding: 0.5rem;
      min-width: 150px;
    }



    @media (max-width:1200px) {
      html {
        font-size: 55%;
      }
    }

    @media (max-width:991px) {
      header {
        padding: 2rem;
      }

      section {
        padding: 2rem;
      }
    }

    @media (max-width:768px) {
      #menu-bar {
        display: initial;
      }

      header .navbar {
        position: absolute;
        top: 100%;
        right: 0;
        left: 0;
        background: #333;
        border-top: .1rem solid rgba(255, 255, 255, .2);
        padding: 1rem 2rem;
        clip-path: polygon(0 0, 100% 0, 100% 0, 0 0);
      }

      header .navbar a {
        display: block;
        border-radius: .5rem;
        padding: 1.5rem;
        margin: 1.5rem 0;
        background: #222;
      }
    }

    .footer {
      margin-top: 0.1rem;
      padding-left: 4rem;
      background: #333;
    }

    .footer .box-container {
      display: flex;
      flex-wrap: wrap;
      gap: 1.5rem;
    }

    .footer .box-container .box {
      flex: 1 1 25rem;
    }

    .footer .box-container .box h3 {
      font-size: 2.5rem;
      padding: .7rem 0;
      color: var(--blue);
    }

    .footer .box-container .box i {
      display: block;
      font-size: 1.5rem;
      padding: .7rem 0;
      color: #eee;
      width: 80%;
    }

    .footer .box-container .box p {
      font-size: 1.5rem;
      padding: .7rem 0;
      color: #eee;
      text-align: justify;
      padding-right: 7rem;
    }

    .footer .box-container .box a {
      display: block;
      font-size: 1.5rem;
      padding: .7rem 0;
      color: #eee;
    }

    .footer .box-container .box a:hover {
      color: var(--yellow);
      text-decoration: underline;
    }



    @media (max-width:450px) {
      html {
        font-size: 50%;
      }

      .heading span {
        font-size: 2.5rem;
      }

      .contact .row form .inputBox input {
        width: 100%;
      }
    }

    .search-results {
      margin-top: 8rem;
      padding: 2rem 9%;
      background-color: #f9f9f9;
    }

    .search-results h2 {
      font-size: 3rem;
      color: var(--maroon);
      margin-bottom: 2rem;
      text-align: center;
    }

    .result-card {
      background: #fff;
      border: 1px solid #ddd;
      padding: 2rem;
      border-radius: 1rem;
      margin-bottom: 2rem;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .result-card h3 {
      font-size: 2.5rem;
      color: var(--blue);
    }

    .result-card p {
      font-size: 1.6rem;
      margin-top: 0.5rem;
      color: #555;
    }

    .result-card a.btn {
      margin-top: 1rem;
      display: inline-block;
    }

    .filter {}

    .filter .box {
      text-align: left;
      margin-bottom: 1rem;

    }

    .filter-form select,
    .filter-form input[type="text"] {
      padding: 0.5rem;
      width: 20rem;
      border-radius: 0.5rem;
      margin: 0.5rem;
      font-size: 1.6rem;
    }

    @media (min-width: 768px) {
      body.sidebar-open {
        margin-left: 250px;
      }
    }
  </style>
</head>

<body>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <div class="comapass">
      <img src="images/compass_logo.gif" class="logo-side">
    </div>
    <i class="fas fa-times" id="close-sidebar"></i>
    <ul>
      <li><a href="CompassHome.php" class="highlight"><i class="fas fa-house" id="highlight"></i> Home</a></li>
      <li><a href="TripPlanner.php"><i class="fas fa-map"></i> Trip Planner</a></li>
      <li><a href="Destinations.php"><i class="fas fa-earth"></i> Destinations</a></li>
      <li><a href="Travelog.php"><i class="fas fa-book"></i> Travel Logs</a></li>
    </ul>

    <h3>Feauture Destination</h3>
    <img src="images/yosemite.webp" alt="Climber">
    <p>
      Experts only. Sign up now to scale El Capitan and Half Dome. Bring your own gear.
      We'll provide food and a one hour video on scaling these amazing rocks.
    </p>
  </div>

  <div class="main-content" id="main-content">
    <!-- Header Section -->
    <header>
      <div id="menu-bar" class="fas fa-bars"></div>
      <a href="CompassHome.php" class="logo">
        <div class="compass">
          <img src="images/compass_logo.gif" class="logobg">
        </div>

        <nav class="navbar">
          <a href="TripPlanner.php"><i class="fas fa-map"></i> TRIP PLANNER</a>
          <a href="Destinations.php"><i class="fas fa-earth"></i> DESTINATIONS</a>
          <a href="Travelog.php"><i class="fas fa-book"></i> TRAVEL LOGS</a>
        </nav>

        <div class="icons">
          <i class="fas fa-search search" id="search-btn"></i>
          <i class="fas fa-user" id="user-btn"></i>
        </div>

        <form action="search-results.php" method="GET" class="search-bar-container">
          <input type="search" id="search-bar" name="query" placeholder="search here...">
        </form>

    </header>

    <!-- Filter Form -->
    <form class="filter-form" method="GET" action="search-results.php">
      <div class="filter box">
        <label for="budget">Budget</label>
        <select name="budget" id="budget">
          <option value="1000000">Any</option>
          <option value="1000">Under $1000</option>
          <option value="2000">Under $2000</option>
          <option value="3000">Under $3000</option>
        </select>
      </div>

      <div class="filter box">
        <label for="duration">Duration</label>
        <select name="duration" id="duration">
          <option value="">Any</option>
          <option value="3 days">Up to 3 days</option>
          <option value="5 days">Up to 5 days</option>
          <option value="7 days">Up to 7 days</option>
        </select>
      </div>

      <div class="filter box">
        <label for="activity">Activity</label>
        <select name="activity" id="activity">
          <option value="">Any</option>
          <option value="Hiking">Hiking</option>
          <option value="Kayaking">Kayaking</option>
          <option value="Fishing">Fishing</option>
          <option value="Biking">Biking</option>
          <option value="Skiing">Skiing</option>
          <option value="Surfing">Surfing</option>
        </select>
      </div>

      <div class="filter box">
        <input type="submit" value="Apply Filters" class="btn">
      </div>
    </form>

    <!-- User Form -->
    <div class="user-form-container">
      <i class="fas fa-times" id="form-close"></i>
      <form method="post" action="logout.php">
        <h3>Welcome</h3>
        <p>
          <?php
          if (isset($_SESSION['email'])) {
            $email = $_SESSION['email'];
            $query = mysqli_query($conn, "SELECT firstName, lastName FROM users WHERE email='$email'");
            if ($row = mysqli_fetch_assoc($query)) {
              echo htmlspecialchars($row['firstName'] . ' ' . $row['lastName']);
            }
          }
          ?>
        </p>
        <a class="btn" href="view-submission.php">Check Records</a>
        <button type="submit" class="btn" name="logOut">Log Out</button>
      </form>
    </div>

    <section class="search-results">
      <?php
      $query = isset($_GET['query']) ? trim($_GET['query']) : '';
      $budget = isset($_GET['budget']) ? trim($_GET['budget']) : '';
      $duration = isset($_GET['duration']) ? trim($_GET['duration']) : '';
      $activity = isset($_GET['activity']) ? trim($_GET['activity']) : '';

      if (!empty($query) || !empty($budget) || !empty($duration) || !empty($activity)) {
        if (strlen($query) < 0 && !is_numeric($query)) {
          echo '<p style="font-size: 1.8rem; text-align: center; color: red;">Please enter at least 3 characters to search.</p>';
        } else {
          echo '<h2>Search Results for: ' . htmlspecialchars($query) . '</h2>';

          $sql = "SELECT * FROM destinations WHERE 1=1";

          // Keyword logic
          if (!empty($query)) {
            if (is_numeric($query)) {
              $sql .= " AND price <= " . mysqli_real_escape_string($conn, $query);
            } else {
              $safeQuery = mysqli_real_escape_string($conn, $query);
              $sql .= " AND (
            name LIKE '%$safeQuery%' OR 
            description LIKE '%$safeQuery%' OR 
            location LIKE '%$safeQuery%' OR 
            activity LIKE '%$safeQuery%' OR 
            duration LIKE '%$safeQuery%'
          )";
            }
          }

          // Apply filters
          if (!empty($budget)) {
            $sql .= " AND price <= " . mysqli_real_escape_string($conn, $budget);
          }

          if (!empty($duration)) {
            $sql .= " AND duration = '" . mysqli_real_escape_string($conn, $duration) . "'";
          }

          if (!empty($activity)) {
            $sql .= " AND activity = '" . mysqli_real_escape_string($conn, $activity) . "'";
          }

          $result = mysqli_query($conn, $sql);

          if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
              echo '<div class="result-card">';
              if (!empty($row['image_url'])) {
                echo '<img src="' . htmlspecialchars($row['image_url']) . '" alt="' . htmlspecialchars($row['name']) . '" style="max-width:100%; border-radius: 1rem; margin-bottom:1rem;">';
              }
              echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
              echo '<p style ="font-weight: bold;">Activity: ' . htmlspecialchars($row['activity']) . '</p>';
              echo '<p style ="font-weight: bold;">Duration: ' . htmlspecialchars($row['duration']) . '</p>';
              echo '<p style ="font-weight: bold;">Location: ' . htmlspecialchars($row['location']) . '</p>';
              echo '<p style ="font-weight: bold;">Price: $' . htmlspecialchars($row['price']) . '</p>';
              echo '<p>' . htmlspecialchars(substr($row['description'], 0, 200)) . '</p>';
              echo '</div>';
            }
          } else {
            echo '<p style="font-size: 1.8rem; text-align: center;">No results found.</p>';
          }
        }
      } else {
        echo '<p style="font-size: 1.8rem; text-align: center;">Please enter a search term or select filters.</p>';
      }
      ?>
    </section>


    <!-- Footer Section -->
    <section class="footer" id="footer">
      <div class="footer" id="footer">
        <div class="box-container">
          <div class="box">
            <h3>about us</h3>
            <p>Welcome to Compass, your trusted guide to unforgettable journeys and inspiring adventures. At Compass, we
              believe that travel is more
              than just visiting new places — it’s about discovering cultures, making memories, and finding your true
              direction. Whether you dream of
              relaxing on a tropical beach, hiking through rugged mountains, or exploring vibrant city streets, Compass
              is here to help you get there.
            </p>
          </div>
          <div class="box">
            <h3>Support</h3>
            <a href="customer-service">Contact Costumer Service</a>
          </div>
          <div class="box">
            <h3>quick links</h3>
            <a href="CompassHome.php">Home</a>
            <a href="TripPlanner.php">Trip Planner</a>
            <a href="Destinations.php">Destinations</a>
            <a href="Travelog.php">Travel Logs</a>
          </div>
          <div class="box">
            <h3>follow us</h3>
            <a href="https://www.facebook.com/allester323">facebook</a>
            <a href="https://www.instagram.com/haumea_07/">instagram</a>
            <a href="https://x.com/Kirie42025792">twitter</a>
          </div>
        </div>
      </div>
    </section>
  </div>
  </div>

  <script>
    const videoBtn = document.querySelectorAll('.vid-btn');
    const formBtn = document.querySelector('#user-btn');
    const userForm = document.querySelector('.user-form-container');
    const formClose = document.querySelector('#form-close');
    const searchBtn = document.querySelector('#search-btn');
    const searchBar = document.querySelector('.search-bar-container');
    const menu = document.querySelector('#menu-bar');
    const navbar = document.querySelector('.navbar');

    window.onscroll = () => {
      searchBtn.classList.remove('fa-times');
      searchBar.classList.remove('active');
      menu.classList.remove('fa-times');
      navbar.classList.remove('active');
    }

    searchBtn.addEventListener('click', () => {
      searchBtn.classList.toggle('fa-times');
      searchBar.classList.toggle('active');
    });

    menu.addEventListener('click', () => {
      navbar.classList.toggle('active');
    });

    formBtn.addEventListener('click', () => {
      userForm.classList.add('active');
    });

    formClose.addEventListener('click', () => {
      userForm.classList.remove('active');
    });

    videoBtn.forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelector('.controls .active').classList.remove('active');
        btn.classList.add('active');
        let src = btn.getAttribute('data-src');
        document.querySelector('#video-slider').src = src;
      });
    });

    const menuBar = document.getElementById("menu-bar");
    const sidebar = document.getElementById("sidebar");
    const mainContent = document.getElementById("main-content");
    const header = document.querySelector("header");
    const closeSidebar = document.getElementById("close-sidebar");

    menuBar.addEventListener("click", () => {
      sidebar.classList.add("active");
      mainContent.classList.add("shifted");
      header.classList.add("shifted");
    });

    closeSidebar.addEventListener("click", () => {
      sidebar.classList.remove("active");
      mainContent.classList.remove("shifted");
      header.classList.remove("shifted");
    });

  </script>
</body>

</html>