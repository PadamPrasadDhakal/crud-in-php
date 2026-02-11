<?php
// Include database connection
require_once 'connection.php';

$message = "";

// Process delete request
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Prepare and bind
    $stmt = $conn->prepare("DELETE FROM student WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    // Execute query
    if ($stmt->execute()) {
        $message = "Student deleted successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }
    
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student</title>
</head>
<body>
    <h1>Delete Student</h1>
    
    <?php if ($message): ?>
        <p><strong><?php echo $message; ?></strong></p>
    <?php endif; ?>
    
    <p>
        <a href="retrieve.php">Back to Student List</a>
    </p>
</body>
</html>
