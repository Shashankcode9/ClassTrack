<?php
session_start();
require_once "../../config/db.php";

if ($_SESSION['admin_type'] !== 'super') {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO users (name, email, password, role, admin_type)
         VALUES (?, ?, ?, 'admin', 'normal')"
    );
    $stmt->execute([$name, $email, $password]);

    header("Location: manage_admins.php");
    exit;
}
?>
