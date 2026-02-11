<?php
// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "tower";

// Connect without selecting database first
$conn = new mysqli($host, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $database";
if ($conn->query($sql) === TRUE) {
    echo "Database 'tower' created successfully or already exists<br>";
} else {
    die("Error creating database: " . $conn->error);
}

// Select the database
$conn->select_db($database);

// Create student table
$sql = "CREATE TABLE IF NOT EXISTS student (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    course VARCHAR(50),
    enrollment_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'student' created successfully or already exists<br>";
} else {
    echo "Error creating table: " . $conn->error;
}

echo "<br><strong>Setup Complete!</strong><br>";
echo "<a href='insert.php'>Go to Add Student</a> | ";
echo "<a href='retrieve.php'>View All Students</a>";

$conn->close();
?>
