# 🧭 Compass

> A travel adventure website built with raw PHP, MySQL, HTML, CSS, and JavaScript.  
> Originally created as a college project, now deployed on InfinityFree.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)

---

## 📖 About

**Compass** is your guide to unforgettable journeys and inspiring adventures. Browse extreme activities — from surfing 40-foot waves to scaling sheer rock faces. Register an account, plan trips, share travel stories, and explore featured destinations.

**Live demo:** [compass-travel.infinityfreeapp.com](https://compass-travel.infinityfreeapp.com)

---

## ✨ Features

- **User Registration & Login** — Secure sign-up/sign-in with password hashing (`password_hash`/`password_verify`)
- **Login Lockout** — Auto-locks after 3 failed attempts (5-minute cooldown)
- **Password Reset** — OTP-based password reset via email (PHPMailer + SMTP)
- **Trip Planner** — Submit destination requests with activity/information preferences
- **Travel Logs** — Members can post and browse travel stories
- **Search & Filters** — Search destinations by keyword, budget, duration, and activity
- **Responsive Design** — Mobile-friendly layout with sidebar navigation

---

## 🛠 Tech Stack

| Layer | Technology |
|-------|-----------|
| **Frontend** | HTML5, CSS3, JavaScript (vanilla) |
| **Backend** | PHP 8.x (no frameworks) |
| **Database** | MySQL (via MySQLi) |
| **Email** | PHPMailer (Composer dependency) |
| **Local Dev** | XAMPP / WAMP |
| **Hosting** | [InfinityFree](https://infinityfree.com) |

---

## 🚀 Getting Started (Local Development)

### Prerequisites
- PHP 8.x + MySQL (XAMPP, WAMP, or Laragon)
- [Composer](https://getcomposer.org/)

### Setup

```bash
# 1. Clone the repository
git clone https://github.com/YOUR_USERNAME/compass.git
cd compass

# 2. Install PHP dependencies
composer install

# 3. Copy the config template (no real credentials in repo)
cp config.example.php config.php

# 4. Edit config.php with your local database credentials
#    (For XAMPP: host=localhost, user=root, pass="", db=compass)

# 5. Import the database schema
#    - Open phpMyAdmin at http://localhost/phpmyadmin
#    - Create a database named "compass"
#    - Import schema.sql (or schema-final.sql)
#    - (Optional) Import seed.sql for sample data

# 6. Start Apache + MySQL in XAMPP

# 7. Open in browser
#    http://localhost/compass/
```

---

## 📂 Project Structure

```
compass/
├── CompassHome.php          # Homepage
├── Destinations.php         # Featured destinations
├── Detail-{Surf,Bike,Climb}.php  # Activity detail pages
├── Travelog.php             # Travel logs landing
├── TripPlanner.php          # Trip planner form
├── index.php                # Login / signup page
├── user.php                 # Auth handler (signup + login)
├── member.php               # Travel posts page
├── member-signup.php        # Travel-log member signup
├── member-database.php      # Member signup handler
├── process-member-signup.php
├── search-results.php       # Search + filter destinations
├── submit-destination.php   # Trip planner submission handler
├── view-submission.php      # View submitted destinations
├── send-password-reset.php  # OTP email sender
├── reset-password.php       # OTP verification page
├── process-reset-password.php  # Password update handler
├── terms-and-privacy.php    # Legal page
├── logout.php               # Logout
├── mailer.php               # PHPMailer config
├── connect.php              # DB connection (shared)
├── database.php             # DB connection (password-reset)
├── config.example.php       # Config template (no real secrets)
├── config.php               # ⚠ Real credentials (gitignored)
├── index.css / index.js     # Global assets
├── style.css                # Additional styles
├── images/                  # Site images
├── videos/                  # Background videos
└── vendor/                  # Composer dependencies (gitignored)
```

---

## 🔐 Security Notes

- **Passwords are hashed** using PHP's `password_hash()` with `PASSWORD_DEFAULT` (bcrypt)
- **All user input** uses prepared statements (MySQLi) to prevent SQL injection
- **Login lockout** after 3 failed attempts (5-minute timeout)
- **Credentials** are stored in `config.php` which is listed in `.gitignore` — never commit real secrets
- To set up your own instance, copy `config.example.php` → `config.php` and fill in your values

---

## 📄 License

MIT — feel free to use, modify, and share.
