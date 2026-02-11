<?php
// Database configuration
$host = "localhost";      // Usually 'localhost' for XAMPP
$username = "root";       // Default XAMPP MySQL username
$password = "";           // Default XAMPP MySQL password (empty)
$database = "tower";  // Change this when you create your database

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>
