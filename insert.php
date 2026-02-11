<?php
require_once 'connection.php';

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $course = $_POST['course'];
  $enrollment_date = $_POST['enrollment_date'];

  $stmt = $conn->prepare(
    "INSERT INTO student (name, email, phone, course, enrollment_date)
     VALUES (?, ?, ?, ?, ?)"
  );

  if ($stmt) {
    $stmt->bind_param("sssss", $name, $email, $phone, $course, $enrollment_date);

    if ($stmt->execute()) {
      $message = "Student added successfully!";
      $messageType = "success";
    } else {
      $message = "Insert failed";
      $messageType = "error";
    }

    $stmt->close();
  } else {
    $message = "Prepare failed";
    $messageType = "error";
  }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - Tower Database</title>
</head>
<body>
    <div class="container">
        <h1>Add New Student</h1>
        <p class="subtitle">Tower Database Management</p>
        
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Name <span class="required">*</span></label>
                <input type="text" id="name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email <span class="required">*</span></label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone" placeholder="e.g., +1234567890">
            </div>
            
            <div class="form-group">
                <label for="course">Course</label>
                <select id="course" name="course">
                    <option value="">Select a course</option>
                    <option value="Computer Science">Computer Science</option>
                    <option value="Mathematics">Mathematics</option>
                    <option value="Physics">Physics</option>
                    <option value="Chemistry">Chemistry</option>
                    <option value="Biology">Biology</option>
                    <option value="Engineering">Engineering</option>
                    <option value="Business">Business</option>
                    <option value="Arts">Arts</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="enrollment_date">Enrollment Date</label>
                <input type="date" id="enrollment_date" name="enrollment_date">
            </div>
            
            <button type="submit">Add Student</button>
        </form>
        
        <div class="view-link">
            <a href="retrieve.php">View All Students</a>
        </div>
    </div>
</body>
</html>

<?php
// Close connection
$conn->close();
?>
