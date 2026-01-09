<?php
session_start();
require_once "../config/db.php";

if ($_SESSION['admin_type'] !== 'super') {
    header("Location: dashboard.php");
    exit;
}

$id = (int)$_GET['id'];

// Prevent deleting super admin
$stmt = $conn->prepare(
    "DELETE FROM users WHERE id = ? AND admin_type = 'normal'"
);
$stmt->execute([$id]);

header("Location: manage_admins.php");
exit;
