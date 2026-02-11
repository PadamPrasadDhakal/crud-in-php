<?php
// Include database connection
require_once 'connection.php';

$message = "";
$student = null;

// Fetch student data for editing
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM student WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $enrollment_date = $_POST['enrollment_date'];
    
    // Prepare and bind
    $stmt = $conn->prepare("UPDATE student SET name=?, email=?, phone=?, course=?, enrollment_date=? WHERE id=?");
    $stmt->bind_param("sssssi", $name, $email, $phone, $course, $enrollment_date, $id);
    
    // Execute query
    if ($stmt->execute()) {
        $message = "Student updated successfully!";
        // Refresh student data
        $stmt2 = $conn->prepare("SELECT * FROM student WHERE id = ?");
        $stmt2->bind_param("i", $id);
        $stmt2->execute();
        $result = $stmt2->get_result();
        $student = $result->fetch_assoc();
        $stmt2->close();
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
    <title>Update Student</title>
</head>
<body>
    <h1>Update Student</h1>
    
    <?php if ($message): ?>
        <p><strong><?php echo $message; ?></strong></p>
    <?php endif; ?>
    
    <?php if ($student): ?>
        <form method="POST" action="">
            <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
            
            <label>Name:</label><br>
            <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required><br><br>
            
            <label>Email:</label><br>
            <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required><br><br>
            
            <label>Phone:</label><br>
            <input type="tel" name="phone" value="<?php echo htmlspecialchars($student['phone']); ?>"><br><br>
            
            <label>Course:</label><br>
            <input type="text" name="course" value="<?php echo htmlspecialchars($student['course']); ?>"><br><br>
            
            <label>Enrollment Date:</label><br>
            <input type="date" name="enrollment_date" value="<?php echo htmlspecialchars($student['enrollment_date']); ?>"><br><br>
            
            <button type="submit">Update Student</button>
        </form>
    <?php else: ?>
        <p>No student found or invalid ID.</p>
    <?php endif; ?>
    
    <br>
    <a href="retrieve.php">Back to Student List</a>
</body>
</html>
