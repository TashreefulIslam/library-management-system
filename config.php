<?php
// Database configuration
$host = "localhost";   // MySQL server host
$user = "root";        // MySQL username (default in XAMPP)
$pass = "";            // MySQL password (default is empty in XAMPP)
$dbname = "LibraryDB1"; // Database name

// Create a connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
