<?php
session_start();
if (isset($_SESSION['contact_message'])) {
    $data = $_SESSION['contact_message'];
    echo "<h2>New Contact Message</h2>";
    echo "<p><strong>Name:</strong> {$data['name']}</p>";
    echo "<p><strong>Email:</strong> {$data['email']}</p>";
    echo "<p><strong>Subject:</strong> {$data['subject']}</p>";
    echo "<p><strong>Message:</strong> {$data['message']}</p>";
} else {
    echo "<p>No messages found.</p>";
}
?>
