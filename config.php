<?php
// config.php

define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Your MySQL username
define('DB_PASS', '');     // Your MySQL password
define('DB_NAME', 'library_management_db');

// Base URL for your application (important for consistent pathing)
// Adjust if your project is in a subdirectory, e.g., '/library-management/'
define('BASE_URL', '/library-management/');

// Set default timezone for date functions
date_default_timezone_set('Asia/Kolkata'); // Or your preferred timezone

// Session timeout in seconds (e.g., 1 hour)
define('SESSION_TIMEOUT', 3600);

// Error reporting (set to 0 in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session early
session_start();