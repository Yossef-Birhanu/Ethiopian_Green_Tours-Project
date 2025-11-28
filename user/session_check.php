<?php
// Start session before any HTML output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If no login session → redirect to login page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Database connection
require_once "db_connection.php";

// Get logged-in user's username from session
$username_session = $_SESSION['username'];

// Fetch user details from database
$sql = "SELECT username, email, phone, photo FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username_session);
$stmt->execute();
$result = $stmt->get_result();

// If user found, set variables
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $username = $user['username'];
    $email    = $user['email'];
    $phone    = $user['phone'];
    $photo    = !empty($user['photo']) ? $user['photo'] : "assets/img/default.png"; // default image if none
} else {
    // If no user found, logout for safety
    session_destroy();
    header("Location: login.php");
    exit();
}
