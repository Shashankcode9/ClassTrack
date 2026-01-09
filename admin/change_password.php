<?php
session_start();
require_once "../config/db.php";

/* only logged-in admins */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldPassword = $_POST['old_password'];
    $newPassword = $_POST['new_password'];

    /* fetch current password */
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($oldPassword, $user['password'])) {
        $error = "Old password is incorrect";
    } else {
        $hashedNew = password_hash($newPassword, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashedNew, $userId]);

        $success = "Password changed successfully";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard">
    <?php include 'sidebar.php'; ?>

    <main class="content">
        <h1>Change Password</h1>

        <div class="form-card">
            <?php if (isset($error)): ?>
                <p class="error"><?= $error ?></p>
            <?php endif; ?>

            <?php if (isset($success)): ?>
                <p class="success"><?= $success ?></p>
            <?php endif; ?>

            <form method="POST" class="course-form">
                <div class="form-group">
                    <label>Old Password</label>
                    <input type="password" name="old_password" required>
                </div>

                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" required>
                </div>

                <button type="submit" class="btn">Update Password</button>
            </form>
        </div>
    </main>
</div>

</body>
</html>
