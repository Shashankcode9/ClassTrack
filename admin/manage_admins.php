<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/admin_login.php");
    exit;
}

if ($_SESSION['admin_type'] !== 'super') {
    header("Location: ../dashboard.php");
    exit;
}

$admins = $conn->query(
    "SELECT id, name, email, admin_type FROM users WHERE role='admin'"
)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Admins</title>

    <!-- IMPORTANT: load main CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard">

    <?php include 'sidebar.php'; ?>

    <main class="content">
        <h1>Manage Admins</h1>

        <a href="add_admin.php" class="btn admin-btn">Add Admin</a>

        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Type</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($admins as $admin): ?>
                    <tr>
                        <td><?= htmlspecialchars($admin['name']) ?></td>
                        <td><?= htmlspecialchars($admin['email']) ?></td>
                        <td><?= ucfirst($admin['admin_type']) ?></td>
                        <td>
                            <?php if ($admin['admin_type'] !== 'super'): ?>
                                <a 
                                    href="delete_admin.php?id=<?= $admin['id'] ?>" 
                                    class="delete-btn"
                                    onclick="return confirm('Delete this admin?')"
                                >
                                    Delete
                                </a>
                            <?php else: ?>
                                —
                            <?php endif; ?>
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
