<?php
session_start();
include("connect.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Travelog</title>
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

    header .navbar .highlight {
      color: var(--blue);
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
      padding-bottom: 0.5rem;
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

    .sidebar #address-book {
      margin-top: 4rem;
      margin-right: 0.5rem;
      font-size: 2rem;
      color: var(--yellow);
    }

    .sidebar h3 {
      padding-top: 1rem;
      font-size: 2rem;
      color: var(--yellow);
    }

    .sidebar img {
      margin-top: 1rem;
      margin-bottom: 0.5rem;
      border: 0.2rem solid var(--maroon);
      height: 20rem;
      width: 20rem;
    }

    .sidebar label {
      margin-right: 1rem;
      font-size: 2rem;
      text-align: justify;
      color: var(--yellow);
      font-weight: bold;
    }

    .sidebar p {
      margin-right: 1rem;
      margin-bottom: 1rem;
      font-size: 1.5rem;
      text-align: justify;
      color: #fff;
    }

    .sidebar .go {
      margin-right: 1rem;
      font-size: 2rem;
      text-align: justify;
      color: var(--blue);
      text-decoration: underline;
    }

    .sidebar a:hover {
      color: var(--blue);
    }

    .sidebar .highlight {
      color: var(--blue);
    }

    .sidebar #highlight {
      color: var(--blue);
    }

    .home {
      margin-top: 6rem;
      background: #fff;
      padding: 3rem 3%;
    }

    .home .box-container {
      display: flex;
      flex-wrap: wrap;
      gap: 2rem;
      justify-content: space-between;
    }

    .home .box-container .box {
      flex: 1 1 100%;
      padding: 1rem;
    }

    .home .box-container .box h4 {
      font-size: 3rem;
      color: var(--blue);
      margin-bottom: 2rem;
    }

    .home .info-box {
      display: flex;
      align-items: center;
      gap: 5rem;
      margin-bottom: 4rem;
    }

    .home .info-box img {
      width: 100%;
      max-width: 50rem;
      height: 30rem;
      aspect-ratio: 5 / 3;
      object-fit: cover;
      border-radius: 1rem;
      box-shadow: rgba(0, 0, 0, 0.2) 0px 4px 10px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      flex-shrink: 0;
    }

    .home .info-box img:hover {
      transform: scale(1.05);
      box-shadow: rgba(0, 0, 0, 0.4) 0px 8px 20px;
    }

    .home .info-box .text h3 {
      font-size: 3rem;
      color: var(--maroon);
      margin-bottom: 0.7rem;
    }

    .home .info-box .text h2 {
      font-size: 2rem;
      font-weight: bold;
      line-height: 1.6;
      color: #333;
      text-transform: none;
    }

    .home .info-box .text p {
      font-size: 2rem;
      line-height: 1.6;
      color: #333;
      text-transform: none;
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

    @media (max-width: 768px) {
      #menu-bar {
        display: block;
      }

      header .navbar {
        position: absolute;
        top: 100%;
        right: 0;
        left: 0;
        background: #333;
        border-top: 0.1rem solid rgba(255, 255, 255, 0.2);
        padding: 1rem 2rem;
        clip-path: polygon(0 0, 100% 0, 100% 0, 0 0);
        display: none;
        flex-direction: column;
        z-index: 1000;
      }

      header .navbar.active {
        display: flex;
      }

      header .navbar a {
        display: block;
        border-radius: 0.5rem;
        padding: 1.5rem;
        margin: 1.5rem 0;
        background: #222;
      }

      body.sidebar-open {
        margin-left: 0 !important;
      }

      .sidebar {
        width: 100%;
        left: -100%;
      }

      .sidebar.active {
        left: 0;
      }

      .sidebar img {
        height: 15rem;
        width: 15rem;
      }

      .home .info-box {
        flex-direction: column;
        gap: 2rem;
      }

      .home .info-box img {
        width: 100%;
        height: auto;
      }

      .home .info-box .text h3,
      .home .info-box .text h2,
      .home .info-box .text p {
        text-align: center;
      }

      .home .content h3 {
        font-size: 3rem;
      }

      .home .content p {
        font-size: 1.5rem;
      }

      .user-form-container form {
        width: 90%;
      }

      .footer .box-container {
        flex-direction: column;
        padding-left: 2rem;
      }

      .footer .box-container .box {
        flex: 1 1 100%;
        padding: 1rem 0;
      }

      .footer .box-container .box p,
      .footer .box-container .box i {
        padding-right: 2rem;
      }
    }

    @media (max-width: 450px) {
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
    <div class="compass">
      <img src="images/compass_logo.gif" class="logo-side">
    </div>
    <i class="fas fa-times" id="close-sidebar"></i>
    <ul>
      <li><a href="CompassHome.php"><i class="fas fa-house"></i> Home</a></li>
      <li><a href="TripPlanner.php"><i class="fas fa-map"></i> Trip Planner</a></li>
      <li><a href="Destinations.php"><i class="fas fa-earth"></i> Destinations</a></li>
      <li><a href="Travelog.php" class="highlight"><i class="fas fa-book" id="highlight"></i> Travel Logs</a></li>
    </ul>
    <div>
      <h3>Create a Travelog</h3>
      <img src="images/create.jpg">
      <label>New Member:</label>
      <p> Keep track of your wildest adventures online! Start your personal Travelog.
      </p>
      <a href="member-signup.php" class="go">Go >></a>
    </div>
    <div>
      <h3>Current Member:</h3>
      <p>
        For those of you who have already started a personal Travelog, this is the place to update, edit, and add to the
        adventures.
      </p>
      <a href="member.php" class="go">Go >></a>
    </div>
  </div>

  <div class="main-content" id="main-content">
    <!-- Header Section -->
    <header>
      <div id="menu-bar" class="fas fa-bars"></div>
      <a href="CompassHome.php" class="logo">
        <div class="evergarden">
          <img src="images/compass_logo.gif" class="logobg">
        </div>

        <nav class="navbar">
          <a href="TripPlanner.php"><i class="fas fa-map"></i> TRIP PLANNER</a>
          <a href="Destinations.php"><i class="fas fa-earth"></i> DESTINATIONS</a>
          <a href="Travelog.php" class="highlight"><i class="fas fa-book"></i> TRAVEL LOGS</a>
        </nav>

        <form action="search-results.php" method="GET" class="search-bar-container">
          <input type="search" id="search-bar" name="query" placeholder="search here...">
        </form>

        <div class="icons">
          <i class="fas fa-search search" id="search-btn"></i>
          <i class="fas fa-user" id="user-btn"></i>
        </div>

    </header>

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

    <!-- Main Section -->
    <section class="home" id="home">
      <div class="box-container">
        <div class="box">
          <h4>TRAVELOGS</h4>

          <div class="info-box">
            <img src="images/rutan.jpg" alt="rutan">
            <div class="text">
              <h3>Conquering the rapids of the Rutan Islands</h3>
              <div>
                <h2>Activity: Fishing and Kayaking</h2>
              </div>
              <div>
                <h2>Duration: 7 Days</h2>
              </div>
              <div>
                <h2>Location: Honduras</h2>
              </div>
              <div>
                <h2>Price: $1450 (includes lodging, food, and airfare)</h2>
              </div>
              <p>Definitely our craziest journey ever! A beautiful collage of nature. Rapid reaching nearly 50 mph,
                more than a dozen of waterfalls (various sizes), and some killer rocks gave us the biggest rush.
                Nothing beats the feeling of complete loss of control! The Rutan Islands also has a lighter, more
                relaxing side -- check out the local villages.
              </p>
            </div>
          </div>

          <div class="info-box">
            <img src="images/manurai.webp" alt="manurai">
            <div class="text">
              <h3>Scaling mountains in Manurai</h3>
              <div>
                <h2>Activity: Hiking</h2>
              </div>
              <div>
                <h2>Duration: 3 Days</h2>
              </div>
              <div>
                <h2>Location: India</h2>
              </div>
              <div>
                <h2>Price: $890 (includes lodging, food, and airfare)</h2>
              </div>
              <p>Some of the steepest cliffs around! My buddy and I began our 3 day scale above the majestic raging
                watersf of Nanna</p>
            </div>
          </div>

          <div class="info-box">
            <img src="images/coastline.jpg" alt="coastline">
            <div class="text">
              <h3>Cycling the Irma coastline</h3>
              <div>
                <h2>Activity: Biking</h2>
              </div>
              <div>
                <h2>Duration: 3 Days</h2>
              </div>
              <div>
                <h2>Location: United States of America</h2>
              </div>
              <div>
                <h2>Price: $750 (includes lodging, food, and airfare)</h2>
              </div>
              <p>Beautiful scenery combined with steep inclines and fast rodes allowed for some great cyclings. Don't
                forget the helmet!!</p>
            </div>

          </div>
        </div>
      </div>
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

  <script>
    const videoBtn = document.querySelectorAll('.vid-btn');
    const formBtn = document.querySelector('#user-btn');
    const userForm = document.querySelector('.user-form-container');
    const formClose = document.querySelector('#form-close');
    const searchBtn = document.querySelector('#search-btn');
    const searchBar = document.querySelector('.search-bar-container');
    const menu = document.querySelector('#menu-bar');
    const navbar = document.querySelector('.navbar');
    const menuBar = document.getElementById("menu-bar");
    const sidebar = document.getElementById("sidebar");
    const mainContent = document.getElementById("main-content");
    const header = document.querySelector("header");
    const closeSidebar = document.getElementById("close-sidebar");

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

    document.getElementById('menu-bar').onclick = function () {
      document.getElementById('sidebar').classList.add('active');
    };

    document.getElementById('close-sidebar').onclick = function () {
      document.getElementById('sidebar').classList.remove('active');
    };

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