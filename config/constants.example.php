<?php

// Start session
session_start();

// Application configuration
// Change this URL according to your local environment.
define('SITEURL', 'http://localhost/food-order/');

// Database configuration
define('LOCALHOST', 'localhost');
define('DB_USERNAME', 'your_database_username');
define('DB_PASSWORD', 'your_database_password');
define('DB_NAME', 'food-order');

// Database connection
$conn = mysqli_connect(
    LOCALHOST,
    DB_USERNAME,
    DB_PASSWORD,
    DB_NAME
);

if (!$conn)
{
    die('Database connection failed.');
}