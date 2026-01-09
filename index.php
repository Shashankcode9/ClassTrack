<?php
if (isset($_SESSION['role']) === 'admin') {
header('Location: admin/dashboard.php');
exit;
} elseif (isset($_SESSION['role']) === 'student') {
header('Location: student/dashboard.php');
exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Course Management System</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
    :root {
        --bg: #f8fafc;
        --card: #ffffff;
        --text-main: #0f172a;
        --text-muted: #64748b;
        --student: #22c55e;
        --student-hover: #16a34a;
        --admin: #f97316;
        --admin-hover: #ea580c;
    }

    body {
        background: var(--bg);
    }

    .landing {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .landing-box {
        background: var(--card);
        padding: 48px 40px;
        border-radius: 16px;
        text-align: center;
        width: 100%;
        max-width: 520px;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.12);
    }

    .landing-box h1 {
        margin-bottom: 12px;
        color: var(--text-main);
        font-size: 28px;
    }

    .landing-box p {
        margin-bottom: 36px;
        color: var(--text-muted);
        font-size: 15px;
    }

    .portal-buttons {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .portal-buttons a {
        padding: 16px 0;
        text-decoration: none;
        color: #ffffff;
        border-radius: 12px;
        font-weight: 600;
        font-size: 15px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .portal-buttons a:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }

    .student-btn {
        background: var(--student);
    }

    .student-btn:hover {
        background: var(--student-hover);
    }

    .admin-btn {
        background: var(--admin);
    }

    .admin-btn:hover {
        background: var(--admin-hover);
    }

    @media (max-width: 520px) {
        .portal-buttons {
            grid-template-columns: 1fr;
        }
    }
</style>

</head>
<body>
<div class="landing">
<div class="landing-box">
<h1>Course Management System</h1>
<p>Please choose your portal to continue</p>
<div class="portal-buttons">
<a href="auth/login.php" class="student-btn">Student Portal</a>
<a href="admin/auth/admin_login.php" class="admin-btn">Admin Portal</a>
</div>
</div>
</div>
</body>
</html>