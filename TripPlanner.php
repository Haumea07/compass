<div?php session_start(); include("connect.php"); ?>
  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adventure Planner</title>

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
        background-color: var(--#E4E6C9);
      }

      section {
        padding: 2rem 9%;
      }

      .main-content {
        transition: margin-left 0.3s ease;
      }

      .main-content.shifted {
        margin-left: 250px;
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

      header .navbar .trip {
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

      .home {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-flow: column;
        position: relative;
        z-index: 0;
        padding-top: 9rem;
      }

      .home .content {
        text-align: center;
      }

      .home .content h3 {
        font-size: 5rem;
        color: var(--yellow);
        text-transform: uppercase;
        text-shadow: 0 .3rem .5rem rgba(0, 0, 0, .1);
      }

      .home .content p {
        font-size: 2rem;
        color: var(--blue);
        padding: .5rem 0;
        text-shadow: 0 0 5px rgba(255, 255, 255, 0.15);
      }

      .home .video-container video {
        position: absolute;
        top: 0;
        left: 0;
        z-index: -1;
        height: 100%;
        width: 100%;
        object-fit: cover;
      }

      .home .map-container img {
        height: 100%;
        width: 100%;
      }

      .home .map-container iframe {
        width: 62.5rem;
        height: 31.25rem;
        border: 0;
        box-shadow: rgba(0, 0, 0, 0.25) 0px 54px 55px, rgba(0, 0, 0, 0.12) 0px -12px 30px, rgba(0, 0, 0, 0.12) 0px 4px 6px, rgba(0, 0, 0, 0.17) 0px 12px 13px, rgba(0, 0, 0, 0.09) 0px -3px 5px;
      }

      .planner-container {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 2rem;
        margin-top: 2rem;
      }

      .map-container {
        flex: 1;
        min-width: 45rem;
      }

      .destination-form {
        flex: 1;
        min-width: 45rem;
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
        height: auto;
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

      .destination-form {
        width: 100%;
        max-width: 93.75rem;
        background-color: #333;
        padding: 2rem;
        margin-top: 2rem;
        border-radius: 1rem;
        box-shadow: rgba(50, 50, 93, 0.25) 0px 30px 60px -12px inset, rgba(0, 0, 0, 0.3) 0px 18px 36px -18px inset;
      }

      .destination-form form h3 {
        font-size: 2rem;
        color: var(--yellow);
        margin-bottom: 1rem;
      }

      .destination-form form p {
        font-size: 1.5rem;
        color: var(--blue);
        margin-bottom: 1rem;
      }

      .destination-form form label {
        color: white;
        font-size: 1.5rem;
        display: block;
        margin-top: 1rem;
      }

      .destination-form form .box {
        width: 100%;
        padding: 1rem;
        margin: 1rem 0;
        border-radius: .5rem;
        font-size: 1.5rem;
        background: #fff;
      }

      .checkbox-container {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
      }

      .checkbox-container input[type="checkbox"] {
        width: 2rem;
        height: 2rem;
      }

      .checkbox-container label {
        font-size: 1.5rem;
        vertical-align: middle;
        margin-bottom: 1rem;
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

        .home .map-container iframe {
          width: auto;
          height: auto;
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
        <li><a href="TripPlanner.php" class="highlight"><i class="fas fa-map" id="highlight"></i> Trip Planner</a></li>
        <li><a href="Destinations.php"><i class="fas fa-earth"></i> Destinations</a></li>
        <li><a href="Travelog.php"><i class="fas fa-book"></i> Travel Logs</a></li>
      </ul>
      <img src="images/compass.avif" alt="Climber">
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
            <a href="TripPlanner.php" class="trip"><i class="fas fa-map"></i> TRIP PLANNER</a>
            <a href="Destinations.php"><i class="fas fa-earth"></i> DESTINATIONS</a>
            <a href="Travelog.php"><i class="fas fa-book"></i> TRAVEL LOGS</a>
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
        <div class="video-container">
          <video src="videos/map.mp4" id="video-slider" pause muted></video>
        </div>

        <div class="planner-container">
          <div class="content">
            <h3>ADVENTURE PLANNER</h3>
            <p>Either select a region on the map or type it into the fields below:</p>
            <div class="map-container">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d6165079.113353231!2d122.8655568!3d12.879721!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sph!4v0000000000000!5m2!1sen!2sph"
                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>

          <div class="destination-form">
            <form action="submit-destination.php" method="post">
              <h3>1. Destination</h3>
              <p>Either select a region on the map above or type it into the fields below:</p>

              <label for="destination">City or closest major city:</label>
              <input type="text" name="destination" class="box" id="destination" placeholder="e.g., Palawan" required>

              <label for="city">City/Province:</label>
              <input type="text" name="city" class="box" id="city" placeholder="e.g., Puerto Princesa" required>

              <h3>2. Activity</h3>
              <p>Tell us what kind of things you will be doing there:</p>
              <div class="checkbox-container">
                <input type="checkbox" name="activity[]" id="hiking" value="Hiking">
                <label for="hiking">Hiking</label>

                <input type="checkbox" name="activity[]" id="kayaking" value="Kayaking">
                <label for="kayaking">Kayaking</label>

                <input type="checkbox" name="activity[]" id="fishing" value="Fishing">
                <label for="fishing">Fishing</label>
              </div>

              <div class="checkbox-container">
                <input type="checkbox" name="activity[]" id="mountain-biking" value="Mountain Biking">
                <label for="mountain-biking">Mountain Biking</label>

                <input type="checkbox" name="activity[]" id="skiing" value="Skiing">
                <label for="skiing">Skiing</label>

                <input type="checkbox" name="activity[]" id="surfing" value="Surfing">
                <label for="surfing">Surfing</label>
              </div>

              <h3>3. Information</h3>
              <p>What kind of information do you want about this trip?</p>
              <div class="checkbox-container">
                <input type="checkbox" name="information[]" id="transportation" value="Transportation">
                <label for="transportation">Transportation</label>

                <input type="checkbox" name="information[]" id="weather" value="Weather">
                <label for="weather">Weather</label>

                <input type="checkbox" name="information[]" id="political-info" value="Political Info">
                <label for="political-info">Political Info</label>
              </div>

              <div class="checkbox-container">
                <input type="checkbox" name="information[]" id="health" value="Health">
                <label for="health">Health</label>

                <input type="checkbox" name="information[]" id="gear" value="Gear">
                <label for="gear">Gear</label>

                <input type="checkbox" name="information[]" id="activity-specific" value="Activity Specific">
                <label for="activity-specific">Activity Specific</label>
              </div>

              <h3>4. Submit</h3>
              <button type="submit" class="btn">Submit</button>
            </form>
          </div>

        </div>

      </section>
    </div>

    <script>
      function initMap() {
        const world = { lat: 12.8797, lng: 121.7740 };
        const map = new google.maps.Map(document.getElementById("map"), {
          zoom: 6,
          center: philippines,
        });

        map.addListener("click", (event) => {
          new google.maps.Marker({
            position: event.latLng,
            map: map,
          });
        });
      }
      window.onload = initMap;

      const formBtn = document.querySelector('#user-btn');
      const userForm = document.querySelector('.user-form-container');
      const formClose = document.querySelector('#form-close');
      const menu = document.querySelector('#menu-bar');
      const navbar = document.querySelector('.navbar');
      const searchBtn = document.querySelector('#search-btn');
      const searchBar = document.querySelector('.search-bar-container');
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