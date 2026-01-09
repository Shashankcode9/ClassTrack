<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
header("Location: ../auth/login.php");
exit;
}


$totalCourses = $conn->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$totalStudents = $conn->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="dashboard">
<?php include 'sidebar.php'; ?>


<main class="content">
<h1>Dashboard</h1>
<div class="stats">
<div class="card">Total Courses<br><strong><?php echo $totalCourses; ?></strong></div>
<div class="card">Total Students<br><strong><?php echo $totalStudents; ?></strong></div>
</div>
</main>
</div>
</body>
</html>