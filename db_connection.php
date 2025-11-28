<?php
// Database credentials
$host = "localhost";     // Database host (usually localhost)
$user = "root";          // MySQL username
$pass = "";              // MySQL password
$dbname = "GreenEdenDB"; //  DB name

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Optional: set character set to UTF-8
$conn->set_charset("utf8");
?>
