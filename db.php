<?php
// Show errors (for development only)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database credentials
$host = "127.0.0.1";
$username = "root";
$password = "";
$database = "membership_system_db";
$port = 3307;

// Create connection
$conn = mysqli_connect($host, $username, $password, $database, $port);

// Check connection
if (!$conn) {
    die("❌ Database connection failed: " . mysqli_connect_error());
}

// Optional: set charset
mysqli_set_charset($conn, "utf8mb4");
?>