<?php
session_start();
require_once "../config/db.php";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$email = trim($_POST['email']);
$password = $_POST['password'];


$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);


if ($user && password_verify($password, $user['password'])) {
$_SESSION['user_id'] = $user['id'];
$_SESSION['role'] = $user['role'];


if ($user['role'] === 'admin') {
header("Location: ../admin/dashboard.php");
} else {
header("Location: ../student/dashboard.php");
}
exit;
} else {
$error = "Invalid credentials";
}
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="auth-card">
<h2>Login</h2>
<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
<p class="auth-link">
    Don’t have an account?
    <a href="register.php">Create one</a>
</p>

</form>
</div>
</body>
</html>