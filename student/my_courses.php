<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
header("Location: ../auth/login.php");
exit;
}


$userId = $_SESSION['user_id'];
$stmt = $conn->prepare(
"SELECT c.title, c.description, e.status
FROM enrollments e
JOIN courses c ON e.course_id = c.id
WHERE e.user_id = ?"
);
$stmt->execute([$userId]);
$myCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<title>My Courses</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="dashboard">

<aside class="sidebar">
<h2>Student Panel</h2>
<a href="dashboard.php">All Courses</a>
<a href="my_courses.php">My Courses</a>
<a href="../auth/logout.php">Logout</a>
</aside>
<main class="content">
<h1>My Enrolled Courses</h1>
<div class="course-grid">
<?php foreach ($myCourses as $course): ?>
<div class="course-card">
<h3><?php echo htmlspecialchars($course['title']); ?></h3>
<p><?php echo htmlspecialchars($course['description']); ?></p>
<span class="status">Status: <?php echo $course['status']; ?></span>
</div>
<?php endforeach; ?>
</div>
</main>
</div>
</body>
</html>