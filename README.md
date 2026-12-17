# Tutor Management System

![PHP Version](https://img.shields.io/badge/PHP-%5E7.4%20%7C%208.x-blue.svg)
![MySQL](https://img.shields.io/badge/MySQL-Database-orange.svg)
![Bootstrap 5](https://img.shields.io/badge/Bootstrap-5.3-purple.svg)
![License](https://img.shields.io/badge/License-MIT-green.svg)

A lightweight, robust web-based **Tutor Management System** built with native PHP (Object-Oriented Programming), MySQLi, and Bootstrap 5. Designed for educational institutions and training centers to efficiently manage tutor records, profiles, and employment details with full CRUD (Create, Read, Update, Delete) capabilities.

---

## 📋 Table of Contents

- [Overview](#overview)
- [Key Features](#key-features)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Prerequisites](#prerequisites)
- [Installation & Setup](#installation--setup)
- [Configuration](#configuration)
- [Usage Guide](#usage-guide)
- [Screenshots](#screenshots)
- [Security & Best Practices](#security--best-practices)
- [License](#license)

---

## 🔍 Overview

The Tutor Management System provides an intuitive administrative interface to maintain records of educators and trainers. Utilizing an MVC-inspired architecture in native PHP, it separates database connection logic, controllers, models, and presentation views to ensure maintainability and clean code organization.

---

## ✨ Key Features

- **Tutor Registration (`Add`)**: Register new tutors with Staff Number, Full Name, Residential Address, Email Address, and Date of Employment, backed by client-side JavaScript validation.
- **Tutor Directory (`View All`)**: View all registered tutors in a responsive, clean tabular layout styled with Bootstrap 5.
- **Record Search (`Find`)**: Instantly query specific tutor records by Staff Number/ID.
- **Profile Updates (`Edit`)**: Retrieve existing tutor details and securely update their personal and employment information.
- **Record Removal (`Delete`)**: Search and remove outdated or inactive tutor profiles from the database.
- **Responsive UI**: Modern user interface styled using Bootstrap 5 and Bootstrap Icons with clean navigation and hero layout.

---

## 🛠️ Tech Stack

- **Backend:** PHP (OOP, MySQLi Prepared Statements)
- **Database:** MySQL / MariaDB (`trainingscl`)
- **Frontend:** HTML5, CSS3, JavaScript (Form validation scripts)
- **UI Framework & Icons:** Bootstrap 5.3, Bootstrap Icons
- **Server Environment:** Apache HTTP Server (Compatible with XAMPP, WAMP, or LAMP stacks)

---

## 📂 Project Structure

```text
tutor_management_system/
├── index.php                      # Landing page with navigation and hero banner
├── Config/
│   └── DBConnection.php           # Database connection class (MySQLi)
├── database/
│   └── trainingscl.sql            # MySQL database schema and table definitions
├── logs/                          # Application error/activity logs
├── public/
│   └── assets/
│       ├── css/
│       │   ├── bootstrap.min.css  # Bootstrap framework stylesheet
│       │   └── style.css          # Custom application styles
│       ├── images/                # UI banner images and logos
│       ├── js/
│       │   ├── bootstrap.bundle.min.js
│       │   └── validation.js      # Client-side form validation scripts
│       └── libs/
│           ├── bootstrap-5.3.8/   # Bootstrap source and distribution assets
│           └── bootstrap-icons/   # Bootstrap SVG icons
└── src/
    ├── Controllers/
    │   └── tutorcontrollers.php   # Request handler and business logic controller
    ├── Includes/
    │   ├── footer.php             # Reusable footer component
    │   ├── navbar.php             # Main landing navigation bar
    │   └── navbar1.php            # Internal navigation bar for management views
    ├── Models/
    │   └── tutormodel.php         # Database queries and data access layer
    └── Views/
        ├── allTutors.php          # Tutor directory listing view
        ├── deleteTutor.php        # Search and delete tutor interface
        ├── input_form.php         # Tutor registration / add form
        ├── searchTutor.php        # Search tutor interface
        └── updateTutor.php        # Search and update tutor interface
```

---

## ⚙️ Prerequisites

Before running the application, ensure your environment meets the following requirements:
- **PHP** (v7.4 or higher with `mysqli` extension enabled)
- **MySQL** or **MariaDB** server
- **Web Server** supporting PHP (e.g., Apache via XAMPP)

---

## 🚀 Installation & Setup

1. **Clone or Download the Repository**
   Place the project directory inside your web server's root directory (e.g., `C:\xampp\htdocs\tutor_management_system` for XAMPP).

2. **Start Apache & MySQL**
   Open your XAMPP Control Panel (or equivalent server manager) and start **Apache** and **MySQL**.

3. **Set Up the Database**
   - Open phpMyAdmin (`http://localhost/phpmyadmin`) or your preferred MySQL client.
   - Import the database schema file located at `database/trainingscl.sql` to create the `trainingscl` database and `registerform` table.

4. **Configure Database Connection**
   Verify or update your database credentials in `Config/DBConnection.php`:
   ```php
   private $server = "localhost";
   private $username = "root";
   private $password = "";
   private $database = "trainingscl";
   ```

5. **Access the Application**
   Open your web browser and navigate to:
   ```text
   http://localhost/tutor_management_system/
   ```

---

## 💡 Usage Guide

- **Home Page**: Navigate to `index.php` to view the welcome dashboard and institutional highlights.
- **Adding a Tutor**: Click **Add New Tutor** or navigate to `src/Views/input_form.php` to register a new staff member.
- **Viewing All Tutors**: Navigate to the Tutor List (`src/Views/allTutors.php`) to see all active records.
- **Searching Tutors**: Use the **Search** feature (`src/Views/searchTutor.php`) to look up details by Staff Number.
- **Updating Records**: Use the **Edit Tutor** interface (`src/Views/updateTutor.php`) to modify existing staff entries.
- **Deleting Records**: Use the **Search and Delete** interface (`src/Views/deleteTutor.php`) to remove records safely.

---

## 🖼️ Screenshots

*(Placeholder for UI screenshots)*
- **Landing Page**: `[Screenshot: Landing Page with Navigation & Hero Section]`
- **Tutor Directory**: `[Screenshot: Responsive Bootstrap Table of Tutors]`
- **Add Tutor Form**: `[Screenshot: Registration Form with Validation]`

---

## 🔒 Security & Best Practices

- **Prepared Statements**: Database insertions, updates, and deletions utilize MySQLi prepared statements (`prepare()` and `bind_param()`) to protect against SQL injection vulnerabilities.
- **Input Sanitization**: User inputs are validated both client-side via JavaScript (`public/assets/js/validation.js`) and server-side within controllers.
- **Production Deployment**: For production environments, ensure error reporting is disabled in `php.ini`, change default database passwords, and configure HTTPS.

---

## 📄 License

This project is open-source and available under the [MIT License](public/assets/libs/bootstrap-5.3.8/LICENSE).
