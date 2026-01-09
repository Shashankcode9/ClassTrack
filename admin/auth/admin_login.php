<?php
session_start();
require_once "../../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE email = ? AND role = 'admin'"
    );
    $stmt->execute([$email]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin['password'])) {

        // COMMON admin session
        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['role'] = 'admin';

        // THIS decides super vs normal
        $_SESSION['admin_type'] = $admin['admin_type']; // super / normal

        header("Location: ../dashboard.php");
        exit;

    } else {
        $error = "Invalid credentials";
    }
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="auth-card">
<h2>Admin Login</h2>
<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
<form method="POST">
<input type="email" name="email" placeholder="Admin Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>
</div>
</body>
</html>