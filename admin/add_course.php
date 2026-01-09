<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
header("Location: ../auth/login.php");
exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$title = $_POST['title'];
$description = $_POST['description'];


$stmt = $conn->prepare("INSERT INTO courses (title, description) VALUES (?, ?)");
$stmt->execute([$title, $description]);
$success = "Course added successfully";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Course</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="dashboard">
<?php include 'sidebar.php'; ?>
<main class="content">
<h1>Add New Course</h1>

<div class="form-card">
    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>

    <form method="POST" class="course-form">
        <div class="form-group">
            <label>Course Title</label>
            <input type="text" name="title" placeholder="Enter course title" required>
        </div>

        <div class="form-group">
            <label>Course Description</label>
            <textarea name="description" placeholder="Enter course description" required></textarea>
        </div>

        <button type="submit" class="btn">Add Course</button>
    </form>
</div>

</main>
</div>
</body>
</html>