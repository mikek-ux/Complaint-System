<?php
session_start();
if (!empty($_SESSION['student_id'])) {
    header("Location: dashboard.php");
    exit;
}
if (!empty($_SESSION['admin_id'])) {
    header("Location: admin/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Starlight University Complaint Management System</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="brand">Starlight University</div>
    <div>Complaint Management System</div>
</header>
<main class="hero">
    <section class="hero-card">
        <h1>Student Complaint Management System</h1>
        <p>Submit, track and manage student complaints in one secure web-based platform.</p>
        <div class="actions">
            <a class="btn" href="login.php">Student Login</a>
            <a class="btn secondary" href="register.php">Create Account</a>
            <a class="btn dark" href="login.php">Staff/Admin Login</a>
        </div>
    </section>
</main>
<footer>© <?php echo date('Y'); ?> Starlight University</footer>
</body>
</html>
