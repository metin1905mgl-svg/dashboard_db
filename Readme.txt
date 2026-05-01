Project Objective
This document outlines the source code and setup for a web-based user management system. The main goal of this project is to implement core web security principles, including secure user authentication, session management, and Role-Based Access Control (RBAC). The system separates standard user areas from administrative control panels, which simulates real-world business applications.

Technology Stack & Architecture
Backend: PHP (Native / Procedural with PDO)
Database: MySQL
Frontend: HTML5, CSS3, JavaScript (Vanilla), and Bootstrap 5
Architecture: Monolithic structure where PHP handles routing, authentication, and HTML rendering.

Implemented Features & Methodology

Authentication & Session Management:
Registration & Login: Users can create an account using an email address. The system checks if the email is already in the database before registering.
Password Management: Implemented a secure password recovery system that uses generated hex tokens which expire after 1 hour.
State Management: Handled through PHP native sessions. When a user logs in successfully, session_regenerate_id(true) is called to assign a new session ID and prevent session fixation attacks.

Role-Based Access Control (RBAC):
The database has a role column indicating if a user is a standard 'user' or an 'admin'.
Standard Users: Can only update their own profile information (name, email, password) and view their personal dashboard.
Administrators: Have access to a separate admin_dashboard.php page where they can see all registered users and delete accounts (except their own account).

Security Implementations
Cryptography: All user passwords are encrypted before saving to the database using the PHP password_hash() function with the bcrypt algorithm.
SQL Injection Prevention: Direct database queries are avoided. All database connections use PHP Data Objects (PDO) prepared statements.
XSS Mitigation: Data pulled from the database is sanitized using htmlspecialchars() before being displayed on the frontend.

Local Setup & Deployment Instructions

Database Configuration:
Open phpMyAdmin and create a new database named dashboard_db.
Run the following SQL code to create the users table:

CREATE TABLE users (
id INT AUTO_INCREMENT PRIMARY KEY,
full_name VARCHAR(100) NOT NULL,
email VARCHAR(100) NOT NULL UNIQUE,
password_hash VARCHAR(255) NOT NULL,
role ENUM('user', 'admin') DEFAULT 'user',
is_verified TINYINT(1) DEFAULT 0,
verify_token VARCHAR(255),
reset_token VARCHAR(255) NULL,
reset_expires DATETIME NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

Application Deployment:
Put the project folder into your local server directory (for example, htdocs for XAMPP).
Check the config.php file to make sure the database connection is correct (default is usually username: root, password: empty).
Go to http://localhost/[your-folder-name]/register.php in your browser to start the app and register the first user. Note: You need to manually change the role to 'admin' in phpMyAdmin for the very first admin account to access the admin panel.