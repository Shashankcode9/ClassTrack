<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
header("Location: ../auth/login.php");
exit;
}


if (isset($_GET['delete'])) {
$id = $_GET['delete'];
$stmt = $conn->prepare("DELETE FROM courses WHERE id = ?");
$stmt->execute([$id]);
}


$courses = $conn->query("SELECT * FROM courses ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Courses</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="dashboard">
 <?php include 'sidebar.php'; ?>
<main class="content">
<h1>All Courses</h1>

<div class="table-wrapper">
    <table class="admin-table">
        <thead>
            <tr>
                <th style="width: 30%">Title</th>
                <th style="width: 50%">Description</th>
                <th style="width: 20%">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($courses as $course): ?>
            <tr>
                <td><?php echo htmlspecialchars($course['title']); ?></td>
                <td><?php echo htmlspecialchars($course['description']); ?></td>
                <td>
                    <a 
                        href="?delete=<?php echo $course['id']; ?>" 
                        class="delete-btn"
                        onclick="return confirm('Delete this course?')"
                    >
                        Delete
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>


</main>
</div>
</body>
</html>