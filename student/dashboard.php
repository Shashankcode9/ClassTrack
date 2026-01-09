<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
header("Location: ../auth/login.php");
exit;
}


$userId = $_SESSION['user_id'];


if (isset($_GET['enroll'])) {
$courseId = (int)$_GET['enroll'];
$stmt = $conn->prepare("SELECT COUNT(*) FROM enrollments WHERE user_id=? AND course_id=?");
$stmt->execute([$userId, $courseId]);
if ($stmt->fetchColumn() == 0) {
$stmt = $conn->prepare("INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)");
$stmt->execute([$userId, $courseId]);
}
}


$courses = $conn->query("SELECT * FROM courses ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>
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
<h1>Available Courses</h1>
<div class="course-grid">
<?php foreach ($courses as $course): ?>
<div class="course-card">
<h3><?php echo htmlspecialchars($course['title']); ?></h3>
<p><?php echo htmlspecialchars($course['description']); ?></p>
<a class="btn" href="?enroll=<?php echo $course['id']; ?>">Enroll</a>
</div>
<?php endforeach; ?>
</div>
</main>
</div>
</body>
</html>